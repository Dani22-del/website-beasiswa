<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Rangking;
use App\Models\DataSiswa;
use App\Models\Kriteria;
use App\Models\Nilai;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function main()
    {
            // 1. Ambil semua siswa dan kriteria
        $siswas    = DataSiswa::all();
        $kriterias = Kriteria::all();
         $nilais = Nilai::orderBy('kriteria_id')
                   ->orderBy('jumlah_nilai', 'desc')
                   ->get()
                   ->groupBy('kriteria_id');

        // 2. Hitung normalisasi & total bobot per siswa
        $normalisasi = [];
        foreach ($siswas as $siswa) {
            $row = [
                'nama'      => $siswa->nama_siswa,
                'kriteria'  => [],
                'total'     => 0,
            ];

            foreach ($kriterias as $kriteria) {
                $data = Rangking::where('siswa_id', $siswa->id)
                    ->where('kriteria_id', $kriteria->id_kriteria)
                    ->first();

                // Ambil nilai normalisasi & bobot, default 0
                $nilaiNormalisasi = $data->nilai_normalisasi ?? 0;
                $bobotNormalisasi = $data->bobot_normalisasi ?? 0;

                $row['kriteria'][$kriteria->nama_kriteria] = $nilaiNormalisasi;
                $row['total'] += $bobotNormalisasi;
            }

            $normalisasi[] = $row;
        }

        // 3. Render view langsung, kirim data
        return view('dashboard.main', [
            'siswas'       => $siswas,
            'kriterias'    => $kriterias,
            'normalisasi'  => $normalisasi,
            'nilais'       => $nilais,
        ]);
    }
  

}
