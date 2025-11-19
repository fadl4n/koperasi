<?php
// app/Http/Controllers/SuratMasukController.php
namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;

class SuratMasukController extends Controller
{
    public function index()
    {
        $suratMasuks = SuratMasuk::latest()->get();
        return view('admin.surat_masuk.index', compact('suratMasuks'));
    }

    public function create()
    {
        return view('admin.surat_masuk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'pengirim' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'ringkasan_isi' => 'required|string',
        ]);

        SuratMasuk::create($request->all());

        return redirect()->route('surat_masuk.index')->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    public function edit(SuratMasuk $surat_masuk)
    {
        return view('admin.surat_masuk.edit', compact('surat_masuk'));
    }

    public function update(Request $request, SuratMasuk $surat_masuk)
    {
        $request->validate([
            'pengirim' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'ringkasan_isi' => 'required|string',
        ]);

        $surat_masuk->update($request->all());

        return redirect()->route('surat_masuk.index')->with('success', 'Surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $surat_masuk)
    {
        $surat_masuk->delete();

        return redirect()->route('surat_masuk.index')->with('success', 'Surat masuk berhasil dihapus.');
    }
}
