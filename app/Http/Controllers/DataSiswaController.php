<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataSiswa;
use App\Models\DataSementara;
use App\Models\Kriteria;
use App\Models\Nilai;
use App\Models\Rangking;
use Validator, DB, Hash, Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class DataSiswaController extends Controller
{
    public function index(Request $request)
    {
         
        // return Petani::where('user_id', $user->id)->first();
        if ($request->ajax()) {
            $data = DataSiswa::orderBy('id', 'ASC')
           ->get();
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
        return view('data-siswa.main')->with('data');
    }
    public function formulir(Request $request)
    {

       
             $siswa = DataSiswa::with('rangking')
                ->where('user_id', auth()->id())
                ->first();
        
        return view('data-siswa.formulir', compact('siswa'));
    }
     public function addFormulir(Request $request)
    {
        try {
            $data['nilai'] = Nilai::all()->groupBy('kriteria_id');
            $data['data'] = $request->id ? DataSiswa::with('rangking')
                ->where('user_id', auth()->id())
                ->first() : null;
            $content = view('data-siswa.form-formulir', $data)->render();
            return ['status' => 'success', 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 'success', 'content' => $e->getMessage()];
        }
    }
    public function addDataSiswa(Request $request)
    {
        try {
            // $data['gudang'] = MasterGudang::where('perusahaan_id', 1)->get();
            $data['data'] = $request->id ? DataSiswa::find($request->id) : null;
            $content = view('data-siswa.form', $data)->render();
            return ['status' => 'success', 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 'success', 'content' => $e->getMessage()];
        }
    }
    
    public function store(Request $request)
    {
       
        try {
            if (!empty($request->id)) {
                $data = DataSiswa::find($request->id);
            } else {
                $data = new DataSiswa();
            }
            $data->nama_siswa=$request->nama_siswa;
            $data->alamat=$request->alamat;
            $data->jenis_kelamin=$request->jenis_kelamin;
            $data->tahun_ajaran=$request->tahun_ajaran;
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
//    public function storeFormulir(Request $request)
//     {
//         try {
//             // Validasi request bisa ditambahkan jika perlu

//             if (!empty($request->id)) {
//                 // Edit Data
//                 $data = DataSiswa::find($request->id);
//                 $sementara = DataSementara::where('data_siswa_id', $request->id)->first();

//                 if (!$sementara) {
//                     $sementara = new DataSementara();
//                     $sementara->data_siswa_id = $request->id;
//                 }

//             } else {
//                 // Tambah Data Baru
//                 $data = new DataSiswa();
//             }

//             // Simpan data siswa
//             $data->nama_siswa    = $request->nama_siswa;
//             $data->nisn    = $request->nisn;
//             $data->alamat        = $request->alamat;
//             $data->jenis_kelamin = $request->jenis_kelamin;
//             $data->tahun_ajaran  = $request->tahun_ajaran;
//             $data->user_id       = auth()->id(); // Simpan user yang input
//             $data->save();

//             // Simpan data sementara jika data siswa berhasil disimpan
//             if ($data) {
//                 if (!isset($sementara)) {
//                     $sementara = new DataSementara();
//                 }
//                 $sementara->data_siswa_id = $data->id;
//                 $sementara->absensi       = $request->absensi;
//                 $sementara->tanggungan    = $request->tanggungan;
//                 $sementara->penghasilan   = $request->penghasilan;
//                 $sementara->nilai         = $request->nilai;
//                 $sementara->save();

//                 return [
//                     'code' => '200',
//                     'status' => 'success',
//                     'message' => empty($request->id) ? 'Berhasil Tambah Data' : 'Berhasil Edit Data'
//                 ];
//             } else {
//                 return ['code' => '201', 'status' => 'error', 'message' => 'Gagal menyimpan data siswa'];
//             }

//         } catch (\Exception $e) {
//             return response()->json([
//                 'status' => 'error',
//                 'code' => 500,
//                 'message' => 'Terjadi Kesalahan di Sistem, Silahkan Hubungi Tim IT Anda!!',
//                 'errMsg' => $e->getMessage(),
//             ]);
//         }
//     }
     public function storeFormulir(Request $request)
    {
        try {
            // Simpan atau update DataSiswa
            if ($request->id) {
                $data = DataSiswa::findOrFail($request->id);
            } else {
                $data = new DataSiswa;
                $data->user_id = auth()->id();
            }

            $data->nama_siswa    = $request->nama_siswa;
            $data->nisn          = $request->nisn;
            $data->alamat        = $request->alamat;
            $data->jenis_kelamin = $request->jenis_kelamin;
            $data->tahun_ajaran  = $request->tahun_ajaran;
            $data->save();

            // Simpan data rangking berdasarkan inputan nilai_rangking
            foreach ($request->nilai_rangking as $kriteriaId => $jumlahNilai) {
                Rangking::updateOrCreate(
                    [
                        'siswa_id'    => $data->id,
                        'kriteria_id' => $kriteriaId,
                    ],
                    [
                        'nilai_rangking'    => $jumlahNilai,
                        'nilai_normalisasi' => 0, // diisi nanti
                        'bobot_normalisasi' => 0, // diisi nanti
                    ]
                );
            }

            // Hitung normalisasi dan bobot berdasarkan semua data
            $this->calculateRanking();

            return response()->json([
                'code'    => 200,
                'status'  => 'success',
                'message' => $request->id ? 'Berhasil Edit Data' : 'Berhasil Tambah Data',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'code'    => 500,
                'status'  => 'error',
                'message' => 'Terjadi Kesalahan di Sistem: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function calculateRanking()
{
    // 1. Ambil semua kriteria
    $kriterias = Kriteria::all(); // id_kriteria, tipe_kriteria, bobot_kriteria

    // 2. Hitung max/min nilai_rangking tiap kriteria
    $statistik = []; // [kriteria_id => max/min]
    foreach ($kriterias as $kriteria) {
        $nilaiList = Rangking::where('kriteria_id', $kriteria->id_kriteria)->pluck('nilai_rangking')->filter();

        if ($nilaiList->isEmpty()) {
            $statistik[$kriteria->id_kriteria] = 1; // fallback
        } else {
            $statistik[$kriteria->id_kriteria] = $kriteria->tipe_kriteria === 'benefit'
                ? $nilaiList->max()
                : $nilaiList->min();
        }
    }

    // 3. Hitung normalisasi dan bobot
    $semuaRangking = Rangking::all();

    foreach ($semuaRangking as $rangking) {
        $kriteria = $kriterias->firstWhere('id_kriteria', $rangking->kriteria_id);
        if (!$kriteria) continue;

        $stat = $statistik[$kriteria->id_kriteria] ?: 1;
        $nilai = $rangking->nilai_rangking ?: 0;

        // Normalisasi
        $normalisasi = 0;
        if ($kriteria->tipe_kriteria === 'benefit') {
            $normalisasi = $stat ? $nilai / $stat : 0;
        } else {
            $normalisasi = $nilai ? $stat / $nilai : 0;
        }

        // Bobot normalisasi
        $bobotNormalisasi = $normalisasi * $kriteria->bobot_kriteria;

        // Update
        $rangking->update([
            'nilai_normalisasi' => round($normalisasi, 4),
            'bobot_normalisasi' => round($bobotNormalisasi, 4),
        ]);
    }
}

//    public function calculateRanking()
// {
//     // 1. Ambil semua kriteria dari database
//     $kriteriaModels = Kriteria::all(); 
//     // Expects: id_kriteria, nama_kriteria (misal 'absensi'), tipe_kriteria ('benefit'/'cost'), bobot_kriteria

//     // 2. Ambil seluruh DataSementara (mempunyai accessor *_mapped)
//     $all = DataSementara::all();

//     // 3. Hitung max/min untuk tiap kriteria mapped
//     $stats = [];
//     foreach ($kriteriaModels as $krit) {
//         $attr = $krit->nama_kriteria . '_mapped';    // e.g. "absensi_mapped"
//         $vals = $all->pluck($attr)->filter()->all();

//         // jika benefit → ambil max, jika cost → ambil min
//         if ($krit->tipe_kriteria === 'benefit') {
//             $stats[$attr] = empty($vals) ? 1 : max($vals);
//         } else {
//             $stats[$attr] = empty($vals) ? 1 : min($vals);
//         }
//     }

//     // 4. Hitung & simpan/update ranking
//     foreach ($all as $item) {
//         foreach ($kriteriaModels as $krit) {
//             $attr    = $krit->nama_kriteria . '_mapped';
//             $val      = $item->{$attr} ?: 0;
//             $type     = $krit->tipe_kriteria;
//             $weight   = $krit->bobot_kriteria;
//             $stat     = $stats[$attr] ?: 1;

//             // normalisasi
//             $norm = $type === 'benefit'
//                   ? ($stat ? $val / $stat : 0)
//                   : ($val ? $stat / $val : 0);

//             // bobot ternormalisasi
//             $bobotNorm = $norm * $weight;

//             Rangking::updateOrCreate(
//                 [
//                     'siswa_id'    => $item->data_siswa_id,
//                     'kriteria_id' => $krit->id_kriteria,
//                 ],
//                 [
//                     'nilai_rangking'    => $val,
//                     'nilai_normalisasi' => round($norm, 4),
//                     'bobot_normalisasi' => round($bobotNorm, 4),
//                 ]
//             );
//         }
//     }
// }

    
    public function destroy(Request $request)
    {
        try {
            $data = DataSiswa::find($request->id);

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
