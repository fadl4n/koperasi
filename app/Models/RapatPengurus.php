<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RapatPengurus extends Model
{
    use HasFactory;

    protected $table = 'rapat_pengurus';

    protected $fillable = [
        'tanggal',
        'tempat_rapat',
        'jenis_rapat',
        'jumlah',
        'jumlah_pengurus_hadir',
        'pimpinan_rapat',
        'acara_rapat',
        'keputusan',
    ];
}
