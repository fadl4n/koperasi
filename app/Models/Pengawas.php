<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengawas extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama', 'umur', 'jenis_kelamin', 'pekerjaan', 'tempat_tinggal',
        'jabatan', 'tanggal_dipilih', 'status', 'tanggal_berhenti', 'sebab'
    ];
}
