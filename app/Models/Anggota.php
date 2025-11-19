<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas'; // Nama tabel di database

    protected $fillable = [
        'nama',
        'alamat',
        'umur',
        'jenis_kelamin',
        'tanggal_masuk',
        'mata_pencaharian',
        'tanggal_minta_berhenti',
        'tanggal_berhenti',
        'sebab',
        'status',
        'email',
        'password'
    ];
    protected $hidden = [
        'password',
    ];
       public function pemasukans()
    {
        return $this->hasMany(Pemasukan::class, 'id_anggota');
    }
    public function pengeluarans()
    {
        return $this->hasMany(Pemasukan::class, 'id_anggota');
    }
    public function user()
{
    return $this->hasOne(User::class, 'id_anggota');
}

}
