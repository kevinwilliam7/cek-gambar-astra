<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Throwable;

/**
 * Alur:
 *  1. Pilih sheet bulan di file Rekap_KPB_SO_xxxx.xlsx (mis. "Nov (KPB Okt - Nov 26)")
 *  2. Pilih tahap (blok "OUTGOING THP n") di sheet itu -> dapat daftar No. Surat
 *  3. Cari file No. Surat tsb di folder fisik dan digital
 *  4. Dari file yang ketemu, ambil baris yang kolom Ket terisi (= reject)
 *  5. Tulis ke sheet "Reject by MD (KPB Fisik)" / "Reject by MD (KPB Digital)"
 *     sesuai folder tempat file ditemukan.
 *
 * Contoh:
 *   php artisan app:export-reject-tahap-s-o
 *   php artisan app:export-reject-tahap-s-o --bulan=11 --tahun=2026 --sheet=Nov --tahap=2
 *
 * Install dulu bila belum ada:
 *   composer require phpoffice/phpspreadsheet
 */
#[Signature('app:export-reject-tahap-s-o
        {--bulan= : Bulan folder, mis. 11}
        {--tahun= : Tahun folder, mis. 2026}
        {--rekap= : Path file Rekap KPB SO, default storage/assets/Rekap KPB SO tahun.xlsx}
        {--sheet= : Sheet bulan di file rekap, nama atau nomor urut}
        {--tahap= : Nomor tahap, mis. 2 atau 1,3 atau semua}
        {--output-dir= : Folder output, default storage/exports/export_reject_tahap_nomor_tahun_bulan}
        {--tampilkan-revisi : Ikut masukkan baris yang Ket-nya berisi kata revisi, default dilewati}
        {--timpa : Timpa isi sheet output, default ditambahkan}')]
#[Description('Pilih sheet dan tahap dari Rekap KPB SO, lalu rekap baris reject dari file SO di folder fisik dan digital')]
class ExportRejectTahapSO extends Command
{
    /** Folder dasar file SO. */
    private const BASE_DIR = 'assets/list_kpb/so';

    /** Nama sheet pada file source. */
    private const SOURCE_DETAIL_SHEET = 'Report Detail KPB';
    private const SOURCE_REKAP_SHEET  = 'Report Rekap KPB';

    /**
     * Definisi sheet output. Urutan kolom = urutan header di file template
     * "Rekap_Reject_SO_AYANI_2026 (DONE).xlsx". Format: header => field.
     */
    private const SHEETS = [
        'ahm' => [
            'title'   => 'Reject by AHM',
            'columns' => [
                'No. Surat Klaim' => 'surat',
                'Nosin'           => 'nosin',
                'Tgl Beli'        => 'tgl_beli',
                'Servis ID'       => 'servis_id',
                'KM'              => 'km',
                'Tgl Servis'      => 'tgl_servis',
                'Reason'          => 'reason',
            ],
        ],
        'md-fisik' => [
            'title'   => 'Reject by MD (KPB Fisik)',
            'columns' => [
                'No. Surat Klaim' => 'surat',
                'Nosin'           => 'nosin',
                'Servis ID'       => 'servis_id',
                'Tgl Beli'        => 'tgl_beli',
                'Tgl Servis'      => 'tgl_servis',
                'KM'              => 'km',
                'Reason'          => 'reason',
            ],
        ],
        'md-digital' => [
            'title'   => 'Reject by MD (KPB Digital)',
            'columns' => [
                'No. Surat Klaim' => 'surat',
                'Nosin'           => 'nosin',
                'Servis ID'       => 'servis_id',
                'Tgl Beli'        => 'tgl_beli',
                'Tgl Servis'      => 'tgl_servis',
                'KM'              => 'km',
                'Reason'          => 'reason',
            ],
        ],
        'dispen' => [
            'title'   => 'KPB pengajuan dispen',
            'columns' => [
                'AHASS Name'  => 'ahass',
                'Frame #'     => 'frame',      // tidak ada di file source -> dikosongkan
                'Engine #'    => 'nosin',
                'Buy Date'    => 'tgl_beli',
                'Service ID'  => 'servis_id',
                'Usage (KM)'  => 'km',
                'Service Date' => 'tgl_servis',
            ],
        ],
    ];

