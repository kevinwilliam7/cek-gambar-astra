<?php

namespace App\Http\Controllers\RekapKpb;

use App\Http\Controllers\Controller;
use App\Models\Ahass;
use App\Models\FakturPajakKpb;
use App\Models\Motor;
use App\Models\RekapKpb;
use App\Services\DatatableService;
use App\Support\DatabaseFallback;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RekapKpbController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $motor = DatabaseFallback::run(fn () => Motor::get()->unique('type_motor'), collect());
        $status_description = DatabaseFallback::run(
            fn () => RekapKpb::select('status_description')->distinct()->pluck('status_description'),
            collect()
        );
        $service_id = [1, 2, 3, 4];
        $list_tahun = Carbon::now()->year - 5;
        $tahun = [];
        for ($i = Carbon::now()->year; $i >= $list_tahun; $i--) {
            $tahun[] = $i;
        }
        $bulan = [
            ['value' => '01', 'label' => 'Januari'],
            ['value' => '02', 'label' => 'Februari'],
            ['value' => '03', 'label' => 'Maret'],
            ['value' => '04', 'label' => 'April'],
            ['value' => '05', 'label' => 'Mei'],
            ['value' => '06', 'label' => 'Juni'],
            ['value' => '07', 'label' => 'Juli'],
            ['value' => '08', 'label' => 'Agustus'],
            ['value' => '09', 'label' => 'September'],
            ['value' => '10', 'label' => 'Oktober'],
            ['value' => '11', 'label' => 'November'],
            ['value' => '12', 'label' => 'Desember'],
        ];
        $jenis_dealer = DatabaseFallback::run(
            fn () => Ahass::select('jenis_dealer')->distinct()->pluck('jenis_dealer'),
            collect()
        );
        $latestMonth = DatabaseFallback::run(
            fn () => RekapKpb::orderBy('ttpk_date', 'desc')->value('month'),
            null
        );
        $jumlahTtpk = 0;
        $listTtpkDateDealer = collect();
        $listTtpkDateSO = collect();

        if ($latestMonth) {
            $jumlahTtpk = DatabaseFallback::run(
                fn () => RekapKpb::where('month', $latestMonth)->count(),
                0
            );

            $listTtpkDateDealer = DatabaseFallback::run(fn () => RekapKpb::query()
                ->join('ahass', 'rekap_kpbs.ahass_code', '=', 'ahass.kode_ahass')
                ->where('rekap_kpbs.month', $latestMonth)
                ->whereIn('ahass.jenis_dealer', ['H23', 'H123'])
                ->whereNotNull('rekap_kpbs.ttpk_date')
                ->select('rekap_kpbs.ttpk_date')
                ->distinct('rekap_kpbs.ttpk_date')
                ->orderBy('rekap_kpbs.ttpk_date', 'desc')
                ->get(), collect());

            $listTtpkDateSO = DatabaseFallback::run(fn () => RekapKpb::query()
                ->join('ahass', 'rekap_kpbs.ahass_code', '=', 'ahass.kode_ahass')
                ->where('rekap_kpbs.month', $latestMonth)
                ->whereNotIn('ahass.jenis_dealer', ['H23', 'H123'])
                ->whereNotNull('rekap_kpbs.ttpk_date')
                ->select('rekap_kpbs.ttpk_date')
                ->distinct('rekap_kpbs.ttpk_date')
                ->orderBy('rekap_kpbs.ttpk_date', 'desc')
                ->get(), collect());
        }

        $ttpkTerakhirDealer = DatabaseFallback::run(fn () => RekapKpb::query()
            ->join('ahass', 'rekap_kpbs.ahass_code', '=', 'ahass.kode_ahass')
            ->whereIn('ahass.jenis_dealer', ['H23', 'H123'])
            ->whereNotNull('rekap_kpbs.ttpk')
            ->where('rekap_kpbs.ttpk', '!=', '')
            ->orderBy('rekap_kpbs.ttpk_date', 'desc')
            ->select('rekap_kpbs.ttpk', 'rekap_kpbs.ttpk_date')
            ->first(), null);

        $ttpkTerakhirSO = DatabaseFallback::run(fn () => RekapKpb::query()
            ->join('ahass', 'rekap_kpbs.ahass_code', '=', 'ahass.kode_ahass')
            ->whereNotIn('ahass.jenis_dealer', ['H23', 'H123'])
            ->whereNotNull('rekap_kpbs.ttpk')
            ->where('rekap_kpbs.ttpk', '!=', '')
            ->orderBy('rekap_kpbs.ttpk_date', 'desc')
            ->select('rekap_kpbs.ttpk', 'rekap_kpbs.ttpk_date')
            ->first(), null);

        $data = [
            'motor' => $motor,
            'status_description' => $status_description,
            'service_id' => $service_id,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'jenis_dealer' => $jenis_dealer,
            'dashboard' => [
                'latest_month' => $latestMonth,
                'jumlah_ttpk' => $jumlahTtpk,
                'list_ttpk_date_dealer' => $listTtpkDateDealer,
                'list_ttpk_date_so' => $listTtpkDateSO,
                'ttpk_terakhir_dealer' => $ttpkTerakhirDealer ? $ttpkTerakhirDealer->ttpk : '-',
                'ttpk_terakhir_dealer_date' => $ttpkTerakhirDealer ? $ttpkTerakhirDealer->ttpk_date : '-',
                'ttpk_terakhir_so' => $ttpkTerakhirSO ? $ttpkTerakhirSO->ttpk : '-',
                'ttpk_terakhir_so_date' => $ttpkTerakhirSO ? $ttpkTerakhirSO->ttpk_date : '-',
            ]
        ];
        return view('rekap_kpb.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    // public function datatable(Request $request)
    // {
    //     $result = DatatableService::apply(
    //         RekapKpb::where(function($q) use ($request) {
    //             if ($request->filled('status_description')) {
    //                 $q->whereIn('status_description', $request->input('status_description', []));
    //             }
    //             if ($request->filled('type_motor')) {
    //                 $values = $request->input('type_motor', []);
    //                 $motor = Motor::whereIn('type_motor', $values)->pluck('kode_nosin');

    //                 $q->where(function ($query) use ($motor) {
    //                     foreach ($motor as $val) {
    //                         $query->orWhere('engine', 'ILIKE', "%{$val}%");
    //                     }
    //                 });
    //             }
    //             if ($request->filled('service_id')) {
    //                 $q->whereIn('service_id', $request->input('service_id', []));
    //             }
    //             if ($request->filled('tahun')) {
    //                 $values = $request->input('tahun', []);

    //                 $q->where(function ($query) use ($values) {
    //                     foreach ($values as $val) {
    //                         $query->orWhere('month', 'ILIKE', "%_{$val}");
    //                     }
    //                 });
    //             }
    //             if ($request->filled('bulan')) {
    //                 $values = $request->input('bulan', []);

    //                 $q->where(function ($query) use ($values) {
    //                     foreach ($values as $val) {
    //                         $query->orWhere('month', 'ILIKE', "{$val}_%");
    //                     }
    //                 });
    //             }
    //         }),
    //         $request,
    //         ['ahass_name', 'ahass_code', 'service_id', 'frame', 'engine', 'km', 'service_date', 'buy_date', 'status_description'],
    //         ['ahass_name', 'ahass_code', 'service_id', 'frame', 'engine', 'km', 'service_date', 'buy_date', 'status_description']
    //     );

    //     return response()->json([
    //         'data'           => $result['rows'],
    //         'page'           => $result['page'],
    //         'per_page'       => $result['perPage'],
    //         'total'          => $result['total'],
    //         'total_filtered' => $result['filtered'],
    //         'total_pages'    => ceil($result['filtered'] / $result['perPage']),
    //         'sort_by'        => $result['sortBy'],
    //         'sort_dir'       => $result['sortDir'],
    //         'q'              => $result['q'],
    //     ]);
    // }

    public function datatable(Request $request) {
        $data = RekapKpb::query()
            ->select('rekap_kpbs.*')
            ->selectRaw(
                "CASE WHEN rekap_kpbs.engine IS NOT NULL AND rekap_kpbs.service_id IN ('1', '2', '3', '4') AND EXISTS (
                    SELECT 1 FROM faktur_pajak_kpbs fp
                    WHERE fp.no_mesin = rekap_kpbs.engine
                      AND CASE UPPER(RIGHT(TRIM(fp.no_skpb), 1))
                              WHEN 'A' THEN '1'
                              WHEN 'B' THEN '2'
                              WHEN 'C' THEN '3'
                              WHEN 'D' THEN '4'
                          END = rekap_kpbs.service_id
                      AND fp.deleted_at IS NULL
                ) THEN 1 ELSE 0 END as has_faktur_pajak"
            )
            ->where(function($q) use ($request) {
            if ($request->filled('status_description')) {
                $q->whereIn('rekap_kpbs.status_description', $request->input('status_description', []));
            }
            if ($request->filled('type_motor')) {
                $values = $request->input('type_motor', []);
                $motor = Motor::whereIn('type_motor', $values)->pluck('kode_nosin');

                $q->where(function ($query) use ($motor) {
                    foreach ($motor as $val) {
                        $query->orWhere('rekap_kpbs.engine', 'ILIKE', "%{$val}%");
                    }
                });
            }
            if ($request->filled('service_id')) {
                $q->whereIn('rekap_kpbs.service_id', $request->input('service_id', []));
            }
            if ($request->filled('tahun')) {
                $values = $request->input('tahun', []);

                $q->where(function ($query) use ($values) {
                    foreach ($values as $val) {
                        $query->orWhere('rekap_kpbs.month', 'ILIKE', "%_{$val}");
                    }
                });
            }
            if ($request->filled('bulan')) {
                $values = $request->input('bulan', []);

                $q->where(function ($query) use ($values) {
                    foreach ($values as $val) {
                        $query->orWhere('rekap_kpbs.month', 'ILIKE', "{$val}_%");
                    }
                });
            }
            if ($request->filled('jenis_dealer')) {
                $q->whereHas('ahass', function ($query) use ($request) {
                    $query->whereIn('jenis_dealer', $request->input('jenis_dealer', []));
                });
            }
            if ($request->filled('kategori_dealer')) {
                $kategori = array_values(array_filter((array) $request->input('kategori_dealer', []), fn ($v) => in_array($v, ['dealer', 'so'], true)));
                if (count($kategori) === 1) {
                    $q->whereHas('ahass', function ($query) use ($kategori) {
                        if ($kategori[0] === 'dealer') {
                            $query->whereIn('jenis_dealer', ['H23', 'H123']);
                        } else {
                            $query->whereNotIn('jenis_dealer', ['H23', 'H123']);
                        }
                    });
                }
            }
            if ($request->filled('ahass_code')) {
                $q->where('rekap_kpbs.ahass_code', trim((string) $request->input('ahass_code')));
            }
            if ($request->filled('ttpk_year') && is_numeric($request->input('ttpk_year'))) {
                $ttpkYear  = (int) $request->input('ttpk_year');
                $ttpkMonth = $request->input('ttpk_month', 'all');

                if ($ttpkMonth !== 'all' && is_numeric($ttpkMonth) && (int) $ttpkMonth >= 1 && (int) $ttpkMonth <= 12) {
                    $startCarbon = Carbon::createFromDate($ttpkYear, (int) $ttpkMonth, 1)->startOfDay();
                    $startDate   = $startCarbon->format('Y-m-d');
                    $endDate     = $startCarbon->copy()->addMonth()->format('Y-m-d');
                } else {
                    $startDate = sprintf('%04d-01-01', $ttpkYear);
                    $endDate   = sprintf('%04d-01-01', $ttpkYear + 1);
                }

                $q->whereNotNull('rekap_kpbs.ttpk_date')
                    ->where('rekap_kpbs.ttpk_date', '>=', $startDate)
                    ->where('rekap_kpbs.ttpk_date', '<', $endDate);
            }
            if ($request->filled('ttpk_date')) {
                $exactDate = trim((string) $request->input('ttpk_date'));
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $exactDate)) {
                    $q->whereNotNull('rekap_kpbs.ttpk_date')
                        ->where('rekap_kpbs.ttpk_date', '=', $exactDate);
                }
            }
            if ($request->filled('ttpk_date_from')) {
                $fromDate = trim((string) $request->input('ttpk_date_from'));
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate)) {
                    $q->whereNotNull('rekap_kpbs.ttpk_date')
                        ->where('rekap_kpbs.ttpk_date', '>=', $fromDate);
                }
            }
            if ($request->filled('ttpk_date_to')) {
                $toDate = trim((string) $request->input('ttpk_date_to'));
                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
                    $q->whereNotNull('rekap_kpbs.ttpk_date')
                        ->where('rekap_kpbs.ttpk_date', '<=', $toDate);
                }
            }
            if ($request->filled('jenis_kpb')) {
                $jk = strtolower(trim((string) $request->input('jenis_kpb')));
                if ($jk === 'fisik') {
                    $q->whereRaw("LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'fisik'");
                } elseif ($jk === 'digital') {
                    $q->whereRaw("LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'digital'");
                } elseif ($jk === 'tanpa_jenis') {
                    $q->whereRaw("LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) NOT IN ('fisik', 'digital')");
                }
            }
        });
        $response = DatabaseFallback::run(fn () => DataTables::of($data)->make(true), null);

        return $response ?? DatabaseFallback::emptyDatatable($request);
    }

    public function getFakturPajak(Request $request)
    {
        $suffixMap = [
            '1' => 'A',
            '2' => 'B',
            '3' => 'C',
            '4' => 'D',
        ];

        $engine    = trim((string) $request->input('engine', ''));
        $serviceId = trim((string) $request->input('service_id', ''));
        $suffix    = $suffixMap[$serviceId] ?? null;

        if ($engine === '' || $suffix === null) {
            return response()->json([]);
        }

        $rows = DatabaseFallback::run(fn () => FakturPajakKpb::query()
            ->where('no_mesin', $engine)
            ->whereRaw('UPPER(RIGHT(TRIM(no_skpb), 1)) = ?', [$suffix])
            ->orderBy('billing_doc')
            ->get([
                'id',
                'dealer',
                'kode_ahass',
                'no_mesin',
                'billing_doc',
                'tgl_billing',
                'billing_document',
                'assignment',
                'reference',
                'dpp',
                'ppn',
                'no_skpb',
                'tgl_skpb',
                'no_ttpk',
                'tgl_ttpk',
                'clearing_ar',
                'sales_document',
                'tgl_faktur',
                'no_faktur_djp',
                'no_faktur_sap',
                'harga_material',
                'harga_jasa',
                'harga_pokok',
                'ppn_pokok',
                'harga_pokok_ppn',
                'pph',
                'total_yang_akan_dibayar',
                'status_kpb',
            ]), collect());

        return response()->json($rows);
    }

    public function dashboard()
    {
        $rekapYears = DatabaseFallback::run(fn () => RekapKpb::query()
            ->whereNotNull('ttpk_date')
            ->selectRaw('DISTINCT EXTRACT(YEAR FROM ttpk_date)::int AS year')
            ->pluck('year'), collect());

        $fakturYears = DatabaseFallback::run(fn () => FakturPajakKpb::query()
            ->whereNotNull('tgl_ttpk')
            ->selectRaw('DISTINCT EXTRACT(YEAR FROM tgl_ttpk)::int AS year')
            ->pluck('year'), collect());

        $years = $rekapYears->merge($fakturYears)
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        if ($years->isEmpty()) {
            $years = collect([Carbon::now()->year]);
        }

        $defaultYear = $years->first();
        $motors = DatabaseFallback::run(
            fn () => Motor::select('type_motor')->whereNotNull('type_motor')->distinct()->orderBy('type_motor')->pluck('type_motor'),
            collect()
        );
        $jenisDealers = DatabaseFallback::run(
            fn () => Ahass::select('jenis_dealer')->whereNotNull('jenis_dealer')->distinct()->orderBy('jenis_dealer')->pluck('jenis_dealer'),
            collect()
        );
        $serviceIds = [1, 2, 3, 4];

        return view('rekap_kpb.dashboard', compact('years', 'defaultYear', 'motors', 'jenisDealers', 'serviceIds'));
    }

    public function dashboardData(Request $request)
    {
        $year = (int) $request->input('year', Carbon::now()->year);

        $startDate = sprintf('%04d-01-01', $year);
        $endDate   = sprintf('%04d-01-01', $year + 1);

        $monthlyRaw = DatabaseFallback::run(function () use ($request, $startDate, $endDate) {
            $query = RekapKpb::query()
                ->whereNotNull('rekap_kpbs.ttpk_date')
                ->where('rekap_kpbs.ttpk_date', '>=', $startDate)
                ->where('rekap_kpbs.ttpk_date', '<', $endDate);

            $this->applyDashboardFilters($query, $request, false);

            return $query
                ->selectRaw('EXTRACT(MONTH FROM rekap_kpbs.ttpk_date)::int AS month_num')
                ->selectRaw("COUNT(*) FILTER (WHERE LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'fisik' AND rekap_kpbs.status_description = 'Dibayar AHM') AS fisik_diterima")
                ->selectRaw("COUNT(*) FILTER (WHERE LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'fisik' AND rekap_kpbs.status_description = 'Tidak Dibayar') AS fisik_ditolak")
                ->selectRaw("COUNT(*) FILTER (WHERE LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'digital' AND rekap_kpbs.status_description = 'Dibayar AHM') AS digital_diterima")
                ->selectRaw("COUNT(*) FILTER (WHERE LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'digital' AND rekap_kpbs.status_description = 'Tidak Dibayar') AS digital_ditolak")
                ->selectRaw("COUNT(*) FILTER (WHERE LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) NOT IN ('fisik', 'digital') AND rekap_kpbs.status_description = 'Dibayar AHM') AS tanpa_jenis_diterima")
                ->selectRaw("COUNT(*) FILTER (WHERE LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) NOT IN ('fisik', 'digital') AND rekap_kpbs.status_description = 'Tidak Dibayar') AS tanpa_jenis_ditolak")
                ->groupByRaw('EXTRACT(MONTH FROM rekap_kpbs.ttpk_date)::int')
                ->orderByRaw('month_num ASC')
                ->get()
                ->keyBy('month_num');
        }, collect());

        $monthNames = [
            1  => ['short' => 'Jan', 'full' => 'Januari'],
            2  => ['short' => 'Feb', 'full' => 'Februari'],
            3  => ['short' => 'Mar', 'full' => 'Maret'],
            4  => ['short' => 'Apr', 'full' => 'April'],
            5  => ['short' => 'Mei', 'full' => 'Mei'],
            6  => ['short' => 'Jun', 'full' => 'Juni'],
            7  => ['short' => 'Jul', 'full' => 'Juli'],
            8  => ['short' => 'Agu', 'full' => 'Agustus'],
            9  => ['short' => 'Sep', 'full' => 'September'],
            10 => ['short' => 'Okt', 'full' => 'Oktober'],
            11 => ['short' => 'Nov', 'full' => 'November'],
            12 => ['short' => 'Des', 'full' => 'Desember'],
        ];

        $labels = [];
        $series = [
            'fisik_diterima'       => [],
            'fisik_ditolak'        => [],
            'digital_diterima'     => [],
            'digital_ditolak'      => [],
            'tanpa_jenis_diterima' => [],
            'tanpa_jenis_ditolak'  => [],
        ];
        $rows = [];

        $summary = [
            'fisik_diterima'       => 0,
            'fisik_ditolak'        => 0,
            'digital_diterima'     => 0,
            'digital_ditolak'      => 0,
            'tanpa_jenis_diterima' => 0,
            'tanpa_jenis_ditolak'  => 0,
            'total_diterima'       => 0,
            'total_ditolak'        => 0,
            'grand_total'          => 0,
        ];

        for ($m = 1; $m <= 12; $m++) {
            $item = $monthlyRaw->get($m);

            $fd  = (int) ($item->fisik_diterima ?? 0);
            $fr  = (int) ($item->fisik_ditolak ?? 0);
            $dd  = (int) ($item->digital_diterima ?? 0);
            $dr  = (int) ($item->digital_ditolak ?? 0);
            $tjd = (int) ($item->tanpa_jenis_diterima ?? 0);
            $tjr = (int) ($item->tanpa_jenis_ditolak ?? 0);

            $totDiterima = $fd + $dd + $tjd;
            $totDitolak  = $fr + $dr + $tjr;
            $totBulan    = $totDiterima + $totDitolak;

            $labels[] = $monthNames[$m]['short'];
            $series['fisik_diterima'][]       = $fd;
            $series['fisik_ditolak'][]        = $fr;
            $series['digital_diterima'][]     = $dd;
            $series['digital_ditolak'][]      = $dr;
            $series['tanpa_jenis_diterima'][] = $tjd;
            $series['tanpa_jenis_ditolak'][]  = $tjr;

            $rows[] = [
                'month_num'            => $m,
                'month_name'           => $monthNames[$m]['full'],
                'fisik_diterima'       => $fd,
                'fisik_ditolak'        => $fr,
                'digital_diterima'     => $dd,
                'digital_ditolak'      => $dr,
                'tanpa_jenis_diterima' => $tjd,
                'tanpa_jenis_ditolak'  => $tjr,
                'total_diterima'       => $totDiterima,
                'total_ditolak'        => $totDitolak,
                'total'                => $totBulan,
            ];

            $summary['fisik_diterima']       += $fd;
            $summary['fisik_ditolak']        += $fr;
            $summary['digital_diterima']     += $dd;
            $summary['digital_ditolak']      += $dr;
            $summary['tanpa_jenis_diterima'] += $tjd;
            $summary['tanpa_jenis_ditolak']  += $tjr;
            $summary['total_diterima']       += $totDiterima;
            $summary['total_ditolak']        += $totDitolak;
            $summary['grand_total']          += $totBulan;
        }

        return response()->json([
            'year'       => $year,
            'labels'     => $labels,
            'series'     => $series,
            'summary'    => $summary,
            'rows'       => $rows,
            'db_offline' => DatabaseFallback::isOffline(),
        ]);
    }

    public function dashboardAhassDetail(Request $request)
    {
        $year       = (int) $request->input('year', Carbon::now()->year);
        $monthInput = $request->input('month', 'all');
        $status     = $request->input('status', 'all');
        $jenisKpb   = $request->input('jenis_kpb', 'all');

        if ($monthInput !== 'all' && is_numeric($monthInput) && (int) $monthInput >= 1 && (int) $monthInput <= 12) {
            $month = (int) $monthInput;
            $startCarbon = Carbon::createFromDate($year, $month, 1)->startOfDay();
            $startDate   = $startCarbon->format('Y-m-d');
            $endDate     = $startCarbon->copy()->addMonth()->format('Y-m-d');
        } else {
            $startDate = sprintf('%04d-01-01', $year);
            $endDate   = sprintf('%04d-01-01', $year + 1);
        }

        $rows = DatabaseFallback::run(function () use ($request, $startDate, $endDate, $status, $jenisKpb) {
            $query = RekapKpb::query()
                ->leftJoin('ahass', function ($join) {
                    $join->on('rekap_kpbs.ahass_code', '=', 'ahass.kode_ahass')
                        ->whereNull('ahass.deleted_at');
                })
                ->whereNotNull('rekap_kpbs.ttpk_date')
                ->where('rekap_kpbs.ttpk_date', '>=', $startDate)
                ->where('rekap_kpbs.ttpk_date', '<', $endDate);

            if ($status === 'diterima') {
                $query->where('rekap_kpbs.status_description', 'Dibayar AHM');
            } elseif ($status === 'ditolak') {
                $query->where('rekap_kpbs.status_description', 'Tidak Dibayar');
            }

            if ($jenisKpb === 'fisik') {
                $query->whereRaw("LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'fisik'");
            } elseif ($jenisKpb === 'digital') {
                $query->whereRaw("LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) = 'digital'");
            } elseif ($jenisKpb === 'tanpa_jenis') {
                $query->whereRaw("LOWER(TRIM(COALESCE(rekap_kpbs.jenis_kpb, ''))) NOT IN ('fisik', 'digital')");
            }

            $this->applyDashboardFilters($query, $request, true);

            return $query
                ->select('rekap_kpbs.ahass_code', 'ahass.wilayah', 'ahass.jenis_dealer')
                ->selectRaw('COALESCE(ahass.nama_ahass_ttpk, ahass.nama_ahass, MAX(rekap_kpbs.ahass_name), rekap_kpbs.ahass_code) AS ahass_name')
                ->selectRaw('COUNT(*)::int AS total')
                ->groupBy('rekap_kpbs.ahass_code', 'ahass.nama_ahass_ttpk', 'ahass.nama_ahass', 'ahass.wilayah', 'ahass.jenis_dealer')
                ->orderByDesc('total')
                ->get()
                ->map(function ($item) {
                    $item->ahass_name = preg_replace('/\s+/', ' ', trim((string) $item->ahass_name));
                    $item->total = (int) $item->total;
                    return $item;
                })
                ->values();
        }, collect());

        return response()->json([
            'grand_total' => $rows->sum('total'),
            'total_ahass' => $rows->count(),
            'rows'        => $rows,
            'db_offline'  => DatabaseFallback::isOffline(),
        ]);
    }

    private function applyDashboardFilters($query, Request $request, bool $ahassAlreadyJoined): void
    {
        $kategoriDealer = $request->input('kategori_dealer', []);
        if (!is_array($kategoriDealer)) {
            $kategoriDealer = ($kategoriDealer !== '' && $kategoriDealer !== 'all') ? [$kategoriDealer] : [];
        }
        $kategoriDealer = array_values(array_filter($kategoriDealer, fn ($v) => in_array($v, ['dealer', 'so'], true)));

        $jenisDealer = $request->input('jenis_dealer', []);
        if (!is_array($jenisDealer)) {
            $jenisDealer = $jenisDealer !== '' ? [$jenisDealer] : [];
        }
        $jenisDealer = array_values(array_filter($jenisDealer));

        $needsAhassJoin = !$ahassAlreadyJoined && (!empty($jenisDealer) || count($kategoriDealer) === 1);
        if ($needsAhassJoin) {
            $query->leftJoin('ahass', function ($join) {
                $join->on('rekap_kpbs.ahass_code', '=', 'ahass.kode_ahass')
                    ->whereNull('ahass.deleted_at');
            });
        }

        if (count($kategoriDealer) === 1) {
            if ($kategoriDealer[0] === 'dealer') {
                $query->whereIn('ahass.jenis_dealer', ['H23', 'H123']);
            } elseif ($kategoriDealer[0] === 'so') {
                $query->whereNotIn('ahass.jenis_dealer', ['H23', 'H123']);
            }
        }

        if (!empty($jenisDealer)) {
            $query->whereIn('ahass.jenis_dealer', $jenisDealer);
        }

        $serviceIds = $request->input('service_id', []);
        if (!is_array($serviceIds)) {
            $serviceIds = ($serviceIds !== '' && $serviceIds !== 'all') ? [$serviceIds] : [];
        }
        $serviceIds = array_values(array_intersect(array_map('strval', $serviceIds), ['1', '2', '3', '4']));
        if (!empty($serviceIds)) {
            $query->whereIn('rekap_kpbs.service_id', $serviceIds);
        }

        $typeMotors = $request->input('type_motor', []);
        if (!is_array($typeMotors)) {
            $typeMotors = $typeMotors !== '' ? [$typeMotors] : [];
        }
        $typeMotors = array_values(array_filter($typeMotors));
        if (!empty($typeMotors)) {
            $motorCodes = Motor::whereIn('type_motor', $typeMotors)->pluck('kode_nosin')->filter()->unique()->values();
            if ($motorCodes->isNotEmpty()) {
                $query->where(function ($q) use ($motorCodes) {
                    foreach ($motorCodes as $code) {
                        $q->orWhere('rekap_kpbs.engine', 'ILIKE', "{$code}%");
                    }
                });
            }
        }
    }

    public function dashboardComparisonData(Request $request)
    {
        $year = (int) $request->input('year', Carbon::now()->year);
        $startDate = sprintf('%04d-01-01', $year);
        $endDate   = sprintf('%04d-01-01', $year + 1);

        $claimKey = "UPPER(TRIM(COALESCE(faktur_pajak_kpbs.no_mesin, ''))) || '|' || UPPER(RIGHT(TRIM(COALESCE(faktur_pajak_kpbs.no_skpb, '')), 1))";
        $statusNorm = "LOWER(TRIM(COALESCE(faktur_pajak_kpbs.status_kpb, '')))";

        // Query 1: Rekap KPB monthly aggregates
        $rekapRaw = DatabaseFallback::run(function () use ($request, $startDate, $endDate) {
            $query = RekapKpb::query()
                ->whereNotNull('rekap_kpbs.ttpk_date')
                ->where('rekap_kpbs.ttpk_date', '>=', $startDate)
                ->where('rekap_kpbs.ttpk_date', '<', $endDate);

            $this->applyDashboardFilters($query, $request, false);

            return $query
                ->selectRaw('EXTRACT(MONTH FROM rekap_kpbs.ttpk_date)::int AS month_num')
                ->selectRaw("COUNT(*) FILTER (WHERE rekap_kpbs.status_description = 'Dibayar AHM') AS rekap_dibayar")
                ->selectRaw("COUNT(*) FILTER (WHERE rekap_kpbs.status_description = 'Tidak Dibayar') AS rekap_ditolak")
                ->groupByRaw('EXTRACT(MONTH FROM rekap_kpbs.ttpk_date)::int')
                ->orderByRaw('month_num ASC')
                ->get()
                ->keyBy('month_num');
        }, collect());

        // Query 2: Faktur Pajak KPB monthly aggregates (both Unique Claims & Total Rows)
        $fakturRaw = DatabaseFallback::run(function () use ($request, $startDate, $endDate, $claimKey, $statusNorm) {
            $query = FakturPajakKpb::query()
                ->whereNotNull('faktur_pajak_kpbs.tgl_ttpk')
                ->where('faktur_pajak_kpbs.tgl_ttpk', '>=', $startDate)
                ->where('faktur_pajak_kpbs.tgl_ttpk', '<', $endDate);

            $this->applyFakturPajakDashboardFilters($query, $request);

            return $query
                ->selectRaw('EXTRACT(MONTH FROM faktur_pajak_kpbs.tgl_ttpk)::int AS month_num')
                ->selectRaw("COUNT(*) FILTER (WHERE {$statusNorm} = 'complete') AS fp_rows_dibayar")
                ->selectRaw("COUNT(*) FILTER (WHERE {$statusNorm} = 'ditolak ahm') AS fp_rows_ditolak_ahm")
                ->selectRaw("COUNT(*) FILTER (WHERE {$statusNorm} = 'ditolak md') AS fp_rows_ditolak_md")
                ->selectRaw("COUNT(*) FILTER (WHERE {$statusNorm} = 'diproses md') AS fp_rows_diproses_md")
                ->selectRaw("COUNT(*) FILTER (WHERE {$statusNorm} = 'download sap') AS fp_rows_download_sap")
                ->selectRaw("COUNT(*) FILTER (WHERE {$statusNorm} = 'download skpb') AS fp_rows_download_skpb")
                ->selectRaw("COUNT(*) FILTER (WHERE {$statusNorm} NOT IN ('complete', 'ditolak ahm', 'ditolak md', 'diproses md', 'download sap', 'download skpb')) AS fp_rows_lainnya")
                ->selectRaw("COUNT(DISTINCT ({$claimKey})) FILTER (WHERE {$statusNorm} = 'complete') AS fp_unique_dibayar")
                ->selectRaw("COUNT(DISTINCT ({$claimKey})) FILTER (WHERE {$statusNorm} = 'ditolak ahm') AS fp_unique_ditolak_ahm")
                ->selectRaw("COUNT(DISTINCT ({$claimKey})) FILTER (WHERE {$statusNorm} = 'ditolak md') AS fp_unique_ditolak_md")
                ->selectRaw("COUNT(DISTINCT ({$claimKey})) FILTER (WHERE {$statusNorm} = 'diproses md') AS fp_unique_diproses_md")
                ->selectRaw("COUNT(DISTINCT ({$claimKey})) FILTER (WHERE {$statusNorm} = 'download sap') AS fp_unique_download_sap")
                ->selectRaw("COUNT(DISTINCT ({$claimKey})) FILTER (WHERE {$statusNorm} = 'download skpb') AS fp_unique_download_skpb")
                ->selectRaw("COUNT(DISTINCT ({$claimKey})) FILTER (WHERE {$statusNorm} NOT IN ('complete', 'ditolak ahm', 'ditolak md', 'diproses md', 'download sap', 'download skpb')) AS fp_unique_lainnya")
                ->groupByRaw('EXTRACT(MONTH FROM faktur_pajak_kpbs.tgl_ttpk)::int')
                ->orderByRaw('month_num ASC')
                ->get()
                ->keyBy('month_num');
        }, collect());

        // Query 3: Full status_kpb breakdown (rows & unique) for Donut chart
        $statusBreakdown = DatabaseFallback::run(function () use ($request, $startDate, $endDate, $claimKey) {
            $query = FakturPajakKpb::query()
                ->whereNotNull('faktur_pajak_kpbs.tgl_ttpk')
                ->where('faktur_pajak_kpbs.tgl_ttpk', '>=', $startDate)
                ->where('faktur_pajak_kpbs.tgl_ttpk', '<', $endDate);

            $this->applyFakturPajakDashboardFilters($query, $request);

            $labelExpr = "COALESCE(NULLIF(TRIM(faktur_pajak_kpbs.status_kpb), ''), 'Tanpa Status (NULL)')";

            return $query
                ->selectRaw("{$labelExpr} AS status_label")
                ->selectRaw('COUNT(*)::int AS row_count')
                ->selectRaw("COUNT(DISTINCT ({$claimKey}))::int AS unique_count")
                ->groupByRaw($labelExpr)
                ->orderByDesc('row_count')
                ->get()
                ->map(fn ($item) => [
                    'status' => $item->status_label,
                    'rows'   => (int) $item->row_count,
                    'unique' => (int) $item->unique_count,
                ])
                ->values();
        }, collect());

        // Query 4: Detect claims whose Jasa & Material rows have conflicting status_kpb
        $conflictClaimsCount = DatabaseFallback::run(function () use ($request, $startDate, $endDate, $claimKey, $statusNorm) {
            $sub = FakturPajakKpb::query()
                ->whereNotNull('faktur_pajak_kpbs.tgl_ttpk')
                ->where('faktur_pajak_kpbs.tgl_ttpk', '>=', $startDate)
                ->where('faktur_pajak_kpbs.tgl_ttpk', '<', $endDate);

            $this->applyFakturPajakDashboardFilters($sub, $request);

            $sub->selectRaw("({$claimKey}) AS claim_key")
                ->groupByRaw("({$claimKey})")
                ->havingRaw("COUNT(DISTINCT ({$statusNorm})) > 1");

            return (int) \Illuminate\Support\Facades\DB::query()
                ->fromSub($sub, 'conflicts')
                ->count();
        }, 0);

        $monthNames = [
            1  => ['short' => 'Jan', 'full' => 'Januari'],
            2  => ['short' => 'Feb', 'full' => 'Februari'],
            3  => ['short' => 'Mar', 'full' => 'Maret'],
            4  => ['short' => 'Apr', 'full' => 'April'],
            5  => ['short' => 'Mei', 'full' => 'Mei'],
            6  => ['short' => 'Jun', 'full' => 'Juni'],
            7  => ['short' => 'Jul', 'full' => 'Juli'],
            8  => ['short' => 'Agu', 'full' => 'Agustus'],
            9  => ['short' => 'Sep', 'full' => 'September'],
            10 => ['short' => 'Okt', 'full' => 'Oktober'],
            11 => ['short' => 'Nov', 'full' => 'November'],
            12 => ['short' => 'Des', 'full' => 'Desember'],
        ];

        $labels = [];
        $fullMonthNames = [];
        $rekap = ['dibayar' => [], 'ditolak' => [], 'total_dibayar' => 0, 'total_ditolak' => 0];
        $emptyFp = [
            'dibayar' => [], 'ditolak_ahm' => [], 'ditolak_md' => [],
            'diproses_md' => [], 'download_sap' => [], 'download_skpb' => [], 'lainnya' => [],
            'total_dibayar' => 0, 'total_ditolak_ahm' => 0, 'total_ditolak_md' => 0,
            'total_diproses_md' => 0, 'total_download_sap' => 0, 'total_download_skpb' => 0,
            'total_lainnya' => 0, 'total_proses' => 0, 'total_all' => 0,
        ];
        $fakturUnique = $emptyFp;
        $fakturRows = $emptyFp;

        for ($m = 1; $m <= 12; $m++) {
            $rItem = $rekapRaw->get($m);
            $fItem = $fakturRaw->get($m);

            $rd = (int) ($rItem->rekap_dibayar ?? 0);
            $rr = (int) ($rItem->rekap_ditolak ?? 0);

            $fuDibayar       = (int) ($fItem->fp_unique_dibayar ?? 0);
            $fuDitolakAhm    = (int) ($fItem->fp_unique_ditolak_ahm ?? 0);
            $fuDitolakMd     = (int) ($fItem->fp_unique_ditolak_md ?? 0);
            $fuDiprosesMd    = (int) ($fItem->fp_unique_diproses_md ?? 0);
            $fuDownloadSap   = (int) ($fItem->fp_unique_download_sap ?? 0);
            $fuDownloadSkpb  = (int) ($fItem->fp_unique_download_skpb ?? 0);
            $fuLainnya       = (int) ($fItem->fp_unique_lainnya ?? 0);
            $fuProsesSum     = $fuDiprosesMd + $fuDownloadSap + $fuDownloadSkpb + $fuLainnya;

            $frDibayar       = (int) ($fItem->fp_rows_dibayar ?? 0);
            $frDitolakAhm    = (int) ($fItem->fp_rows_ditolak_ahm ?? 0);
            $frDitolakMd     = (int) ($fItem->fp_rows_ditolak_md ?? 0);
            $frDiprosesMd    = (int) ($fItem->fp_rows_diproses_md ?? 0);
            $frDownloadSap   = (int) ($fItem->fp_rows_download_sap ?? 0);
            $frDownloadSkpb  = (int) ($fItem->fp_rows_download_skpb ?? 0);
            $frLainnya       = (int) ($fItem->fp_rows_lainnya ?? 0);
            $frProsesSum     = $frDiprosesMd + $frDownloadSap + $frDownloadSkpb + $frLainnya;

            $labels[] = $monthNames[$m]['short'];
            $fullMonthNames[] = $monthNames[$m]['full'];

            $rekap['dibayar'][] = $rd;
            $rekap['ditolak'][] = $rr;
            $rekap['total_dibayar'] += $rd;
            $rekap['total_ditolak'] += $rr;

            $fakturUnique['dibayar'][]       = $fuDibayar;
            $fakturUnique['ditolak_ahm'][]   = $fuDitolakAhm;
            $fakturUnique['ditolak_md'][]    = $fuDitolakMd;
            $fakturUnique['diproses_md'][]   = $fuDiprosesMd;
            $fakturUnique['download_sap'][]  = $fuDownloadSap;
            $fakturUnique['download_skpb'][] = $fuDownloadSkpb;
            $fakturUnique['lainnya'][]       = $fuLainnya;
            $fakturUnique['total_dibayar']       += $fuDibayar;
            $fakturUnique['total_ditolak_ahm']   += $fuDitolakAhm;
            $fakturUnique['total_ditolak_md']    += $fuDitolakMd;
            $fakturUnique['total_diproses_md']   += $fuDiprosesMd;
            $fakturUnique['total_download_sap']  += $fuDownloadSap;
            $fakturUnique['total_download_skpb'] += $fuDownloadSkpb;
            $fakturUnique['total_lainnya']       += $fuLainnya;
            $fakturUnique['total_proses']        += $fuProsesSum;
            $fakturUnique['total_all']           += ($fuDibayar + $fuDitolakAhm + $fuDitolakMd + $fuProsesSum);

            $fakturRows['dibayar'][]       = $frDibayar;
            $fakturRows['ditolak_ahm'][]   = $frDitolakAhm;
            $fakturRows['ditolak_md'][]    = $frDitolakMd;
            $fakturRows['diproses_md'][]   = $frDiprosesMd;
            $fakturRows['download_sap'][]  = $frDownloadSap;
            $fakturRows['download_skpb'][] = $frDownloadSkpb;
            $fakturRows['lainnya'][]       = $frLainnya;
            $fakturRows['total_dibayar']       += $frDibayar;
            $fakturRows['total_ditolak_ahm']   += $frDitolakAhm;
            $fakturRows['total_ditolak_md']    += $frDitolakMd;
            $fakturRows['total_diproses_md']   += $frDiprosesMd;
            $fakturRows['total_download_sap']  += $frDownloadSap;
            $fakturRows['total_download_skpb'] += $frDownloadSkpb;
            $fakturRows['total_lainnya']       += $frLainnya;
            $fakturRows['total_proses']        += $frProsesSum;
            $fakturRows['total_all']           += ($frDibayar + $frDitolakAhm + $frDitolakMd + $frProsesSum);
        }

        return response()->json([
            'year'                  => $year,
            'labels'                => $labels,
            'month_names'           => $fullMonthNames,
            'rekap'                 => $rekap,
            'faktur'                => [
                'unique' => $fakturUnique,
                'rows'   => $fakturRows,
            ],
            'status_breakdown'      => $statusBreakdown,
            'conflict_claims_count' => $conflictClaimsCount,
            'db_offline'            => DatabaseFallback::isOffline(),
        ]);
    }

    private function applyFakturPajakDashboardFilters($query, Request $request): void
    {
        $kategoriDealer = $request->input('kategori_dealer', []);
        if (!is_array($kategoriDealer)) {
            $kategoriDealer = ($kategoriDealer !== '' && $kategoriDealer !== 'all') ? [$kategoriDealer] : [];
        }
        $kategoriDealer = array_values(array_filter($kategoriDealer, fn ($v) => in_array($v, ['dealer', 'so'], true)));

        $jenisDealer = $request->input('jenis_dealer', []);
        if (!is_array($jenisDealer)) {
            $jenisDealer = $jenisDealer !== '' ? [$jenisDealer] : [];
        }
        $jenisDealer = array_values(array_filter($jenisDealer));

        if (!empty($jenisDealer) || count($kategoriDealer) === 1) {
            $query->leftJoin('ahass', function ($join) {
                $join->on('faktur_pajak_kpbs.kode_ahass', '=', 'ahass.kode_ahass')
                    ->whereNull('ahass.deleted_at');
            });
        }

        if (count($kategoriDealer) === 1) {
            if ($kategoriDealer[0] === 'dealer') {
                $query->whereIn('ahass.jenis_dealer', ['H23', 'H123']);
            } elseif ($kategoriDealer[0] === 'so') {
                $query->whereNotIn('ahass.jenis_dealer', ['H23', 'H123']);
            }
        }

        if (!empty($jenisDealer)) {
            $query->whereIn('ahass.jenis_dealer', $jenisDealer);
        }

        $serviceIds = $request->input('service_id', []);
        if (!is_array($serviceIds)) {
            $serviceIds = ($serviceIds !== '' && $serviceIds !== 'all') ? [$serviceIds] : [];
        }
        $suffixMap = ['1' => 'A', '2' => 'B', '3' => 'C', '4' => 'D'];
        $suffixes = [];
        foreach ($serviceIds as $sid) {
            $sidKey = (string) $sid;
            if (isset($suffixMap[$sidKey])) {
                $suffixes[] = $suffixMap[$sidKey];
            }
        }
        if (!empty($suffixes)) {
            $query->whereIn(\Illuminate\Support\Facades\DB::raw("UPPER(RIGHT(TRIM(COALESCE(faktur_pajak_kpbs.no_skpb, '')), 1))"), $suffixes);
        }

        $typeMotors = $request->input('type_motor', []);
        if (!is_array($typeMotors)) {
            $typeMotors = $typeMotors !== '' ? [$typeMotors] : [];
        }
        $typeMotors = array_values(array_filter($typeMotors));
        if (!empty($typeMotors)) {
            $motorCodes = Motor::whereIn('type_motor', $typeMotors)->pluck('kode_nosin')->filter()->unique()->values();
            if ($motorCodes->isNotEmpty()) {
                $query->where(function ($q) use ($motorCodes) {
                    foreach ($motorCodes as $code) {
                        $q->orWhere('faktur_pajak_kpbs.no_mesin', 'ILIKE', "{$code}%");
                    }
                });
            }
        }
    }
}
