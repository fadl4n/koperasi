<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;

class PemasukanController extends Controller
{

public function index(Request $request)
{
    $search = $request->search;

    // Ambil data pemasukan (tabel pinjamans) + relasi
    $pemasukanData = Pemasukan::with(['anggota', 'pengeluaran'])
        ->when($search, function ($query) use ($search) {
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        })
        ->whereHas('anggota') // hanya data yang punya anggota
        ->join('anggotas', 'pinjamans.id_anggota', '=', 'anggotas.id') // join agar bisa order by nama
        ->orderBy('anggotas.nama', 'asc')
        ->select('pinjamans.*') // ambil kolom dari tabel pinjamans
        ->get()
        ->groupBy(fn($item) => $item->id_anggota.'-'.$item->id_pengeluaran);

    // Format untuk view
    $anggotaList = $pemasukanData->map(function ($group) {
        $first = $group->first();

        $jumlah_pengeluaran = $first->pengeluaran->jumlah ?? 0;
        $jumlah_total = $jumlah_pengeluaran * 1.24; // contoh perhitungan bunga

        $all_lunas = $group->every(fn($p) => $p->status == 1);

        $tipeText = match ($first->tipe) {
            0 => 'Pinjaman',
            2 => 'P3KUM',
            1 => 'Bansos',
            default => 'Tidak diketahui'
        };

        return [
            'anggota'            => $first->anggota,
            'pengeluaran'        => $first->pengeluaran,
            'id_pengeluaran'     => $first->id_pengeluaran,
            'tanggal'            => $first->pengeluaran->tanggal ?? null,
            'jumlah_pengeluaran' => $jumlah_pengeluaran,
            'jumlah_total'       => $jumlah_total,
            'all_lunas'          => $all_lunas,
            'tipe'               => $tipeText,
        ];
    })->values();

    return view('admin.pemasukan.index', compact('anggotaList'));
}

}