    /** Alias header kolom di file source (sudah dinormalisasi: huruf kecil, tanpa simbol). */
    private const HEADER_ALIASES = [
        'nosin'      => ['noengine', 'nomorengine', 'nosin'],
        'servis_id'  => ['serviceke', 'serviske', 'serviceid', 'servisid'],
        'tgl_beli'   => ['tglbeli', 'tanggalbeli'],
        'tgl_servis' => ['tglservice', 'tglservis', 'tanggalservice', 'tanggalservis'],
        'km'         => ['km'],
        'reason'     => ['ket', 'keterangan'],
        'surat'      => ['surat', 'nosurat', 'nosuratklaim', 'nomorsurat', 'noskpb', 'nomorskpb', 'skpb'],
    ];

    public function handle(): int
    {
        // ---------- 1. Folder periode ----------
        $bulan = $this->option('bulan') ?: $this->ask('Bulan folder (contoh: 11)', date('n'));
        $tahun = $this->option('tahun') ?: $this->ask('Tahun folder', date('Y'));

        $periodDir = storage_path(self::BASE_DIR . DIRECTORY_SEPARATOR . "kpb_so_{$bulan}_{$tahun}");
        if (!is_dir($periodDir)) {
            $this->error("Folder tidak ditemukan: {$periodDir}");
            return self::FAILURE;
        }

        // ---------- 2. File rekap -> pilih sheet bulan ----------
        $rekapPath = $this->resolveRekapPath($periodDir, $tahun);
        if (!$rekapPath) {
            $this->error("File Rekap KPB SO tidak ditemukan: storage/assets/Rekap KPB SO {$tahun}.xlsx. Cek lokasinya atau pakai --rekap=");
            return self::FAILURE;
        }
        $this->line("Rekap: {$rekapPath}");

        $sheetName = $this->chooseRekapSheet($rekapPath, (int) $bulan);
        if ($sheetName === null) {
            $this->error('Sheet rekap tidak valid.');
            return self::FAILURE;
        }

        // ---------- 3. Pilih tahap ----------
        $blocks = $this->readTahapBlocks($rekapPath, $sheetName);
        if (!$blocks) {
            $this->error("Tidak ada blok 'OUTGOING THP' di sheet '{$sheetName}'.");
            return self::FAILURE;
        }

        $chosen = $this->chooseTahap($blocks);
        if (!$chosen) {
            $this->error('Tahap tidak valid.');
            return self::FAILURE;
        }

        // Kumpulkan No. Surat dari tahap terpilih (kunci = bentuk baku nomor surat).
        $wanted = []; // canonical => ['surat'=>asli, 'note'=>fisik/digital, 'so'=>cabang, 'thp'=>no]
        foreach ($chosen as $blk) {
            foreach ($blk['items'] as $it) {
                $key = $this->canonicalSurat($it['surat']);
                if ($key !== '') {
                    $wanted[$key] = $it + ['thp' => $blk['no']];
                }
            }
        }
        $this->info(count($wanted) . ' No. Surat dari tahap: ' . implode(', ', array_map(fn ($b) => 'THP ' . $b['no'], $chosen)));

        // Peta semua surat di semua tahap (untuk keterangan file yang terlewati).
        $allSurat = []; // canonical => nomor THP
        foreach ($blocks as $blk) {
            foreach ($blk['items'] as $it) {
                $key = $this->canonicalSurat($it['surat']);
                if ($key !== '') {
                    $allSurat[$key] = $blk['no'];
                }
            }
        }
        $skipped = []; // file di folder yang suratnya bukan bagian dari tahap terpilih

        // ---------- 4. Cari di folder fisik & digital ----------
        $withRevisi  = (bool) $this->option('tampilkan-revisi');
        $totalRevisi = 0;
        $rowsByAhass = []; // nama AHASS => ['md-fisik' => [...], 'md-digital' => [...]]
        $found       = [];
        $summary     = [];

        foreach (['fisik' => 'md-fisik', 'digital' => 'md-digital'] as $folder => $sheetKey) {
            $dir = $periodDir . DIRECTORY_SEPARATOR . $folder;
            if (!is_dir($dir)) {
                $this->warn("Folder '{$folder}' tidak ada, dilewati: {$dir}");
                continue;
            }

            foreach ($this->listExcelFiles($dir) as $file) {
                // Urutan baca: sheet detail (kolom surat) -> sheet rekap.
                [$inName, $source] = $this->suratsForFile($file);
                $hits = array_values(array_intersect($inName, array_keys($wanted)));

                if ($inName) {
                    $this->line('  ' . basename($file) . " -> nomor surat dibaca dari {$source}: " . implode(', ', $inName));
                }

                // Surat di file yang tidak termasuk tahap terpilih.
                $notChosen = array_values(array_diff($inName, array_keys($wanted)));
                if (!$inName) {
                    $skipped[] = [$folder, basename($file), '-', 'Nomor surat tidak ditemukan (sheet detail & sheet rekap)'];
                } else {
                    foreach ($notChosen as $s) {
                        $skipped[] = [
                            $folder,
                            basename($file),
                            $s,
                            isset($allSurat[$s])
                                ? "Ada di THP {$allSurat[$s]} (bukan tahap terpilih)"
                                : 'TIDAK ada di sheet rekap manapun',
                        ];
                    }
                }

                if (!$hits) {
                    continue; // file ini bukan bagian dari tahap terpilih
                }

                try {
                    $result = $this->extractRejects($file, $hits, $withRevisi);
                } catch (Throwable $e) {
                    $this->error(basename($file) . ' -> gagal dibaca: ' . $e->getMessage());
                    $summary[] = [$folder, '-', basename($file), implode(', ', $hits), '-', 'ERROR', '-'];
                    continue;
                }

                foreach ($hits as $h) {
                    $found[$h] = $folder;
                    $noteRekap = $wanted[$h]['note'] ?? '';
                    if ($noteRekap !== '' && $noteRekap !== $folder) {
                        $this->warn("{$h}: di rekap tertulis '{$noteRekap}' tapi file ada di folder '{$folder}'");
                    }
                }

                foreach ($result['rows'] as $r) {
                    $ahassName = $r['ahass'] !== '' ? $r['ahass'] : 'TANPA AHASS';
                    $rowsByAhass[$ahassName][$sheetKey][] = $r;
                }
                $totalRevisi += $result['revisi'];
                $summary[] = [$folder, $result['ahass'] ?: '-', basename($file), implode(', ', $hits), $result['total'], count($result['rows']), $result['revisi']];
            }
        }

        $this->table(['Folder', 'AHASS', 'File', 'No. Surat', 'Total baris', 'Reject', $withRevisi ? 'Revisi (ikut)' : 'Revisi (dilewati)'], $summary);
        if ($totalRevisi > 0 && !$withRevisi) {
            $this->warn("{$totalRevisi} baris berketerangan revisi tidak dimasukkan. Pakai --tampilkan-revisi kalau ingin ikut dimasukkan.");
        }

        $missing = array_diff_key($wanted, $found);
        if ($missing) {
            $this->warn('No. Surat di tahap ini yang filenya TIDAK ketemu di folder fisik/digital:');
            foreach ($missing as $m) {
                $this->line("  - {$m['surat']}  (THP {$m['thp']}, {$m['so']}, {$m['note']})");
            }
        }

        if ($skipped) {
            $this->newLine();
            $this->warn(count($skipped) . ' file/surat di folder yang TIDAK masuk tahap terpilih (tidak diexport):');
            $this->table(['Folder', 'File', 'No. Surat', 'Keterangan'], $skipped);
        }

        if (!$rowsByAhass) {
            $this->warn('Tidak ada baris reject yang dimasukkan (Ket kosong, atau semuanya revisi). File output tidak diubah.');
            return self::SUCCESS;
        }

        // ---------- 5. Tulis ke Excel, satu file per AHASS ----------
        $tahapLabel = count($chosen) === count($blocks) && count($blocks) > 1
            ? 'semua'
            : implode('-', array_map(fn ($b) => $b['no'], $chosen));
        $outDir = rtrim($this->option('output-dir')
            ?: storage_path('exports/export_reject_tahap_' . $tahapLabel . '_' . $tahun . '_' . $bulan), '\\/');
        $timpa  = (bool) $this->option('timpa');

        ksort($rowsByAhass);
        foreach ($rowsByAhass as $ahassName => $rowsBySheet) {
            $outputPath = $outDir . DIRECTORY_SEPARATOR
                . 'Rekap Reject SO ' . $this->slug($ahassName) . "_DONE.xlsx";

            $written = $this->writeOutput($outputPath, $rowsBySheet + ['md-fisik' => [], 'md-digital' => []], $timpa);

            $this->newLine();
            $this->info("AHASS: {$ahassName}");
            foreach ($written as $title => $n) {
                $this->line("  {$n} baris ditulis ke sheet '{$title}'");
            }
            $this->line("  Output: {$outputPath}");
        }

        return self::SUCCESS;
    }

