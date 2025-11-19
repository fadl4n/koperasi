<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simpanan extends Model
{
    protected $table = 'simpanans';

     protected $fillable = [
        'tanggal',
        'id_anggota',
        'jumlah',
        'status',
        'bukti_pembayaran'

    ];

    public function anggota()
{
    return $this->belongsTo(Anggota::class, 'id_anggota');
}
}
