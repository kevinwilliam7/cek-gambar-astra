<?php

namespace App\Console\Commands;

use App\Models\RekapKpb;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\IOFactory;
use XMLReader;
use ZipArchive;

#[Signature('import:rekap-kpb-assist-star {--all : Import semua file Excel tanpa prompt}')]
#[Description('Import no_skpb, jenis_kpb, dan url ke tabel rekap_kpbs dari file Excel di report_kpb_assist_star')]
class ImportReportKpbAssistStar extends Command
{
    private const BATCH_SIZE = 1000;

    public function handle(): int
    {
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', 0);

        $folderPath = storage_path('assets/report_kpb_assist_star');

        if (!File::exists($folderPath)) {
            $this->warn("Folder tidak ditemukan: {$folderPath}");
            return self::FAILURE;
        }

        $excelFiles = collect(File::files($folderPath))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['xlsx', 'xls'], true))
            ->sortBy(fn ($file) => $file->getFilename())
            ->values();

        if ($excelFiles->isEmpty()) {
            $this->warn("Tidak ada file Excel di folder: {$folderPath}");
            return self::FAILURE;
        }

        if ($this->option('all')) {
            $selectedFiles = $excelFiles;
            $this->info('Mengimpor semua file...');
        } else {
            $this->info("File Excel yang ditemukan di {$folderPath}:");
            $this->line('[0] Import semua file');
            foreach ($excelFiles as $index => $file) {
                $this->line('[' . ($index + 1) . '] ' . $file->getFilename());
            }

            $choice = (int) $this->ask('Masukkan nomor file yang ingin diimport', '0');

            if ($choice === 0) {
                $selectedFiles = $excelFiles;
                $this->info('Mengimpor semua file...');
            } elseif ($choice > 0 && $choice <= $excelFiles->count()) {
                $selectedFiles = collect([$excelFiles[$choice - 1]]);
                $this->info('Mengimpor file: ' . $excelFiles[$choice - 1]->getFilename());
            } else {
                $this->error('Pilihan tidak valid!');
                return self::FAILURE;
            }
        }

        $totalStart = microtime(true);

        foreach ($selectedFiles as $index => $file) {
            $fileStart = microtime(true);
            $this->info('➡️  Memproses file ke-' . ($index + 1) . ": {$file->getFilename()}");

            try {
                $stats = strtolower($file->getExtension()) === 'xlsx'
                    ? $this->importXlsxStreaming($file->getRealPath())
                    : $this->importSpreadsheetFallback($file->getRealPath());

                $elapsed = round(microtime(true) - $fileStart, 2);
                $this->info(
                    "✅ Selesai {$file->getFilename()} ({$elapsed}s) | " .
                    "Dibaca: {$stats['read']} baris | " .
                    "Dilewati: {$stats['skipped']} baris | " .
                    "Baris DB terupdate: {$stats['updated']}"
                );
            } catch (\Throwable $e) {
                $this->error("❌ Gagal memproses {$file->getFilename()}: " . $e->getMessage());
                return self::FAILURE;
            }
        }

        $totalElapsed = round(microtime(true) - $totalStart, 2);
        $this->info("🎉 Semua proses selesai dalam {$totalElapsed} detik.");

        return self::SUCCESS;
    }

    /**
     * Stream .xlsx single-pass via ZipArchive + XMLReader agar hemat memori dan cepat untuk file besar.
     */
    private function importXlsxStreaming(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException("Tidak bisa membuka file zip xlsx: {$filePath}");
        }

        try {
            $sharedStrings = $this->loadSharedStrings($zip);
            $sheetEntry = $this->resolveFirstWorksheetPath($zip);

            $stream = $zip->getStream($sheetEntry);
            if ($stream === false) {
                throw new \RuntimeException("Worksheet tidak ditemukan: {$sheetEntry}");
            }

            $tempXml = tempnam(sys_get_temp_dir(), 'xlsx_sheet_');
            $out = fopen($tempXml, 'wb');
            stream_copy_to_stream($stream, $out);
            fclose($out);
            fclose($stream);

            $reader = new XMLReader();
            if (!$reader->open($tempXml)) {
                @unlink($tempXml);
                throw new \RuntimeException("Gagal membaca XML worksheet: {$sheetEntry}");
            }

            $stats = ['read' => 0, 'skipped' => 0, 'updated' => 0];
            $colMap = null;
            $batch = [];

            try {
                while ($reader->read()) {
                    if ($reader->nodeType !== XMLReader::ELEMENT || $reader->name !== 'row') {
                        continue;
                    }

                    $rowCells = $this->readRowCells($reader, $sharedStrings);
                    if (empty($rowCells)) {
                        continue;
                    }

                    if ($colMap === null) {
                        $colMap = $this->resolveColumnMap($rowCells);
                        continue;
                    }

                    $stats['read']++;
                    $mapped = $this->mapRow($rowCells, $colMap);
                    if ($mapped === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    $key = $mapped['engine'] . '|' . $mapped['service_id'];
                    if (isset($batch[$key]) && $mapped['url'] === null && $batch[$key]['url'] !== null) {
                        $mapped['url'] = $batch[$key]['url'];
                    }
                    $batch[$key] = $mapped;

                    if (count($batch) >= self::BATCH_SIZE) {
                        $stats['updated'] += $this->flushBatch($batch);
                        $batch = [];

                        if ($stats['read'] % 50000 === 0) {
                            $this->line("   ... diproses {$stats['read']} baris (terupdate: {$stats['updated']})");
                        }
                    }
                }

                if (!empty($batch)) {
                    $stats['updated'] += $this->flushBatch($batch);
                }
            } finally {
                $reader->close();
                @unlink($tempXml);
            }

            return $stats;
        } finally {
            $zip->close();
        }
    }

    /**
     * Fallback untuk format .xls lama menggunakan PhpSpreadsheet.
     */
    private function importSpreadsheetFallback(string $filePath): array
    {
        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);
        $sheet = $spreadsheet->getSheet(0);

        $stats = ['read' => 0, 'skipped' => 0, 'updated' => 0];
        $colMap = null;
        $batch = [];

        foreach ($sheet->getRowIterator() as $row) {
            $rowCells = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(true);

            foreach ($cellIterator as $cell) {
                $rowCells[$cell->getColumn()] = (string) ($cell->getValue() ?? '');
            }

            if (empty($rowCells)) {
                continue;
            }

            if ($colMap === null) {
                $colMap = $this->resolveColumnMap($rowCells);
                continue;
            }

            $stats['read']++;
            $mapped = $this->mapRow($rowCells, $colMap);
            if ($mapped === null) {
                $stats['skipped']++;
                continue;
            }

            $key = $mapped['engine'] . '|' . $mapped['service_id'];
            if (isset($batch[$key]) && $mapped['url'] === null && $batch[$key]['url'] !== null) {
                $mapped['url'] = $batch[$key]['url'];
            }
            $batch[$key] = $mapped;

            if (count($batch) >= self::BATCH_SIZE) {
                $stats['updated'] += $this->flushBatch($batch);
                $batch = [];
            }
        }

        if (!empty($batch)) {
            $stats['updated'] += $this->flushBatch($batch);
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return $stats;
    }

    private function loadSharedStrings(ZipArchive $zip): array
    {
        $stream = $zip->getStream('xl/sharedStrings.xml');
        if ($stream === false) {
            return [];
        }

        $tempSs = tempnam(sys_get_temp_dir(), 'xlsx_ss_');
        $out = fopen($tempSs, 'wb');
        stream_copy_to_stream($stream, $out);
        fclose($out);
        fclose($stream);

        $strings = [];
        $reader = new XMLReader();
        if ($reader->open($tempSs)) {
            $current = '';
            $inSi = false;
            $inT = false;

            while ($reader->read()) {
                if ($reader->nodeType === XMLReader::ELEMENT) {
                    if ($reader->name === 'si') {
                        if ($reader->isEmptyElement) {
                            $strings[] = '';
                            continue;
                        }
                        $current = '';
                        $inSi = true;
                    } elseif ($inSi && $reader->name === 't' && !$reader->isEmptyElement) {
                        $inT = true;
                    }
                } elseif (
                    $inT &&
                    ($reader->nodeType === XMLReader::TEXT || $reader->nodeType === XMLReader::CDATA || $reader->nodeType === XMLReader::SIGNIFICANT_WHITESPACE)
                ) {
                    $current .= $reader->value;
                } elseif ($reader->nodeType === XMLReader::END_ELEMENT) {
                    if ($reader->name === 't') {
                        $inT = false;
                    } elseif ($reader->name === 'si') {
                        $strings[] = $current;
                        $inSi = false;
                    }
                }
            }
            $reader->close();
        }

        @unlink($tempSs);
        return $strings;
    }

    private function resolveFirstWorksheetPath(ZipArchive $zip): string
    {
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbookXml !== false && $relsXml !== false) {
            $wb = @simplexml_load_string($workbookXml);
            $rels = @simplexml_load_string($relsXml);

            if ($wb !== false && $rels !== false) {
                $sheets = $wb->xpath('//*[local-name()="sheet"]');
                if (!empty($sheets)) {
                    $attrs = $sheets[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                    $rId = (string) ($attrs['id'] ?? '');

                    foreach ($rels->Relationship as $rel) {
                        if ((string) $rel['Id'] === $rId) {
                            $target = ltrim((string) $rel['Target'], '/');
                            return str_starts_with($target, 'xl/') ? $target : 'xl/' . $target;
                        }
                    }
                }
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private function readRowCells(XMLReader $reader, array $sharedStrings): array
    {
        if ($reader->isEmptyElement) {
            return [];
        }

        $cells = [];
        $col = null;
        $type = '';
        $value = '';
        $inValue = false;

        while ($reader->read()) {
            if ($reader->nodeType === XMLReader::ELEMENT) {
                if ($reader->name === 'c') {
                    if ($reader->isEmptyElement) {
                        $col = null;
                        $type = '';
                        $value = '';
                        $inValue = false;
                        continue;
                    }
                    $ref = $reader->getAttribute('r') ?? '';
                    $col = preg_replace('/[^A-Z]/', '', strtoupper($ref));
                    $type = $reader->getAttribute('t') ?? '';
                    $value = '';
                    $inValue = false;
                } elseif ($col !== null && ($reader->name === 'v' || $reader->name === 't')) {
                    $inValue = true;
                }
            } elseif (
                $inValue &&
                ($reader->nodeType === XMLReader::TEXT || $reader->nodeType === XMLReader::CDATA || $reader->nodeType === XMLReader::SIGNIFICANT_WHITESPACE)
            ) {
                $value .= $reader->value;
            } elseif ($reader->nodeType === XMLReader::END_ELEMENT) {
                if ($reader->name === 'v' || $reader->name === 't') {
                    $inValue = false;
                } elseif ($reader->name === 'c') {
                    if ($col !== null && $col !== '') {
                        if ($type === 's' && $value !== '') {
                            $idx = (int) $value;
                            $cells[$col] = $sharedStrings[$idx] ?? '';
                        } else {
                            $cells[$col] = $value;
                        }
                    }
                    $col = null;
                } elseif ($reader->name === 'row') {
                    break;
                }
            }
        }

        return $cells;
    }

    private function resolveColumnMap(array $headerCells): array
    {
        $normalized = [];
        foreach ($headerCells as $col => $label) {
            $clean = strtolower(preg_replace('/\s+/', ' ', trim((string) $label)));
            $normalized[$clean] = $col;
        }

        $map = [
            'no_skpb'    => $normalized['no surat klaim ahass'] ?? null,
            'engine'     => $normalized['no mesin'] ?? null,
            'jenis_kpb'  => $normalized['type kpb(fisik/digital)'] ?? ($normalized['type kpb (fisik/digital)'] ?? null),
            'service_id' => $normalized['service id'] ?? null,
            'url'        => $normalized['url foto'] ?? ($normalized['url'] ?? null),
        ];

        $missing = array_keys(array_filter($map, fn ($v) => $v === null));
        if (!empty($missing)) {
            throw new \RuntimeException('Header kolom wajib tidak ditemukan: ' . implode(', ', $missing));
        }

        return $map;
    }

    private function mapRow(array $cells, array $colMap): ?array
    {
        $engine = strtoupper(trim((string) ($cells[$colMap['engine']] ?? '')));
        $serviceId = trim((string) ($cells[$colMap['service_id']] ?? ''));

        if ($engine === '' || $serviceId === '') {
            return null;
        }

        $noSkpb = trim((string) ($cells[$colMap['no_skpb']] ?? ''));
        $jenisKpb = strtolower(trim((string) ($cells[$colMap['jenis_kpb']] ?? '')));
        $url = trim((string) ($cells[$colMap['url']] ?? ''));

        return [
            'engine'     => $engine,
            'service_id' => $serviceId,
            'no_skpb'    => $noSkpb !== '' ? $noSkpb : null,
            'jenis_kpb'  => $jenisKpb !== '' ? $jenisKpb : null,
            'url'        => $url !== '' ? $url : null,
        ];
    }

    private function flushBatch(array $batch): int
    {
        if (empty($batch)) {
            return 0;
        }

        $engines = array_values(array_unique(array_column($batch, 'engine')));

        $records = RekapKpb::query()
            ->select(['id', 'engine', 'service_id', 'no_skpb', 'jenis_kpb', 'url'])
            ->whereIn('engine', $engines)
            ->get();

        if ($records->isEmpty()) {
            return 0;
        }

        $updated = 0;

        DB::transaction(function () use ($records, $batch, &$updated) {
            foreach ($records as $record) {
                $key = strtoupper(trim((string) $record->engine)) . '|' . trim((string) $record->service_id);
                $row = $batch[$key] ?? null;

                if ($row === null) {
                    continue;
                }

                $newNoSkpb   = $row['no_skpb'] ?? $record->no_skpb;
                $newJenisKpb = $row['jenis_kpb'] ?? $record->jenis_kpb;
                $newUrl      = $row['url'] ?? $record->url;

                if (
                    $record->no_skpb === $newNoSkpb &&
                    $record->jenis_kpb === $newJenisKpb &&
                    $record->url === $newUrl
                ) {
                    continue;
                }

                $record->update([
                    'no_skpb'   => $newNoSkpb,
                    'jenis_kpb' => $newJenisKpb,
                    'url'       => $newUrl,
                ]);

                $updated++;
            }
        });

        return $updated;
    }
}
