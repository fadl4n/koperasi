<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    protected $table = 'pengurus';

    protected $fillable = [
        'nama', 'umur', 'jenis_kelamin', 'pekerjaan',
        'tempat_tinggal', 'jabatan', 'tanggal_dipilih','status',
        'tanggal_berhent    i', 'sebab'
    ];
}

