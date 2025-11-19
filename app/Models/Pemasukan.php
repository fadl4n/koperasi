<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    protected $table = 'pinjamans';

     protected $fillable = [
        'tanggal',
        'id_anggota',
        'angsuran_pokok',
        'bunga',
        'jumlah',
        'tipe',
        'status',
        'bukti_pembayaran',
        'sisa_pembayaran',
        'jumlah_awal',
        'angsuran_awal',
        'bunga_awal',
        'id_pengeluaran'
    ];

    public function anggota()
{
    return $this->belongsTo(Anggota::class, 'id_anggota');
}
 public function pengeluaran()
{
    return $this->belongsTo(Pengeluaran::class, 'id_pengeluaran');
}
   public function pemasukans()
    {
        return $this->hasMany(Pemasukan::class, 'id_anggota');
    }
// Di Pemasukan.php
public static function getPinjamanUtama($id_anggota)
{
    return self::where('id_anggota', $id_anggota)
        ->where('tipe', 0)
        ->first();
}


}
