<?php

namespace App\Http\Controllers;

use App\Models\DataSementara;
use Illuminate\Http\Request;
use App\Models\Rangking;
use App\Models\DataSiswa;
use App\Models\Kriteria;
use Validator, DB, Hash, Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
{
    
     protected $threshold = 75;
        public function index(Request $request)
{
    $siswas    = DataSiswa::with('rangking')->get();
    $kriterias = Kriteria::all();

    // 1. Hitung max/min dari tabel rangking
    $stats = [];
    foreach ($kriterias as $krit) {
        $nilai = collect();

        foreach ($siswas as $s) {
            foreach ($s->rangking as $rk) {
                if ($rk->kriteria_id == $krit->id_kriteria) {
                    $nilai->push($rk->nilai_rangking);
                }
            }
        }

        $max = $nilai->max() ?: 1;
        $min = $nilai->min() ?: 1;

        $stats[$krit->id_kriteria] = [
            'max' => $max,
            'min' => $min,
        ];
    }

    // 2. Siapkan struktur awal
    $awal        = [];
    $normalisasi = [];
    $bobot       = [];

    foreach ($siswas as $siswa) {
        $ra = ['nama' => $siswa->nama_siswa, 'kriteria' => []];
        $rn = ['nama' => $siswa->nama_siswa, 'kriteria' => []];
        $rb = ['nama' => $siswa->nama_siswa, 'kriteria' => [], 'total' => 0];

        foreach ($kriterias as $krit) {
            $id_krit = $krit->id_kriteria;
            $type    = $krit->tipe_kriteria;
            $weight  = $krit->bobot_kriteria;

            // Ambil nilai_rangking
            $ranking = $siswa->rangking->firstWhere('kriteria_id', $id_krit);
            $nilai = $ranking ? $ranking->nilai_rangking : 0;

            // Nilai awal
            $ra['kriteria'][$krit->nama_kriteria] = round($nilai, 2);

            // Normalisasi
            if ($type === 'benefit') {
                $r = $nilai / $stats[$id_krit]['max'];
            } else {
                $r = $stats[$id_krit]['min'] / ($nilai ?: 1);
            }

            $rn['kriteria'][$krit->nama_kriteria] = round($r, 4);

            // Bobot ternormalisasi
            $bobotNorm = $r * $weight;
            $rb['kriteria'][$krit->nama_kriteria] = round($bobotNorm, 2);
            $rb['total'] += $bobotNorm;
        }

        $awal[]        = $ra;
        $normalisasi[] = $rn;
        $bobot[]       = $rb;
    }

    // 3. Ambang batas
    foreach ($bobot as &$row) {
        $row['status'] = $row['total'] >= $this->threshold ? 'Lulus' : 'Tidak Lulus';
    }
    unset($row);
    $bobot = collect($bobot)->sortByDesc('total')->values()->all();
    // 4. Kirim ke view
    return view('laporan.main', [
        'awal'        => $awal,
        'normalisasi' => $normalisasi,
        'bobot'       => $bobot,
        'kriterias'   => $kriterias,
        'threshold'   => $this->threshold,
    ]);
}





}
