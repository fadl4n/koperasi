<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SaranPengawas extends Model
{
     use HasFactory;
     protected $primaryKey = 'id';
      protected $table = 'saran_pengawas';

    protected $fillable = [
        'tanggal',
        'id_pengawas',
        'saran',
        'tanggapan',
        'status',
    ];

    public function pengawas()
    {
        return $this->belongsTo(Pengawas::class, 'id_pengawas');
    }
}
