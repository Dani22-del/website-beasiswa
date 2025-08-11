<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $table = 'nilai';
    protected $primaryKey = 'id';
    public $timestamp = true;
    use HasFactory;
    protected $fillable = [
        'ket_nilai', 'klasifikasi', 'jumlah_nilai', 'kriteria_id',
    ];
    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id', 'id_kriteria');
    }
    // public function pengepul()
    // {
    //   return $this->belongsTo(Pengepul::class, 'pengepul_id');
    // }
}
