<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    // Nama tabel
    protected $table = 'pengguna';

    // Primary key jika bukan 'id' pun tidak masalah, tapi default 'id' sudah tepat
    protected $primaryKey = 'id';

    // Jika tabelmu menggunakan kolom created_at & updated_at, ini default true
    public $timestamps = true;

    // Kolom mana saja yang boleh di-mass-assign
    protected $fillable = [
        'nama_lengkap',
        'username',
        'password',
        'level_user',
    ];
     public function dataSiswa()
    {
        return $this->hasOne(DataSiswa::class, 'user_id');
    }
    
    // Kolom yang disembunyikan saat model di-serialize
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Jika kamu pakai kolom remember_token, Laravel sudah menanganinya otomatis
}
