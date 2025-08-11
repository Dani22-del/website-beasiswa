<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator, DB, Hash, Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Kriteria;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        // $user = Auth::user();
        // return Petani::where('user_id', $user->id)->first();
        if ($request->ajax()) {
            $data = Kriteria::orderBy('id_kriteria', 'ASC')
           ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                        $btn = '
                            <button type="button" class="btn btn-sm btn-warning me-1" onclick="editForm(' . $row->id_kriteria . ')">
                                <i class="ri-pencil-line me-1"></i> 
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteForm(' . $row->id_kriteria . ')">
                                <i class="ri-delete-bin-7-line me-1"></i>
                            </button>
                        ';
                        return $btn;
                    })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('kriteria.main')->with('data');
    }

    public function addKriteria(Request $request)
    {
        try {
            // $data['gudang'] = MasterGudang::where('perusahaan_id', 1)->get();
            $data['data'] = $request->id ? Kriteria::find($request->id) : null;
            $content = view('kriteria.form', $data)->render();
            return ['status' => 'success', 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 'success', 'content' => $e->getMessage()];
        }
    }
    
    public function store(Request $request)
    {
       
        try {
            if (!empty($request->id)) {
                $data = Kriteria::find($request->id);
            } else {
                $data = new Kriteria();
            }
            $data->nama_kriteria=$request->nama_kriteria;
            $data->tipe_kriteria=$request->tipe_kriteria;
            $data->bobot_kriteria=$request->bobot_kriteria;
            $data->save();
              app(\App\Http\Controllers\DataSiswaController::class)->calculateRanking();
            if ($data) {
                if (!empty($request->id)) {
                    return ['code' => '200', 'status' => 'success', 'message' => 'Berhasil Edit Data'];
                } else {
                    return ['code' => '200', 'status' => 'success', 'message' => 'Berhasil Tambah Data'];
                }
            } else {
                return ['code' => '201', 'status' => 'error', 'message' => 'Error'];
            }
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'code' => 500,
                'message' => 'Terjadi Kesalahan di Sistem, Silahkan Hubungi Tim IT Anda!!',
                'errMsg' => $e->getMessage(),
            ]);
        }
    }

    public function destroy(Request $request)
    {
        try {
            $data = Kriteria::find($request->id);

            if (!$data) {
                return response()->json(
                    [
                        'error' => 'Data not found',
                    ],
                    404
                );
            }
            $data->delete();

            return response()->json([
                'success' => 'Data Berhasil Dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => 'Terjadi kesalahan, silahkan coba lagi',
                ],
                500
            );
        }
    }
}