    // =====================================================================
    //  Membaca file rekap: sheet bulan & tahap
    // =====================================================================

    private function resolveRekapPath(string $periodDir, string $tahun): ?string
    {
        if ($opt = $this->option('rekap')) {
            return is_file($opt) ? $opt : null;
        }

        // Lokasi utama: storage/assets/Rekap KPB SO {tahun}.xlsx
        foreach (['xlsx', 'xls'] as $ext) {
            $main = storage_path('assets' . DIRECTORY_SEPARATOR . "Rekap KPB SO {$tahun}.{$ext}");
            if (is_file($main)) {
                return $main;
            }
        }

        // Cadangan: cari file yang namanya memuat "Rekap KPB SO" di storage/assets, folder periode, folder so.
        $dirs = [
            storage_path('assets'),
            $periodDir,
            storage_path(self::BASE_DIR),
        ];

        $cands = [];
        foreach ($dirs as $d) {
            if (!is_dir($d)) {
                continue;
            }
            foreach (scandir($d) as $name) {
                if (str_starts_with($name, '~$') || !preg_match('/\.xlsx?$/i', $name)) {
                    continue;
                }
                if (preg_match('/rekap[\s_]*kpb[\s_]*so/i', $name)) {
                    $cands[] = $d . DIRECTORY_SEPARATOR . $name;
                }
            }
            if ($cands) {
                break; // folder yang lebih prioritas sudah ketemu, tidak perlu cari ke folder lain
            }
        }
        if (!$cands) {
            return null;
        }
        usort($cands, fn ($a, $b) => filemtime($b) <=> filemtime($a)); // yang terbaru
        return $cands[0];
    }

