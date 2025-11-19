<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Pengeluaran;

class PengeluaranController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $pengeluarans = Pengeluaran::with('anggota')
        ->when($search, function ($query) use ($search) {
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        })
        ->orderBy('tanggal', 'desc')
        ->get();

    return view('admin.pengeluaran.index', compact('pengeluarans'));
}

}
