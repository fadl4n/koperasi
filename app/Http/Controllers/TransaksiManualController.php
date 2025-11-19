<?php

namespace App\Http\Controllers;

use App\Models\TransaksiManual;
use App\Models\Anggota;
use Illuminate\Http\Request;

class TransaksiManualController extends Controller
{
    public function create()
    {
        $anggotas = Anggota::all();
        return view('admin.transaksi_manual.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'id_anggota' => 'nullable|exists:anggotas,id',
            'keterangan' => 'required|string|max:255',
            'pemasukan' => 'nullable|numeric|min:0',
            'pengeluaran' => 'nullable|numeric|min:0',
              'tipe' => 'required'
        ]);

        TransaksiManual::create([
            'tanggal' => $request->tanggal,
            'id_anggota' => $request->id_anggota,
            'keterangan' => $request->keterangan,
            'pemasukan' => $request->pemasukan ?? 0,
            'pengeluaran' => $request->pengeluaran ?? 0,
                 'tipe' => $request->tipe,
        ]);

        return redirect()->route('buku_pengecekan.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }
    public function edit($id)
{
    $manual = TransaksiManual::findOrFail($id);
    $anggotas = Anggota::all();
    return view('admin.transaksi_manual.edit', compact('manual', 'anggotas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'tanggal' => 'required|date',
        'id_anggota' => 'nullable|exists:anggotas,id',
        'keterangan' => 'required|string|max:255',
        'pemasukan' => 'nullable|numeric|min:0',
        'pengeluaran' => 'nullable|numeric|min:0',
        'tipe' => 'required'
    ]);

    $manual = TransaksiManual::findOrFail($id);
    $manual->update([
        'tanggal' => $request->tanggal,
        'id_anggota' => $request->id_anggota,
        'keterangan' => $request->keterangan,
        'pemasukan' => $request->pemasukan ?? 0,
        'pengeluaran' => $request->pengeluaran ?? 0,
             'tipe' => $request->tipe,
    ]);

    return redirect()->route('buku_pengecekan.index')
        ->with('success', 'Transaksi berhasil diperbarui.');
}
public function destroy($id)
{
    try {
        $transaksi = TransaksiManual::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('buku_pengecekan.index')
            ->with('success', 'Data transaksi berhasil dihapus.');
    } catch (\Exception $e) {
        return redirect()->route('transaksi-manual.index')
            ->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
    }
}


}