    private function chooseRekapSheet(string $path, int $bulan): ?string
    {
        $reader = IOFactory::createReaderForFile($path);
        $names  = array_values($reader->listWorksheetNames($path));

        if ($given = $this->option('sheet')) {
            if (ctype_digit((string) $given) && isset($names[(int) $given - 1])) {
                return $names[(int) $given - 1];
            }
            foreach ($names as $n) {
                if (stripos($n, (string) $given) !== false) {
                    return $n;
                }
            }
            return null;
        }

        $default = isset($names[$bulan - 1]) ? $bulan - 1 : count($names) - 1;
        $answer  = $this->choice('Pilih sheet bulan di file rekap', $names, $default);

        return in_array($answer, $names, true) ? $answer : null;
    }

    /**
     * Baca sheet bulan lalu pecah jadi blok tahap. Tiap blok = baris-baris data
     * sebelum baris "OUTGOING THP n".
     *
     * @return array<int, array{no:int, date:string, items:array}>
     */
    private function readTahapBlocks(string $path, string $sheetName): array
    {
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $reader->setLoadSheetsOnly([$sheetName]);
        $ss = $reader->load($path);
        $ws = $ss->getSheetByName($sheetName);

        // Kolom "Note" (Fisik/Digital) bergeser kalau ada kolom Revisi, jadi cari lewat header.
        $noteCol    = null;
        $highestCol = Coordinate::columnIndexFromString($ws->getHighestDataColumn(1));
        for ($c = 1; $c <= $highestCol; $c++) {
            if ($this->normalize((string) $ws->getCell([$c, 1])->getValue()) === 'note') {
                $noteCol = $c;
                break;
            }
        }

        $blocks  = [];
        $current = [];
        $so      = '';
        $high    = $ws->getHighestDataRow();

        for ($r = 2; $r <= $high; $r++) {
            $a = $this->clean((string) $ws->getCell([1, $r])->getValue());
            $b = $this->clean((string) $ws->getCell([2, $r])->getValue());
            if ($a !== '') {
                $so = $a;
            }
            if ($b === '') {
                continue;
            }

            if (preg_match('/^OUTGOING\s+THP\s*(\d+)/i', $b, $m)) {
                $blocks[] = [
                    'no'    => (int) $m[1],
                    'date'  => $noteCol ? $this->formatDate($ws->getCell([$noteCol, $r])->getValue()) : '',
                    'items' => $current,
                ];
                $current = [];
                continue;
            }
            if (preg_match('/^TOTAL/i', $b)) {
                $current = [];
                continue;
            }

            $current[] = [
                'surat' => $b,
                'so'    => $so,
                'note'  => $noteCol ? strtolower($this->clean((string) $ws->getCell([$noteCol, $r])->getValue())) : '',
            ];
        }

        $ss->disconnectWorksheets();
        return $blocks;
    }

