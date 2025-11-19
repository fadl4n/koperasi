<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaranAnggota extends Model
{
     protected $table = 'saran_anggotas';

     protected $fillable = [
        'tanggal', 'id_anggota', 'saran', 'tanggapan','status'
    ];

    public function anggota()
{
    return $this->belongsTo(Anggota::class, 'id_anggota');
}

}
