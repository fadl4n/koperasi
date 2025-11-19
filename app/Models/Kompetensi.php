<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kompetensi extends Model
{
    protected $fillable =[
        'nama_mahasiswa','jenis_kompetensi','tahun','prodi'
    ];
}