    /** @return array<int, array>|null blok yang dipilih */
    private function chooseTahap(array $blocks): ?array
    {
        $byNo = [];
        foreach ($blocks as $b) {
            $byNo[$b['no']] = $b;
        }

        // Dari option, mis. --tahap=2 / 1,3 / semua
        if ($given = $this->option('tahap')) {
            if (strtolower(trim($given)) === 'semua') {
                return array_values($byNo);
            }
            $out = [];
            foreach (preg_split('/[\s,]+/', $given, -1, PREG_SPLIT_NO_EMPTY) as $n) {
                if (!isset($byNo[(int) $n])) {
                    return null;
                }
                $out[] = $byNo[(int) $n];
            }
            return $out ?: null;
        }

        // Interaktif
        $labels = ['Semua tahap'];
        foreach ($byNo as $no => $b) {
            $labels[] = sprintf('THP %d  |  %s  |  %d SKPB', $no, $b['date'] ?: '-', count($b['items']));
        }
        $answers = (array) $this->choice(
            'Pilih tahap (boleh lebih dari satu, pisahkan dengan koma)',
            $labels,
            (string) (count($labels) - 1), // default: tahap terakhir
            null,
            true
        );

        if (in_array($labels[0], $answers, true)) {
            return array_values($byNo);
        }

        $out = [];
        foreach ($answers as $ans) {
            if (preg_match('/^THP\s+(\d+)/', $ans, $m) && isset($byNo[(int) $m[1]])) {
                $out[] = $byNo[(int) $m[1]];
            }
        }
        return $out ?: null;
    }

    private function formatDate(mixed $v): string
    {
        if ($v === null || $v === '') {
            return '';
        }
        if (is_numeric($v)) {
            try {
                return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($v)->format('d/m/Y');
            } catch (Throwable) {
                return (string) $v;
            }
        }
        return trim((string) $v);
    }

    // =====================================================================
    //  Nomor surat
    // =====================================================================

    private const SURAT_REGEX = '/\d{4,5}-\d{6}_\d{4}/';

    /** Bentuk baku nomor surat (buang spasi/nbsp/huruf nyasar di belakang). */
    private function canonicalSurat(string $s): string
    {
        return preg_match(self::SURAT_REGEX, $this->clean($s), $m) ? $m[0] : '';
    }

    /** Semua nomor surat yang ada di nama file (satu file bisa memuat lebih dari satu). */
    private function suratsInFilename(string $file): array
    {
        preg_match_all(self::SURAT_REGEX, basename($file), $m);
        return array_values(array_unique($m[0]));
    }

