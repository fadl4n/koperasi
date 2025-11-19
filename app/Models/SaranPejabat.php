<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaranPejabat extends Model
{
     use HasFactory;
      protected $table = 'saran_pejabats';

    protected $fillable = [
        'tanggal',
        'nama',
        'saran',
        'alamat',
        'jabatan',
    ];
}
