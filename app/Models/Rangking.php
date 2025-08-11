<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rangking extends Model
{
    use HasFactory;
    protected $table = 'rangking';
    protected $primaryKey = 'id_rangking';
    public $timestamp = true;
   protected $fillable = [
        'siswa_id',
        'kriteria_id',
        'nilai_rangking',
        'nilai_normalisasi',
        'bobot_normalisasi',
    ];
    public function siswa()
    {
      return $this->belongsTo(DataSiswa::class, 'siswa_id');
    }
    public function kriteria()
    {
      return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }
}