    /**
     * Nomor surat sebuah file (nama file tidak dipakai), dengan urutan:
     *  1. sheet detail (kolom Surat / No Surat / Nomor SKPB / No SKPB)
     *  2. sheet rekap (A2 dan kolom Nomor SKPB)
     *
     * @return array{0: array<int,string>, 1: string} [daftar surat, sumber]
     */
    private function suratsForFile(string $file): array
    {
        try {
            $reader = IOFactory::createReaderForFile($file);
            $reader->setReadDataOnly(true);
            $ss = $reader->load($file);
        } catch (Throwable) {
            return [[], 'file gagal dibaca'];
        }

        try {
            // 2. Sheet detail: kolom surat.
            $detail = $ss->getSheetByName(self::SOURCE_DETAIL_SHEET) ?? $this->findSheetWithHeader($ss);
            if ($detail) {
                $map = $this->mapHeaders($detail);
                if (isset($map['surat'])) {
                    $found = [];
                    $high  = $detail->getHighestDataRow();
                    for ($r = 2; $r <= $high; $r++) {
                        $s = $this->canonicalSurat($this->cellString($detail, $map['surat'], $r));
                        if ($s !== '') {
                            $found[$s] = true;
                        }
                    }
                    if ($found) {
                        return [array_keys($found), 'kolom surat sheet detail'];
                    }
                }
            }

            // 3. Sheet rekap: A2 (judul) dan kolom "Nomor SKPB" (A-C).
            $rekap = $ss->getSheetByName(self::SOURCE_REKAP_SHEET) ?? $ss->getSheet(0);
            if ($rekap) {
                $found = [];
                $high  = min($rekap->getHighestDataRow(), 300);
                for ($r = 1; $r <= $high; $r++) {
                    for ($c = 1; $c <= 3; $c++) {
                        $s = $this->canonicalSurat((string) $rekap->getCell([$c, $r])->getValue());
                        if ($s !== '') {
                            $found[$s] = true;
                        }
                    }
                }
                if ($found) {
                    return [array_keys($found), 'sheet rekap'];
                }
            }
        } finally {
            $ss->disconnectWorksheets();
        }

        return [[], '-'];
    }

    /** Nama AHASS jadi aman untuk nama file, mis. "H726 - ASTRA MOTOR AHMAD YANI" => H726_ASTRA_MOTOR_AHMAD_YANI */
    private function slug(string $name): string
    {
        $slug = preg_replace('/[^A-Za-z0-9]+/', '_', $name);
        return trim($slug, '_') ?: 'TANPA_AHASS';
    }

    private function clean(string $s): string
    {
        return trim(str_replace("\xc2\xa0", ' ', $s));
    }

    // =====================================================================
    //  Membaca file source
    // =====================================================================

