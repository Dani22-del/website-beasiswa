<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kriteria;
use App\Models\SubKriteria;
class DataSementara extends Model
{
    use HasFactory;
    protected $table = 'data_sementaras';
    protected $primaryKey = 'id';
    public $timestamp = true;
    protected $fillable = [
        'data_siswa_id',
        'saudara',
        'absensi',
        'tanggungan',
        'penghasilan',
        'nilai',
    ];

      protected function mapByNama(string $kriteriaName, $rawValue)
    {
        // ambil kriteria
        $krit = Kriteria::where('nama_kriteria', $kriteriaName)->first();
        if (! $krit) {
            return 0;
        }

        // cari sub_kriteria dengan nama sama persis
        $sub = $krit->subKriteria
            ->first(function($s) use ($rawValue) {
                return (string)$s->nama === (string)$rawValue;
            });

        // kalau ketemu return nilai, kalau tidak return default (misal nilai terendah)
        return $sub
            ? $sub->nilai
            : $krit->subKriteria->min('nilai') ?? 0;
    }

    public function siswa()
    {
        return $this->belongsTo(DataSiswa::class, 'data_siswa_id');
    }
/**
     * Accessor untuk absensi yang sudah dimapping
     */
    public function getAbsensiMappedAttribute()
    {
        $mapping = [
            0 => 90,
            1 => 85,
            2 => 85,
            3 => 85,
            4 => 75,
            5 => 75,
            6 => 75,
            7 => 70,
            8 => 70,
            9 => 70,
            10 => 70,
        ];
        $absensi = $this->absensi;
        if ($absensi > 10) {
            return 60; // Nilai untuk absensi > 10
        } elseif (isset($mapping[$absensi])) {
            return $mapping[$absensi];
        } else {
            return 60; // Nilai default jika absensi tidak valid
        }
    }

    /**
     * Accessor untuk tanggungan yang sudah dimapping
     */
    public function getTanggunganMappedAttribute()
    {
        $mapping = [
            0 => 70,
            1 => 75,
            2 => 80,
            3 => 85,
            4 => 90,
            5 => 90,
            6 => 90,
            7 => 90,
        ];
        $tanggungan = $this->tanggungan;
        if ($tanggungan > 7) {
            return 90; // Nilai untuk tanggungan > 7 (mengikuti nilai maksimum)
        } elseif (isset($mapping[$tanggungan])) {
            return $mapping[$tanggungan];
        } else {
            return 70; // Nilai default jika tanggungan tidak valid
        }
    }

    /**
     * Accessor untuk penghasilan yang sudah dimapping
     */
    public function getPenghasilanMappedAttribute()
    {
        $mapping = [
            '<=500k'    => 90,
            '500k–1jt'  => 85,
            '1jt–1.5jt' => 75,
            '>1.5jt'    => 70,
        ];
        $penghasilan = $this->penghasilan;
        return $mapping[$penghasilan] ?? 70; // Nilai default jika penghasilan tidak ada di mapping
    }

    /**
     * Accessor untuk nilai akademik yang sudah dimapping
     */
    public function getNilaiMappedAttribute()
    {
        $nilai = $this->nilai;
        if ($nilai >= 95 && $nilai <= 100) {
            return 95; // Sangat Baik
        } elseif ($nilai >= 85 && $nilai < 95) {
            return 85; // Baik
        } elseif ($nilai >= 75 && $nilai < 85) {
            return 75; // Cukup
        } elseif ($nilai >= 60 && $nilai < 75) {
            return 60; // Kurang
        } else {
            return 60; // Untuk nilai < 60 atau > 100
        }
    }

}
