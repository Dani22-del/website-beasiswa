<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rangking;
use App\Models\DataSiswa;
use App\Models\Kriteria;
use Validator, DB, Hash, Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;
use App\Models\DataSementara;

class RangkingController extends Controller
{
    public function index(Request $request)
    {
       
        // return      $rankingsByKriteria = Rangking::all()->groupBy('kriteria_id');
        // $user = Auth::user();
        // return Petani::where('user_id', $user->id)->first();
        if ($request->ajax()) {
            $data = Rangking::with(['siswa', 'kriteria'])
           ->orderBy('siswa_id', 'ASC')
           ->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                        $btn = '
                            <button type="button" class="btn btn-sm btn-warning me-1" onclick="editForm(' . $row->id_rangking . ')">
                                <i class="ri-pencil-line me-1"></i> 
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteForm(' . $row->id_rangking . ')">
                                <i class="ri-delete-bin-7-line me-1"></i>
                            </button>
                        ';
                        return $btn;
                    })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('rangking.main')->with('data');
    }

    public function addDataRangking(Request $request)
    {
        try {
            $data['siswa'] = DataSiswa::all();
            $data['kriteria'] = Kriteria::all();
            $data['data'] = $request->id ? Rangking::find($request->id) : null;
            $content = view('rangking.form', $data)->render();
            return ['status' => 'success', 'content' => $content];
        } catch (\Exception $e) {
            return ['status' => 'success', 'content' => $e->getMessage()];
        }
    }
    
   public function store(Request $request)
    {
        try {
            if (!empty($request->id)) {
                $data = Rangking::find($request->id);
            } else {
                $data = new Rangking();
            }

            $cekDuplikat = Rangking::where('siswa_id', $request->siswa_id)
                ->where('kriteria_id', $request->kriteria_id)
                ->when(!empty($request->id), function ($query) use ($request) {
                    $query->where('id_rangking', '!=', $request->id);
                })
                ->exists();

            if ($cekDuplikat) {
                return [
                    'status' => 'error',
                    'code' => 409,
                    'message' => 'Data untuk siswa dan kriteria ini sudah ada.'
                ];
            }

            // Simpan data
            $data->siswa_id = $request->siswa_id;
            $data->kriteria_id = $request->kriteria_id;
            $data->nilai_rangking = $request->nilai_rangking;
            $data->save();

            // Hitung ulang normalisasi jika berhasil simpan
            $this->calculateNormalizationByKriteria($data->kriteria_id);

            return [
                'code' => 200,
                'status' => 'success',
                'message' => !empty($request->id) ? 'Berhasil Edit Data' : 'Berhasil Tambah Data'
            ];

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'code' => 500,
                'message' => 'Terjadi Kesalahan di Sistem, Silahkan Hubungi Tim IT Anda!!',
                'errMsg' => $e->getMessage(),
            ]);
        }
    }

    // public function calculateNormalizationByKriteria($kriteria_id)
    // {
    //     $kriteriaData = Kriteria::where('id_kriteria', $kriteria_id)->first();
    //     if (!$kriteriaData) {
    //         return ['status' => 'error', 'message' => 'Kriteria tidak ditemukan'];
    //     }

    //     $rankings = Rangking::where('kriteria_id', $kriteria_id)->get();
    //      Log::info('Data ranking saat normalisasi ulang:', $rankings->pluck('nilai_rangking')->toArray());


    //     // Cek minimal 2 siswa berbeda
    //     $uniqueSiswa = $rankings->pluck('siswa_id')->unique()->count();
    //     if ($uniqueSiswa < 2) {
    //         return [
    //             'status' => 'warning',
    //             'message' => 'Normalisasi dilewati karena data ranking hanya berasal dari 1 siswa'
    //         ];
    //     }

    //     $values = $rankings->pluck('nilai_rangking')->toArray();
    //     $min = min($values);
    //     $max = max($values);
    //     Log::info('MAX: ' . $max);
    //     Log::info('MIN: ' . $min);
    //     foreach ($rankings as $ranking) {
    //         if ($kriteriaData->tipe_kriteria === 'benefit') {
    //             $ranking->nilai_normalisasi = $max != 0 ? $ranking->nilai_rangking / $max : 0;
    //         } else {
    //             $ranking->nilai_normalisasi = $ranking->nilai_rangking != 0 ? $min / $ranking->nilai_rangking : 0;
    //         }

    //         $ranking->bobot_normalisasi = $ranking->nilai_normalisasi * $kriteriaData->bobot_kriteria;
    //         $ranking->save();
    //     }
        

    //     return ['status' => 'success', 'message' => 'Normalisasi untuk kriteria ini berhasil dihitung'];
    // }

    public function calculateNormalizationByKriteria($kriteria_id)
    {
        $kriteriaData = Kriteria::where('id_kriteria', $kriteria_id)->first();
        if (!$kriteriaData) {
            return ['status' => 'error', 'message' => 'Kriteria tidak ditemukan'];
        }

        $rankings = Rangking::where('kriteria_id', $kriteria_id)->get();
        \Log::info('Data ranking saat normalisasi ulang:', $rankings->pluck('nilai_rangking')->toArray());

        if ($rankings->count() === 1) {
            $ranking = $rankings->first();
            $ranking->nilai_normalisasi = 1;
            $ranking->bobot_normalisasi = $ranking->nilai_normalisasi * $kriteriaData->bobot_kriteria;
            $ranking->save();

            \Log::info('Hanya 1 data, normalisasi diset 1');
            return [
                'status' => 'success',
                'message' => 'Normalisasi dihitung untuk satu data'
            ];
        }

        if ($rankings->count() < 1) {
            return [
                'status' => 'warning',
                'message' => 'Normalisasi dilewati karena tidak ada data ranking'
            ];
        }

        // Jika ada 2 atau lebih data
        $values = $rankings->pluck('nilai_rangking')->toArray();
        $min = min($values);
        $max = max($values);

        \Log::info('MAX: ' . $max);
        \Log::info('MIN: ' . $min);

        foreach ($rankings as $ranking) {
            if ($kriteriaData->tipe_kriteria === 'benefit') {
                $ranking->nilai_normalisasi = $max != 0 ? $ranking->nilai_rangking / $max : 0;
            } else {
                $ranking->nilai_normalisasi = $ranking->nilai_rangking != 0 ? $min / $ranking->nilai_rangking : 0;
            }

            $ranking->bobot_normalisasi = $ranking->nilai_normalisasi * $kriteriaData->bobot_kriteria;
            $ranking->save();
        }

        return ['status' => 'success', 'message' => 'Normalisasi untuk kriteria ini berhasil dihitung'];
    }

    public function destroy(Request $request)
    {
        try {
            $data = Rangking::find($request->id);
            

            if (!$data) {
                return response()->json(
                    [
                        'error' => 'Data not found',
                    ],
                    404
                );
            }
            $kriteria_id = $data->kriteria_id;
            $data->delete();
            sleep(1);
            $this->calculateNormalizationByKriteria($kriteria_id);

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

    public function detailRangking(Request $request)
    {
            try {
                $siswas = DataSiswa::all();
                $kriterias = Kriteria::all();

                $normalisasi = [];

                foreach ($siswas as $siswa) {
                    $row = [
                        'nama' => $siswa->nama_siswa,
                        'kriteria' => [],
                        'total' => 0,
                    ];

                    foreach ($kriterias as $kriteria) {
                        
                        $data = Rangking::where('siswa_id', $siswa->id)
                            ->where('kriteria_id', $kriteria->id_kriteria)
                            ->first();
                        if (!$data) {
                \Log::warning("DATA TIDAK DITEMUKAN UNTUK: siswa_id = {$siswa->id_siswa}, kriteria_id = {$kriteria->id_kriteria}");
            } else {
                \Log::info("Data ditemukan untuk siswa_id = {$siswa->id_siswa}, kriteria_id = {$kriteria->id_kriteria}, nilai_normalisasi = {$data->nilai_normalisasi}");
            }
                        $nilaiNormalisasi = $data->nilai_normalisasi ?? 0;
                        $bobotNormalisasi = $data->bobot_normalisasi ?? 0;

                        $row['kriteria'][$kriteria->nama_kriteria] = $nilaiNormalisasi;
                        $row['total'] += $bobotNormalisasi;
                    }

                    $normalisasi[] = $row;
                }

                // Render partial view ke dalam variabel $content
                $content = view('rangking.partial-perangkingan', compact('siswas', 'kriterias', 'normalisasi'))->render();

                return [
                    'status' => 'success',
                    'content' => $content,
                ];

            } catch (\Exception $e) {
                return [
                    'status' => 'error',
                    'content' => $e->getMessage(),
                ];
            }
    }
   public function getPreferensi(Request $request)
    {
        $siswaId    = $request->siswa_id;
        $kriteriaId = $request->kriteria_id;
         // 1) Log request masuk
            \Log::info('getPreferensi request', [
                'siswa_id'    => $siswaId,
                'kriteria_id' => $kriteriaId,
            ]);
                // Ambil data sementara siswa
                $data = DataSementara::where('data_siswa_id', $siswaId)->first();
            // 2) Log isi $data
        \Log::info('DataSementara fetched', [
            'absensi'        => $data ? $data->absensi : null,
            'tanggungan'     => $data ? $data->tanggungan : null,
            'penghasilan'    => $data ? $data->penghasilan : null,
            'nilai_akademik' => $data ? $data->nilai      : null,
        ]);
                if (!$data) {
                    return response()->json(['nilai' => null]);
                }

                // Mapping nilai untuk tiap kriteria
                $mapping = [
                    'absensi' => [
                        0  => 90, 1  => 85, 2  => 85, 3  => 85,
                        4  => 75, 5  => 75, 6  => 75, 7  => 70,
                        8  => 70, 9  => 70, 10 => 70,
                    ],
                    'tanggungan' => [
                        0 => 70, 1 => 75, 2 => 80, 3 => 85,
                        4 => 90, 5 => 90, 6 => 90, 7 => 90,
                    ],
                    'penghasilan' => [
                        '<=500k'    => 90,
                        '500k-1jt'  => 85,
                        '1jt-1.5jt' => 75,
                        '>1.5jt'    => 70,
                    ],
                ];

                // Closure untuk memetakan nilai akademik ke skor
                $mapNilaiAkademik = function (float $nilai) {
                    if ($nilai >= 90) return 90;
                    if ($nilai >= 85) return 85;
                    if ($nilai >= 75) return 75;
                    return 70;
                };

                // Normalisasi format input penghasilan agar matching key-mapping konsisten
                $rawPenghasilan = strtolower($data->penghasilan ?? '');
                $normalizedPenghasilan = str_replace([' ', '–', '—'], ['', '-', '-'], $rawPenghasilan);

                // Default nilai jika tidak ditemukan mapping
                $nilai = null;

                // Pilih mapping berdasarkan kriteria yang diminta
                switch ($kriteriaId) {
            case 3: // Absensi
                $absensi = (int) $data->absensi;
                $nilai = $mapping['absensi'][$absensi] ?? null;
                break;

            case 4: // Tanggungan
                $tanggungan = (int) $data->tanggungan;
                $nilai = $mapping['tanggungan'][$tanggungan] ?? null;
                break;

            case 5: // Penghasilan
                $nilai = $mapping['penghasilan'][$normalizedPenghasilan] ?? null;
                break;

            case 6: // Nilai Akademik
                $nilai = $mapNilaiAkademik((float) $data->nilai);
                break;

            default:
                $nilai = null;
        }
                \Log::info('getPreferensi result', [
                'nilai' => $nilai,
            ]);
                return response()->json(['nilai' => $nilai]);
    }

}
