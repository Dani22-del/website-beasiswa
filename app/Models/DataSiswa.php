<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataSiswa extends Model
{
    use HasFactory;
    protected $table = 'data_siswa';
    protected $primaryKey = 'id';
    public $timestamp = true;
     protected $fillable = [
        'nama_siswa',
        'alamat',
        'jenis_kelamin',
        'tahun_ajaran',
        'user_id',          // jika Anda juga mengisi user_id lewat create()
    ];

    public function sementara()
{
    return $this->hasOne(DataSementara::class, 'data_siswa_id');
}
 public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'user_id');
    }
    public function rangking()
    {
        return $this->hasMany(Rangking::class, 'siswa_id');
    }
}
