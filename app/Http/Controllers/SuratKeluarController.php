<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratKeluar;

class SuratKeluarController extends Controller
{
    public function index()
    {
        $suratKeluars = SuratKeluar::all();
        return view('admin.surat_keluar.index', compact('suratKeluars'));
    }

    public function create()
    {
        return view('admin.surat_keluar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'alamat' => 'required|string',
            'tanggal' => 'required|date',
            'ringkasan_isi' => 'required|string',
            'catatan' => 'nullable|string',
            'penerima' => 'required|string',
        ]);

        SuratKeluar::create($request->all());

        return redirect()->route('surat_keluar.index')->with('success', 'Surat keluar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        return view('admin.surat_keluar.edit', compact('surat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'alamat' => 'required|string',
            'tanggal' => 'required|date',
            'ringkasan_isi' => 'required|string',
            'catatan' => 'nullable|string',
            'penerima' => 'required|string',
        ]);

        $surat = SuratKeluar::findOrFail($id);
        $surat->update($request->all());

        return redirect()->route('surat_keluar.index')->with('success', 'Surat keluar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $surat->delete();

        return redirect()->route('surat_keluar.index')->with('success', 'Surat keluar berhasil dihapus.');
    }
}
