<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kriteria extends Model
{
    use HasFactory;
    protected $table = 'kriteria';
    protected $primaryKey = 'id_kriteria';
    public $timestamp = true;
    public function subKriteria()
{
    return $this->hasMany(SubKriteria::class);
}
public function nilais()
    {
        return $this->hasMany(Nilai::class, 'kriteria_id', 'id_kriteria');
    }
}
