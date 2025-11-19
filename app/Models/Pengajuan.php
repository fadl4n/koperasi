<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuans';

     protected $fillable = [
        'tanggal', 'id_anggota', 'jumlah', 'status','tanggapan','alasan','lama_pinjaman'
    ];

    public function anggota()
{
    return $this->belongsTo(Anggota::class, 'id_anggota');
}
}
