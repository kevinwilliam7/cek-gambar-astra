<?php

namespace App\Http\Controllers\Motor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Motor\StoreRequest;
use App\Http\Requests\Motor\UpdateRequest;
use App\Models\KpbKriteria;
use App\Models\Motor;
use App\Support\DatabaseFallback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class MotorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allMotors = DatabaseFallback::run(
            fn () => Motor::withCount(['images', 'kpb_kriteria'])->get(),
            collect()
        );
        $motor = $allMotors->unique('type_motor')->sortBy('type_motor')->values();
        $stats = [
            'total_motor' => $allMotors->count(),
            'total_type' => $motor->count(),
            'total_with_photos' => $allMotors->filter(fn ($m) => ($m->images_count ?? 0) > 0)->count(),
            'total_photos' => (int) $allMotors->sum('images_count'),
            'total_with_kpb' => $allMotors->filter(fn ($m) => ($m->kpb_kriteria_count ?? 0) > 0)->count(),
        ];
        $data = [
            'motor' => $motor,
            'stats' => $stats,
        ];
        return view('motor.index', compact('data'));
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
    public function store(StoreRequest $request)
    {
        try {
            DB::beginTransaction();
            $motor = Motor::with(['kpb_kriteria'])->create([
                'kode_nosin' => $request->kode_nosin,
                'type_motor' => $request->type_motor,
                'deskripsi' => $request->description,
            ]);
            for ($i = 0; $i < 4; $i++) {
                if ($request->hari_maksimum[$i] == null && $request->km_maksimum[$i] == null && $request->material[$i] == null && $request->jasa[$i] == null) {
                } else {
                    $kpb_kriteria = KpbKriteria::firstOrCreate(
                        [
                            'kode_nosin' => $request->kode_nosin,
                            'kpb_type' => 'KPB ' . ($i + 1),
                            'hari_maksimum' => $request->hari_maksimum[$i],
                            'km_maksimum' => $request->km_maksimum[$i],
                            'material' => $request->material[$i],
                            'jasa' => $request->jasa[$i],
                        ]
                    );
                }
            }
            DB::commit();
            return response()->json(['status' => true, 'message' => 'Successfully added data']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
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
    public function update(UpdateRequest $request)
    {
        try {
            DB::beginTransaction();
            Motor::with(['kpb_kriteria'])->findOrFail($request->id)->update([
                'kode_nosin' => $request->kode_nosin,
                'type_motor' => $request->type_motor,
                'deskripsi' => $request->description,
            ]);
            for ($i = 0; $i < 4; $i++) {
                if ($request->hari_maksimum[$i] == null && $request->km_maksimum[$i] == null && $request->material[$i] == null && $request->jasa[$i] == null) {
                    $kpb_kriteria = KpbKriteria::where('kode_nosin', $request->kode_nosin)
                        ->where('kpb_type', 'KPB ' . ($i + 1))
                        ->first();
                    $kpb_kriteria !== null ? $kpb_kriteria->delete() : null;
                } else {
                    $kpb_kriteria = KpbKriteria::updateOrCreate(
                        [
                            'kode_nosin' => $request->kode_nosin,
                            'kpb_type' => 'KPB ' . ($i + 1),
                        ],
                        [
                            'hari_maksimum' => $request->hari_maksimum[$i],
                            'km_maksimum' => $request->km_maksimum[$i],
                            'material' => $request->material[$i],
                            'jasa' => $request->jasa[$i],
                        ]
                    );
                }
            }
            // ... setelah update Motor dan KPB kriteria ...

            $motor = Motor::findOrFail($request->id);

            if (isset($request->link_foto) && is_array($request->link_foto)) {

                // Filter hanya yang valid (string & tidak kosong setelah trim)
                $validPhotos = [];
                $validDescriptions = [];

                foreach ($request->link_foto as $index => $filename) {
                    $cleanFilename = is_string($filename) ? trim($filename) : '';
                    if ($cleanFilename !== '') {
                        $validPhotos[] = $cleanFilename;
                        // Ambil deskripsi sesuai index asli (jika ada)
                        $validDescriptions[] = $request->deskripsi_speedometer[$index] ?? null;
                    }
                    // Jika index tidak ada di deskripsi, biarkan null
                }

                if (count($validPhotos) > 0) {
                    // Optional: hapus gambar lama yang tidak ada di list baru
                    $motor->images()
                        ->whereNotIn('filename', $validPhotos)
                        ->delete();

                    // Simpan / update hanya yang valid
                    foreach ($validPhotos as $idx => $filename) {
                        $motor->images()->updateOrCreate(
                            ['filename' => $filename],
                            ['deskripsi' => $validDescriptions[$idx] ?? null]
                        );
                    }
                } else {
                    // Jika setelah filter jadi kosong → hapus semua
                    $motor->images()->delete();
                }
            } else {
                // Tidak ada field link_foto sama sekali → hapus semua
                $motor->images()->delete();
            }
            DB::commit();
            Log::error('MotorController Update SUCCESS');
            return response()->json(['status' => true, 'message' => 'Successfully updated data']);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('MotorController Update ERROR: ' . $e->getMessage());
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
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
        $data = Motor::with(['kpb_kriteria' => function ($q) {
            $q->orderBy('kpb_type', 'asc'); // urut ascending berdasarkan kpb_type
        }, 'images'])->where(function ($q) use ($request) {
            if ($request->filled('type_motor')) {
                $q->whereIn('type_motor', $request->input('type_motor', []));
            }
        });
        $response = DatabaseFallback::run(fn () => DataTables::of($data)->make(true), null);

        return $response ?? DatabaseFallback::emptyDatatable($request);
    }

    // public function datatable(Request $request)
    // {
    //     $result = DatatableService::apply(Motor::with(['kpb_kriteria' => function($q) {
    //         $q->orderBy('kpb_type', 'asc'); // urut ascending berdasarkan kpb_type
    //     }, 'images'])->where(function($q) use ($request){
    //         if ($request->filled('type_motor')) {
    //             $q->whereIn('type_motor', $request->input('type_motor'));
    //         }
    //     }), $request,
    //         ['id', 'kode_nosin','type_motor'],
    //         ['id', 'kode_nosin','type_motor','created_at']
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
}
