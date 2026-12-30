<?php

namespace App\Http\Controllers;

use App\Models\Ahass;
use App\Support\DatabaseFallback;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class AhassController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allAhass = DatabaseFallback::run(
            fn () => Ahass::select('wilayah', 'jenis_dealer')->get(),
            collect()
        );

        $wilayahCounts = $allAhass
            ->filter(fn ($a) => $a->wilayah !== null && trim((string) $a->wilayah) !== '')
            ->groupBy(fn ($a) => trim((string) $a->wilayah))
            ->map(fn ($group) => $group->count())
            ->sortKeys();

        $jenisDealerCounts = $allAhass
            ->filter(fn ($a) => $a->jenis_dealer !== null && trim((string) $a->jenis_dealer) !== '')
            ->groupBy(fn ($a) => trim((string) $a->jenis_dealer))
            ->map(fn ($group) => $group->count())
            ->sortKeys();

        $wilayah = $wilayahCounts->keys()->values();
        $jenis_dealer = $jenisDealerCounts->keys()->values();

        $totalAhass = $allAhass->count();
        $totalDealer = $allAhass->filter(fn ($a) => in_array($a->jenis_dealer, ['H23', 'H123'], true))->count();
        $totalSo = $totalAhass - $totalDealer;

        $stats = [
            'total_ahass' => $totalAhass,
            'total_wilayah' => $wilayah->count(),
            'total_dealer' => $totalDealer,
            'total_so' => $totalSo,
            'total_jenis_dealer' => $jenis_dealer->count(),
        ];

        $data = [
            'wilayah' => $wilayah,
            'jenis_dealer' => $jenis_dealer,
            'wilayah_counts' => $wilayahCounts,
            'jenis_dealer_counts' => $jenisDealerCounts,
            'stats' => $stats,
        ];
        return view('ahass.index', compact('data'));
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

    public function datatable(Request $request)
    {
        $data = Ahass::where(function ($q) use ($request) {
            if ($request->filled('wilayah')) {
                $q->whereIn('wilayah', $request->input('wilayah', []));
            }
            if ($request->filled('jenis_dealer')) {
                $q->whereIn('jenis_dealer', $request->input('jenis_dealer', []));
            }
        });
        $response = DatabaseFallback::run(fn () => DataTables::of($data)->make(true), null);

        return $response ?? DatabaseFallback::emptyDatatable($request);
    }
}
