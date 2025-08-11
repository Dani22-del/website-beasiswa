<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rangking;
use App\Models\DataSiswa;
use App\Models\Kriteria;
use App\Models\Nilai;
use Validator, DB, Hash;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        // $user = Auth::user();
        // return Petani::where('user_id', $user->id)->first();
        if ($request->ajax()) {
            $data = Pengguna::orderBy('id', 'ASC')
           ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('level_user', function ($row) {
                    $label = $row->level_user;
                    // 2) Pilih class badge berdasarkan nilai asli (underscore)
                    switch ($row->level_user) {
                    case 'Admin':
                        $class = 'bg-label-success';    // hijau
                        break;

                    case 'Kepala Sekolah':
                        $class = 'bg-label-warning';    // oranye
                        break;

                    case 'Siswa':
                        $class = 'bg-label-primary';    // biru
                        break;

                    default:
                        $class = 'bg-label-secondary';  // abu‑abu fallback
                }

                return "<span class=\"badge rounded-pill {$class}\">{$label}</span>";
            })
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
                ->rawColumns(['level_user','action',])
                ->make(true);
        }
        return view('data-pengguna.main')->with('data');
    }
     public function addDataPengguna(Request $request)
    {
        try {
            // $data['gudang'] = MasterGudang::where('perusahaan_id', 1)->get();
            $data['data'] = $request->id ? Pengguna::find($request->id) : null;
            $content = view('data-pengguna.form', $data)->render();
            return ['status' => 'success', 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 'success', 'content' => $e->getMessage()];
        }
    }
    public function store(Request $request)
    {
       
        try {
            if (!empty($request->id)) {
                $data = Pengguna::find($request->id);
            } else {
                $data = new Pengguna();
            }
            $data->nama_lengkap=$request->nama_lengkap;
            $data->username=$request->username;
            $data->password=Hash::make($request->password);
            $data->level_user=$request->level_user;
            $data->save();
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
        // Cari pengguna
        $user = Pengguna::find($request->id);
        if (! $user) {
            return response()->json(['error' => 'Data not found'], 404);
        }

        // Cari data siswa yang terkait user ini
        $dataSiswa = DataSiswa::where('user_id', $user->id)->first();
        if ($dataSiswa) {
            // Hapus ranking untuk siswa tersebut
            Rangking::where('siswa_id', $dataSiswa->id)->delete();

            // Hapus record DataSiswa
            $dataSiswa->delete();
        }

        // Hapus pengguna
        $user->delete();

        return response()->json(['success' => 'Data Berhasil Dihapus']);
    } catch (\Exception $e) {
        return response()->json(
            ['error' => 'Terjadi kesalahan, silahkan coba lagi'],
            500
        );
    }
}

}
