<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteria extends Model
{
    use HasFactory;
       protected $table = 'sub_kriteria';
    protected $primaryKey = 'id_sub_kriteria';
    public $timestamp = true;
    protected $fillable = ['kriteria_id','nama','nilai'];

    public function kriteria()
    {
        return $this->belongsTo(Kriteria::class);
    }
}
