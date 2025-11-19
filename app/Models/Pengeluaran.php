<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengeluaran extends Model
{
    protected $table = 'pengeluarans';

     protected $fillable = [
        'tanggal', 'id_anggota', 'jumlah', 'alamat','tipe'
    ];

    public function anggota()
{
    return $this->belongsTo(Anggota::class, 'id_anggota');
}
public function pemasukan()
    {
        return $this->hasMany(Pemasukan::class, 'id_pengeluaran');
    }
}
