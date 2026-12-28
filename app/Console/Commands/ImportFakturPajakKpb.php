<?php

namespace App\Console\Commands;

use App\Models\FakturPajakKpb;
use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use XMLReader;
use ZipArchive;

#[Signature('import:faktur-pajak-kpb {--all : Import semua file Excel tanpa prompt} {--path= : Path folder khusus jika tidak di storage/assets/faktur_pajak_kpb}')]
#[Description('Import data Laporan Faktur Pajak KPB dari file Excel ke tabel faktur_pajak_kpbs')]
class ImportFakturPajakKpb extends Command
{
    private const BATCH_SIZE = 1000;

    public function handle(): int
    {
        ini_set('memory_limit', '1024M');
        ini_set('max_execution_time', 0);

        $folderPath = $this->option('path') ?: storage_path('assets/faktur_pajak_kpb');

        if (!File::exists($folderPath)) {
            File::ensureDirectoryExists($folderPath);
            $this->warn("Folder baru dibuat: {$folderPath}");
            $this->warn('Silakan masukkan file Excel Laporan Faktur Pajak KPB ke folder tersebut lalu jalankan ulang command ini.');
            return self::FAILURE;
        }

        $excelFiles = collect(File::files($folderPath))
            ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['xlsx', 'xls'], true))
            ->filter(fn ($file) => !str_starts_with($file->getFilename(), '~$'))
            ->sortBy(fn ($file) => $file->getFilename())
            ->values();

        if ($excelFiles->isEmpty()) {
            $this->warn("Tidak ada file Excel di folder: {$folderPath}");
            return self::FAILURE;
        }

        if ($this->option('all')) {
            $selectedFiles = $excelFiles;
            $this->info("Mengimpor semua {$excelFiles->count()} file...");
        } else {
            $this->info("File Excel yang ditemukan di {$folderPath}:");
            $this->line('[0] Import semua file (' . $excelFiles->count() . ' file)');
            foreach ($excelFiles as $index => $file) {
                $this->line('[' . ($index + 1) . '] ' . $file->getFilename());
            }

            $choice = (int) $this->ask('Masukkan nomor file yang ingin diimport', '0');

            if ($choice === 0) {
                $selectedFiles = $excelFiles;
                $this->info("Mengimpor semua {$excelFiles->count()} file...");
            } elseif ($choice > 0 && $choice <= $excelFiles->count()) {
                $selectedFiles = collect([$excelFiles[$choice - 1]]);
                $this->info('Mengimpor file: ' . $excelFiles[$choice - 1]->getFilename());
            } else {
                $this->error('Pilihan tidak valid!');
                return self::FAILURE;
            }
        }

        $totalStart = microtime(true);
        $grandStats = ['read' => 0, 'skipped' => 0, 'inserted' => 0, 'updated' => 0];

        foreach ($selectedFiles as $index => $file) {
            $fileStart = microtime(true);
            $this->info('➡️  Memproses file ke-' . ($index + 1) . '/' . $selectedFiles->count() . ": {$file->getFilename()}");

            try {
                $stats = strtolower($file->getExtension()) === 'xlsx'
                    ? $this->importXlsxStreaming($file->getRealPath())
                    : $this->importSpreadsheetFallback($file->getRealPath());

                $grandStats['read'] += $stats['read'];
                $grandStats['skipped'] += $stats['skipped'];
                $grandStats['inserted'] += $stats['inserted'];
                $grandStats['updated'] += $stats['updated'];

                $elapsed = round(microtime(true) - $fileStart, 2);
                $this->info(
                    "✅ Selesai {$file->getFilename()} ({$elapsed}s) | " .
                    "Dibaca: {$stats['read']} | Dilewati: {$stats['skipped']} | " .
                    "Insert: {$stats['inserted']} | Update: {$stats['updated']}"
                );
            } catch (\Throwable $e) {
                $this->error("❌ Gagal memproses {$file->getFilename()}: " . $e->getMessage());
                return self::FAILURE;
            }
        }

        $totalElapsed = round(microtime(true) - $totalStart, 2);
        $this->info(
            "🎉 Semua selesai ({$totalElapsed}s) | Total dibaca: {$grandStats['read']} | " .
            "Dilewati: {$grandStats['skipped']} | Insert: {$grandStats['inserted']} | Update: {$grandStats['updated']}"
        );

        return self::SUCCESS;
    }

    /**
     * Stream .xlsx single-pass via ZipArchive + XMLReader agar hemat memori.
     */
    private function importXlsxStreaming(string $filePath): array
    {
        $zip = new ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \RuntimeException("Tidak bisa membuka file xlsx: {$filePath}");
        }

        try {
            $sharedStrings = $this->loadSharedStrings($zip);
            $sheetEntry = $this->resolveFirstWorksheetPath($zip);

            $stream = $zip->getStream($sheetEntry);
            if ($stream === false) {
                throw new \RuntimeException("Worksheet tidak ditemukan: {$sheetEntry}");
            }

            $tempXml = tempnam(sys_get_temp_dir(), 'fp_kpb_sheet_');
            $out = fopen($tempXml, 'wb');
            stream_copy_to_stream($stream, $out);
            fclose($out);
            fclose($stream);

            $reader = new XMLReader();
            if (!$reader->open($tempXml)) {
                @unlink($tempXml);
                throw new \RuntimeException("Gagal membaca XML worksheet: {$sheetEntry}");
            }

            $stats = ['read' => 0, 'skipped' => 0, 'inserted' => 0, 'updated' => 0];
            $colMap = null;
            $batch = [];
            $streamStart = microtime(true);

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
                        if ($this->isHeaderRow($rowCells)) {
                            $colMap = $this->resolveColumnMap($rowCells);
                        }
                        continue;
                    }

                    $stats['read']++;
                    $mapped = $this->mapRow($rowCells, $colMap);
                    if ($mapped === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    $batch[] = $mapped;

                    if (count($batch) >= self::BATCH_SIZE) {
                        $res = $this->flushBatch($batch);
                        $stats['inserted'] += $res['inserted'];
                        $stats['updated'] += $res['updated'];
                        $batch = [];

                        if ($stats['read'] % 10000 < self::BATCH_SIZE) {
                            $sec = round(microtime(true) - $streamStart, 1);
                            $this->line("   ... {$stats['read']} baris | insert: {$stats['inserted']} | update: {$stats['updated']} ({$sec}s)");
                        }
                    }
                }

                if ($colMap === null) {
                    throw new \RuntimeException('Baris header Laporan Faktur Pajak KPB tidak ditemukan.');
                }

                if (!empty($batch)) {
                    $res = $this->flushBatch($batch);
                    $stats['inserted'] += $res['inserted'];
                    $stats['updated'] += $res['updated'];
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
     * Fallback untuk file .xls lama menggunakan PhpSpreadsheet.
     */
    private function importSpreadsheetFallback(string $filePath): array
    {
        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);
        $sheet = $spreadsheet->getSheet(0);

        $stats = ['read' => 0, 'skipped' => 0, 'inserted' => 0, 'updated' => 0];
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
                if ($this->isHeaderRow($rowCells)) {
                    $colMap = $this->resolveColumnMap($rowCells);
                }
                continue;
            }

            $stats['read']++;
            $mapped = $this->mapRow($rowCells, $colMap);
            if ($mapped === null) {
                $stats['skipped']++;
                continue;
            }

            $batch[] = $mapped;

            if (count($batch) >= self::BATCH_SIZE) {
                $res = $this->flushBatch($batch);
                $stats['inserted'] += $res['inserted'];
                $stats['updated'] += $res['updated'];
                $batch = [];
            }
        }

        if ($colMap === null) {
            throw new \RuntimeException('Baris header Laporan Faktur Pajak KPB tidak ditemukan.');
        }

        if (!empty($batch)) {
            $res = $this->flushBatch($batch);
            $stats['inserted'] += $res['inserted'];
            $stats['updated'] += $res['updated'];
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

        $tempSs = tempnam(sys_get_temp_dir(), 'fp_kpb_ss_');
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

    private function isHeaderRow(array $rowCells): bool
    {
        $labels = array_map(fn ($v) => $this->normalizeHeader((string) $v), $rowCells);
        $hasEngine = in_array('no. mesin', $labels, true) || in_array('no mesin', $labels, true);

        return $hasEngine && in_array('billing doc', $labels, true);
    }

    private function normalizeHeader(string $label): string
    {
        return strtolower(preg_replace('/\s+/', ' ', trim($label)));
    }

    private function resolveColumnMap(array $headerCells): array
    {
        $map = [];
        $ppnColumns = [];

        foreach ($headerCells as $col => $rawLabel) {
            $label = $this->normalizeHeader((string) $rawLabel);
            if ($label === 'ppn') {
                $ppnColumns[] = $col;
                continue;
            }
            $map[$label] = $col;
        }

        $resolved = [
            'group_dealer'            => $map['group dealer'] ?? null,
            'region'                  => $map['region'] ?? null,
            'dealer'                  => $map['dealer'] ?? null,
            'kode_main_dealer'        => $map['kode main dealer'] ?? null,
            'kode_ahass'              => $map['kode ahass'] ?? null,
            'divisi'                  => $map['divisi'] ?? null,
            'tipe_unit'               => $map['tipe unit'] ?? null,
            'no_mesin'                => $map['no. mesin'] ?? ($map['no mesin'] ?? null),
            'tahun'                   => $map['tahun'] ?? null,
            'tgl_servis'              => $map['tgl. servis'] ?? ($map['tgl servis'] ?? null),
            'billing_doc'             => $map['billing doc'] ?? null,
            'tgl_billing'             => $map['tgl. billing'] ?? ($map['tgl billing'] ?? null),
            'billing_document'        => $map['billing document'] ?? null,
            'assignment'              => $map['assignment'] ?? null,
            'reference'               => $map['reference'] ?? null,
            'dpp'                     => $map['dpp'] ?? null,
            'ppn'                     => $ppnColumns[0] ?? null,
            'no_skpb'                 => $map['no. skpb'] ?? ($map['no skpb'] ?? null),
            'tgl_skpb'                => $map['tgl. skpb'] ?? ($map['tgl skpb'] ?? null),
            'no_ttpk'                 => $map['no. ttpk'] ?? ($map['no ttpk'] ?? null),
            'tgl_ttpk'                => $map['tgl. ttpk'] ?? ($map['tgl ttpk'] ?? null),
            'clearing_ar'             => $map['clearing ar'] ?? null,
            'no_pelanggan'            => $map['no. pelanggan'] ?? ($map['no pelanggan'] ?? null),
            'nama_pelanggan'          => $map['nama pelanggan'] ?? null,
            'sales_document'          => $map['sales document'] ?? null,
            'tgl_faktur'              => $map['tgl. faktur'] ?? ($map['tgl faktur'] ?? null),
            'no_faktur_djp'           => $map['no. faktur djp'] ?? ($map['no faktur djp'] ?? null),
            'no_faktur_sap'           => $map['no. faktur sap'] ?? ($map['no faktur sap'] ?? null),
            'harga_material'          => $map['harga material'] ?? null,
            'harga_jasa'              => $map['harga jasa'] ?? null,
            'harga_pokok'             => $map['harga pokok'] ?? null,
            'ppn_pokok'               => $ppnColumns[1] ?? ($ppnColumns[0] ?? null),
            'harga_pokok_ppn'         => $map['harga pokok+ppn'] ?? null,
            'pph'                     => $map['pph'] ?? null,
            'total_yang_akan_dibayar' => $map['total yang akan dibayar'] ?? null,
            'status_kpb'              => $map['status kpb'] ?? null,
        ];

        if ($resolved['no_mesin'] === null || $resolved['billing_doc'] === null) {
            throw new \RuntimeException('Kolom wajib (No. Mesin / Billing Doc) tidak ditemukan pada header.');
        }

        return $resolved;
    }

    private function mapRow(array $cells, array $colMap): ?array
    {
        $noMesin = $this->cleanString($cells, $colMap['no_mesin']);
        $billingDoc = $this->cleanString($cells, $colMap['billing_doc']);

        if ($noMesin === null && $billingDoc === null) {
            return null;
        }

        $tahunRaw = $this->cleanString($cells, $colMap['tahun']);

        return [
            'group_dealer'            => $this->cleanString($cells, $colMap['group_dealer']),
            'region'                  => $this->cleanString($cells, $colMap['region']),
            'dealer'                  => $this->cleanString($cells, $colMap['dealer']),
            'kode_main_dealer'        => $this->cleanString($cells, $colMap['kode_main_dealer']),
            'kode_ahass'              => $this->cleanString($cells, $colMap['kode_ahass']),
            'divisi'                  => $this->cleanString($cells, $colMap['divisi']),
            'tipe_unit'               => $this->cleanString($cells, $colMap['tipe_unit']),
            'no_mesin'                => $noMesin !== null ? strtoupper($noMesin) : null,
            'tahun'                   => ($tahunRaw !== null && is_numeric($tahunRaw)) ? (int) $tahunRaw : null,
            'tgl_servis'              => $this->parseDate($cells, $colMap['tgl_servis']),
            'billing_doc'             => $billingDoc,
            'tgl_billing'             => $this->parseDate($cells, $colMap['tgl_billing']),
            'billing_document'        => $this->cleanString($cells, $colMap['billing_document']),
            'assignment'              => $this->cleanString($cells, $colMap['assignment']),
            'reference'               => $this->cleanString($cells, $colMap['reference']),
            'dpp'                     => $this->parseDecimal($cells, $colMap['dpp']),
            'ppn'                     => $this->parseDecimal($cells, $colMap['ppn']),
            'no_skpb'                 => $this->cleanString($cells, $colMap['no_skpb']),
            'tgl_skpb'                => $this->parseDate($cells, $colMap['tgl_skpb']),
            'no_ttpk'                 => $this->cleanString($cells, $colMap['no_ttpk']),
            'tgl_ttpk'                => $this->parseDate($cells, $colMap['tgl_ttpk']),
            'clearing_ar'             => $this->parseDate($cells, $colMap['clearing_ar']),
            'no_pelanggan'            => $this->cleanString($cells, $colMap['no_pelanggan']),
            'nama_pelanggan'          => $this->cleanString($cells, $colMap['nama_pelanggan']),
            'sales_document'          => $this->cleanString($cells, $colMap['sales_document']),
            'tgl_faktur'              => $this->parseDate($cells, $colMap['tgl_faktur']),
            'no_faktur_djp'           => $this->cleanString($cells, $colMap['no_faktur_djp']),
            'no_faktur_sap'           => $this->cleanString($cells, $colMap['no_faktur_sap']),
            'harga_material'          => $this->parseDecimal($cells, $colMap['harga_material']),
            'harga_jasa'              => $this->parseDecimal($cells, $colMap['harga_jasa']),
            'harga_pokok'             => $this->parseDecimal($cells, $colMap['harga_pokok']),
            'ppn_pokok'               => $this->parseDecimal($cells, $colMap['ppn_pokok']),
            'harga_pokok_ppn'         => $this->parseDecimal($cells, $colMap['harga_pokok_ppn']),
            'pph'                     => $this->parseDecimal($cells, $colMap['pph']),
            'total_yang_akan_dibayar' => $this->parseDecimal($cells, $colMap['total_yang_akan_dibayar']),
            'status_kpb'              => $this->cleanString($cells, $colMap['status_kpb']),
        ];
    }

    private function cleanString(array $cells, ?string $col): ?string
    {
        if ($col === null || !array_key_exists($col, $cells)) {
            return null;
        }

        $val = trim((string) $cells[$col]);
        if ($val === '' || $val === '-') {
            return null;
        }

        return $val;
    }

    private function parseDecimal(array $cells, ?string $col): ?string
    {
        $val = $this->cleanString($cells, $col);
        if ($val === null) {
            return null;
        }

        $normalized = str_replace(',', '', $val);
        if (!is_numeric($normalized)) {
            return null;
        }

        return number_format((float) $normalized, 2, '.', '');
    }

    private function parseDate(array $cells, ?string $col): ?string
    {
        $val = $this->cleanString($cells, $col);
        if ($val === null) {
            return null;
        }

        if (is_numeric($val) && (float) $val > 1000) {
            try {
                return ExcelDate::excelToDateTimeObject((float) $val)->format('Y-m-d');
            } catch (\Throwable) {
                return null;
            }
        }

        foreach (['d/m/Y', 'Y-m-d', 'd-M-Y', 'd-M-y', 'd-m-Y'] as $format) {
            try {
                $dt = Carbon::createFromFormat($format, $val);
                if ($dt !== false) {
                    return $dt->format('Y-m-d');
                }
            } catch (\Throwable) {
                // coba format berikutnya
            }
        }

        try {
            return Carbon::parse($val)->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    private function flushBatch(array $batch): array
    {
        if (empty($batch)) {
            return ['inserted' => 0, 'updated' => 0];
        }

        // Deduplikasi dalam batch berdasarkan (billing_doc, no_mesin, assignment)
        $deduped = [];
        foreach ($batch as $row) {
            $deduped[$this->rowKey($row)] = $row;
        }

        $billingDocs = array_values(array_unique(array_filter(array_column($deduped, 'billing_doc'))));

        $existingByKey = collect();
        if (!empty($billingDocs)) {
            $existingByKey = FakturPajakKpb::query()
                ->whereIn('billing_doc', $billingDocs)
                ->get()
                ->keyBy(fn (FakturPajakKpb $item) => $this->rowKey($item->toArray()));
        }

        $now = now()->toDateTimeString();
        $toInsert = [];
        $updated = 0;

        DB::transaction(function () use ($deduped, $existingByKey, $now, &$toInsert, &$updated) {
            foreach ($deduped as $key => $row) {
                /** @var FakturPajakKpb|null $existing */
                $existing = $existingByKey->get($key);

                if ($existing === null) {
                    $row['created_at'] = $now;
                    $row['updated_at'] = $now;
                    $toInsert[] = $row;
                    continue;
                }

                $dirty = false;
                foreach ($row as $col => $val) {
                    $current = $existing->{$col};
                    if ((string) ($current ?? '') !== (string) ($val ?? '')) {
                        $dirty = true;
                        break;
                    }
                }

                if ($dirty) {
                    $existing->update($row);
                    $updated++;
                }
            }

            if (!empty($toInsert)) {
                foreach (array_chunk($toInsert, 500) as $chunk) {
                    FakturPajakKpb::insert($chunk);
                }
            }
        });

        return [
            'inserted' => count($toInsert),
            'updated'  => $updated,
        ];
    }

    private function rowKey(array $row): string
    {
        return implode('|', [
            strtoupper(trim((string) ($row['billing_doc'] ?? ''))),
            strtoupper(trim((string) ($row['no_mesin'] ?? ''))),
            strtoupper(trim((string) ($row['assignment'] ?? ''))),
        ]);
    }
}
