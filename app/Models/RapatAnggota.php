<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RapatAnggota extends Model
{

    use HasFactory;
      protected $table = 'rapat_anggotas';

     protected $fillable = [
        'tanggal', 'tempat_rapat', 'jenis_rapat',
        'jumlah_anggota', 'jumlah_anggota_hadir',
        'pimpinan_rapat', 'acara_rapat', 'keputusan',
    ];
}