    /**
     * Ambil baris reject dari 1 file.
     *
     * Catatan: file berekstensi .xls dari sistem ternyata berformat xlsx.
     * IOFactory mendeteksi format dari isi file, bukan dari ekstensi,
     * jadi aman dipakai untuk keduanya.
     */
    private function extractRejects(string $file, array $wantedSurat = [], bool $withRevisi = false): array
    {
        $reader = IOFactory::createReaderForFile($file);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($file);

        $detail = $spreadsheet->getSheetByName(self::SOURCE_DETAIL_SHEET)
            ?? $this->findSheetWithHeader($spreadsheet);

        if (!$detail) {
            throw new \RuntimeException("Sheet '" . self::SOURCE_DETAIL_SHEET . "' tidak ditemukan");
        }

        $colMap = $this->mapHeaders($detail);
        foreach (['nosin', 'reason'] as $need) {
            if (!isset($colMap[$need])) {
                throw new \RuntimeException("Kolom '{$need}' tidak ditemukan di header sheet detail");
            }
        }

        // Info dari sheet rekap: nama AHASS & No. Surat (fallback bila tidak ada kolom Surat).
        [$ahass, $suratRekap] = $this->readRekapInfo($spreadsheet);
        $suratFile = $this->suratFromFilename($file);

        $highestRow = $detail->getHighestDataRow();
        $rows       = [];
        $total      = 0;
        $revisi     = 0; // baris reject yang Ket-nya memuat kata revisi
        $suratSeen  = [];

        for ($r = 2; $r <= $highestRow; $r++) {
            $nosin = $this->cellString($detail, $colMap['nosin'], $r);
            if ($nosin === '') {
                continue;
            }
            $reason = $this->cellString($detail, $colMap['reason'], $r);

            $surat = isset($colMap['surat']) ? $this->cellString($detail, $colMap['surat'], $r) : '';
            if ($surat === '') {
                // File tanpa kolom Surat: pakai nomor dari sheet rekap, atau dari nama file.
                $surat = $suratRekap ?: ($wantedSurat[0] ?? $suratFile);
            }

            // File yang memuat beberapa SKPB: ambil hanya SKPB yang ada di tahap terpilih.
            if ($wantedSurat && isset($colMap['surat'])
                && !in_array($this->canonicalSurat($surat), $wantedSurat, true)) {
                continue;
            }
            $surat = $this->canonicalSurat($surat) ?: $this->clean($surat);
            $suratSeen[$surat] = true;
            $total++;

            if ($reason === '' || $reason === '-') {
                continue; // tidak direject
            }

            // Ket berisi "revisi" = bukan reject biasa. Dilewati kecuali --tampilkan-revisi.
            if (preg_match('/revisi/i', $reason)) {
                $revisi++;
                if (!$withRevisi) {
                    continue;
                }
            }

            $rows[] = [
                'ahass'      => $ahass,
                'surat'      => $surat,
                'nosin'      => $nosin,
                'frame'      => '',
                'servis_id'  => $this->cellValue($detail, $colMap['servis_id'] ?? null, $r),
                'tgl_beli'   => $this->cellValue($detail, $colMap['tgl_beli'] ?? null, $r),
                'tgl_servis' => $this->cellValue($detail, $colMap['tgl_servis'] ?? null, $r),
                'km'         => $this->cellValue($detail, $colMap['km'] ?? null, $r),
                'reason'     => $reason,
            ];
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return [
            'rows'        => $rows,
            'total'       => $total,
            'revisi'      => $revisi,
            'ahass'       => $ahass,
            'surat_label' => implode(', ', array_keys($suratSeen)) ?: ($suratRekap ?: $suratFile ?: '-'),
        ];
    }

    /** Cari sheet lain yang headernya memuat "No Engine" (jaga-jaga nama sheet beda). */
    private function findSheetWithHeader(Spreadsheet $spreadsheet): ?Worksheet
    {
        foreach ($spreadsheet->getWorksheetIterator() as $ws) {
            $map = $this->mapHeaders($ws);
            if (isset($map['nosin'], $map['reason'])) {
                return $ws;
            }
        }
        return null;
    }

    /** Petakan field => nomor kolom berdasarkan header baris 1 (kolom pertama yang cocok menang). */
    private function mapHeaders(Worksheet $ws): array
    {
        $map        = [];
        $highestCol = Coordinate::columnIndexFromString($ws->getHighestDataColumn(1));

        for ($c = 1; $c <= $highestCol; $c++) {
            $norm = $this->normalize((string) $ws->getCell([$c, 1])->getValue());
            if ($norm === '') {
                continue;
            }
            foreach (self::HEADER_ALIASES as $field => $aliases) {
                if (!isset($map[$field]) && in_array($norm, $aliases, true)) {
                    $map[$field] = $c;
                }
            }
        }
        return $map;
    }

    /** Ambil nama AHASS (A1) dan No. Surat (kolom "Nomor SKPB") dari sheet rekap. */
    private function readRekapInfo(Spreadsheet $spreadsheet): array
    {
        $ws = $spreadsheet->getSheetByName(self::SOURCE_REKAP_SHEET);
        if (!$ws) {
            return ['', ''];
        }

        $ahass = trim((string) $ws->getCell('A1')->getValue());
        $surat = '';
        $high  = $ws->getHighestDataRow();
        for ($r = 1; $r <= $high; $r++) {
            $v = trim((string) $ws->getCell([3, $r])->getValue());
            if (preg_match('/^\d{5}-\d{6}_\d{4}$/', $v)) {
                $surat = $v;
                break;
            }
        }
        return [$ahass, $surat];
    }

    private function suratFromFilename(string $file): string
    {
        return preg_match('/\d{5}-\d{6}_\d{4}/', basename($file), $m) ? $m[0] : '';
    }

    private function cellString(Worksheet $ws, int $col, int $row): string
    {
        return trim((string) $ws->getCell([$col, $row])->getValue());
    }

    /** Angka dikembalikan sebagai angka, sisanya string (tanggal tetap dd/mm/yyyy seperti source). */
    private function cellValue(Worksheet $ws, ?int $col, int $row): int|float|string
    {
        if ($col === null) {
            return '';
        }
        $v = $ws->getCell([$col, $row])->getValue();
        if ($v === null) {
            return '';
        }
        if (is_string($v)) {
            $v = trim($v);
            return is_numeric($v) && !preg_match('/^0\d/', $v) ? $v + 0 : $v;
        }
        return $v;
    }

    private function normalize(string $s): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower($s));
    }

    private function listExcelFiles(string $dir): array
    {
        $files = [];
        foreach (scandir($dir) as $name) {
            if ($name[0] === '.' || str_starts_with($name, '~$')) {
                continue;
            }
            if (preg_match('/\.xlsx?$/i', $name) && is_file($dir . DIRECTORY_SEPARATOR . $name)) {
                $files[] = $dir . DIRECTORY_SEPARATOR . $name;
            }
        }
        sort($files, SORT_NATURAL | SORT_FLAG_CASE);
        return $files;
    }

    // =====================================================================
    //  Menulis output
    // =====================================================================

    /**
     * @param array<string, array> $rowsBySheet  ['md-fisik' => [...], 'md-digital' => [...]]
     * @return array<string,int> judul sheet => jumlah baris yang ditambahkan
     */
    private function writeOutput(string $path, array $rowsBySheet, bool $timpa): array
    {
        // Kalau file output sudah ada, hanya sheet md-fisik/md-digital yang disentuh.
        $spreadsheet = is_file($path) ? IOFactory::load($path) : $this->buildEmptyWorkbook();
        $written     = [];

        foreach ($rowsBySheet as $sheetKey => $rows) {
            if (!$rows) {
                continue;
            }
            $cfg = self::SHEETS[$sheetKey];

            $ws = $spreadsheet->getSheetByName($cfg['title']);
            if (!$ws) {
                $ws = new Worksheet($spreadsheet, $cfg['title']);
                $spreadsheet->addSheet($ws);
                $this->writeHeader($ws, $cfg);
            }

            $fields = array_values($cfg['columns']);
            $idx    = array_flip($fields);

            // Kunci unik baris: surat + nosin + servis id (supaya tidak dobel kalau dijalankan ulang).
            $keyOf = fn (array $r) => implode('|', [
                $this->canonicalSurat((string) ($r['surat'] ?? '')),
                trim((string) ($r['nosin'] ?? '')),
                trim((string) ($r['servis_id'] ?? '')),
            ]);

            if ($timpa && $ws->getHighestRow() >= 2) {
                $ws->removeRow(2, $ws->getHighestRow() - 1);
            }

            $existing = [];
            $highest  = $ws->getHighestRow();
            for ($r = 2; $r <= $highest; $r++) {
                $existing[$keyOf([
                    'surat'     => $ws->getCell([$idx['surat'] + 1, $r])->getValue(),
                    'nosin'     => $ws->getCell([$idx['nosin'] + 1, $r])->getValue(),
                    'servis_id' => $ws->getCell([$idx['servis_id'] + 1, $r])->getValue(),
                ])] = true;
            }

            $rowNum = max(2, $highest + 1);
            $added  = 0;
            foreach ($rows as $row) {
                $k = $keyOf($row);
                if (isset($existing[$k])) {
                    continue;
                }
                $existing[$k] = true;

                foreach ($fields as $i => $field) {
                    $val  = $row[$field] ?? '';
                    $cell = $ws->getCell([$i + 1, $rowNum]);
                    if (is_int($val) || is_float($val)) {
                        $cell->setValueExplicit($val, DataType::TYPE_NUMERIC);
                    } else {
                        $cell->setValueExplicit((string) $val, DataType::TYPE_STRING);
                    }
                }
                $rowNum++;
                $added++;
            }

            for ($c = 1; $c <= count($fields); $c++) {
                $ws->getColumnDimensionByColumn($c)->setAutoSize(true);
            }
            $written[$cfg['title']] = $added;
        }

        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        (new Xlsx($spreadsheet))->save($path);
        $spreadsheet->disconnectWorksheets();

        return $written;
    }

    /** Workbook baru berisi 4 sheet + header, sama seperti template rekap reject. */
    private function buildEmptyWorkbook(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach (self::SHEETS as $cfg) {
            $ws = new Worksheet($spreadsheet, $cfg['title']);
            $spreadsheet->addSheet($ws);
            $this->writeHeader($ws, $cfg);
        }
        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    private function writeHeader(Worksheet $ws, array $cfg): void
    {
        $col = 1;
        foreach (array_keys($cfg['columns']) as $header) {
            $ws->getCell([$col, 1])->setValueExplicit($header, DataType::TYPE_STRING);
            $col++;
        }
        $last = Coordinate::stringFromColumnIndex(count($cfg['columns']));
        $ws->getStyle("A1:{$last}1")->getFont()->setBold(true);
        $ws->freezePane('A2');
    }
}
