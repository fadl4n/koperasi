<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiManual extends Model
{
      protected $fillable = [
        'tanggal',
        'id_anggota',
        'keterangan',
        'pemasukan',
        'pengeluaran',
        'tipe'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }
}
