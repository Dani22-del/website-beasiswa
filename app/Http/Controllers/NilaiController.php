<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\Nilai;
use Validator, DB, Hash, Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
      public function index(Kriteria $kriteria, Request $request)
    {
    //   return  $data = $kriteria->nilais()->orderBy('id','desc')->get();
        // $user = Auth::user();
        // return Petani::where('user_id', $user->id)->first();
        if ($request->ajax()) {
        //     $data = Nilai::orderBy('id', 'ASC')
        //    ->get();
           $data = $kriteria->nilais()->orderBy('jumlah_nilai','desc')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                        $btn = '
                            <button type="button" class="btn btn-sm btn-warning me-1" onclick="editForm(' . $row->id . ')">
                                <i class="ri-pencil-line me-1"></i> 
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteForm(' . $row->id . ')">
                                <i class="ri-delete-bin-7-line me-1"></i>
                            </button>
                        ';
                        return $btn;
                    })
                ->rawColumns(['action'])
                ->make(true);
        }
        $data = []; 
        return view('nilai.main')
        ->with('kriteria', $kriteria)
        ->with('data',      $data);
    }

    public function addNilai(Request $request, Kriteria $kriteria)
    {
        try {
            // $data['gudang'] = MasterGudang::where('perusahaan_id', 1)->get();
           $nilai = $request->id
                ? $kriteria->nilais()->findOrFail($request->id)
                : new Nilai();
            $content = view('nilai.form', [
                'kriteria' => $kriteria,
                'nilai'    => $nilai,
            ])->render();
            return ['status' => 'success', 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 'success', 'content' => $e->getMessage()];
        }
    }
    
    public function store(Request $request, Kriteria $kriteria)
    {
       
        try {
          $nilai = $request->id
                ? $kriteria->nilais()->findOrFail($request->id)
                : new Nilai();

            // Assign atribut
            $nilai->ket_nilai    = $request->ket_nilai;
            $nilai->klasifikasi  = $request->klasifikasi;
            $nilai->jumlah_nilai = $request->jumlah_nilai;
            // Pastikan kriteria_id terset
            $nilai->kriteria_id  = $kriteria->id_kriteria;
            $nilai->save();
           return response()->json([
                'code'    => 200,
                'status'  => 'success',
                'message' => $request->id 
                    ? 'Berhasil Edit Data' 
                    : 'Berhasil Tambah Data',
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'code' => 500,
                'message' => 'Terjadi Kesalahan di Sistem, Silahkan Hubungi Tim IT Anda!!',
                'errMsg' => $e->getMessage(),
            ]);
        }
    }

    public function destroy(Kriteria $kriteria, Nilai $nilai)
{
    try {
        $nilai->delete();

        return response()->json([
            'success' => 'Data Berhasil Dihapus',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Terjadi kesalahan, silakan coba lagi',
        ], 500);
    }
}

}
