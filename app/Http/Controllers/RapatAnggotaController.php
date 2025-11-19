<?php
// app/Http/Controllers/RapatAnggotaController.php

namespace App\Http\Controllers;

use App\Models\RapatAnggota;
use App\Models\Anggota;
use Illuminate\Http\Request;

class RapatAnggotaController extends Controller
{
    public function index()
    {
        $rapats = RapatAnggota::all();
        return view('admin.rapat_anggota.index', compact('rapats'));
    }

    public function create()
    {
        $jumlahAnggota = Anggota::where('status', 0)->count();
        return view('admin.rapat_anggota.create', compact('jumlahAnggota'));
    }

   public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'tempat_rapat' => 'required|string',
        'jenis_rapat' => 'required|string',
        'jumlah_anggota_hadir' => 'required|integer',
        'pimpinan_rapat' => 'required|string',
        'acara_rapat' => 'required|string',
        'keputusan' => 'required|string',
    ]);

    $jumlahAnggota = Anggota::where('status', 0)->count(); // status 0 = aktif

    // Validasi tambahan: anggota hadir tidak boleh melebihi jumlah anggota
    if ($request->jumlah_anggota_hadir > $jumlahAnggota) {
        return back()->withInput()->withErrors(['jumlah_anggota_hadir' => 'Jumlah anggota hadir tidak boleh melebihi jumlah anggota aktif.']);
    }

    RapatAnggota::create([
        'tanggal' => $request->tanggal,
        'tempat_rapat' => $request->tempat_rapat,
        'jenis_rapat' => $request->jenis_rapat,
        'jumlah_anggota' => $jumlahAnggota,
        'jumlah_anggota_hadir' => $request->jumlah_anggota_hadir,
        'pimpinan_rapat' => $request->pimpinan_rapat,
        'acara_rapat' => $request->acara_rapat,
        'keputusan' => $request->keputusan,
    ]);

    return redirect()->route('rapat_anggota.index')->with('success', 'Data berhasil ditambahkan');
}


    public function edit($id)
    {
        $rapat = RapatAnggota::findOrFail($id);
        $jumlahAnggota = Anggota::where('status', 0)->count();
        return view('admin.rapat_anggota.edit', compact('rapat', 'jumlahAnggota'));
    }

    public function update(Request $request, $id)
{
    $rapat = RapatAnggota::findOrFail($id);

    $request->validate([
        'tanggal' => 'required|date',
        'tempat_rapat' => 'required|string',
        'jenis_rapat' => 'required|string',
        'jumlah_anggota_hadir' => 'required|integer',
        'pimpinan_rapat' => 'required|string',
        'acara_rapat' => 'required|string',
        'keputusan' => 'required|string',
    ]);

    $jumlahAnggota = Anggota::where('status', 0)->count(); // status 0 = aktif

    // Validasi tambahan: anggota hadir tidak boleh melebihi jumlah anggota
    if ($request->jumlah_anggota_hadir > $jumlahAnggota) {
        return back()->withInput()->withErrors(['jumlah_anggota_hadir' => 'Jumlah anggota hadir tidak boleh melebihi jumlah anggota aktif.']);
    }

    $rapat->update([
        'tanggal' => $request->tanggal,
        'tempat_rapat' => $request->tempat_rapat,
        'jenis_rapat' => $request->jenis_rapat,
        'jumlah_anggota' => $jumlahAnggota,
        'jumlah_anggota_hadir' => $request->jumlah_anggota_hadir,
        'pimpinan_rapat' => $request->pimpinan_rapat,
        'acara_rapat' => $request->acara_rapat,
        'keputusan' => $request->keputusan,
    ]);

    return redirect()->route('rapat_anggota.index')->with('success', 'Data berhasil diupdate');
}


    public function destroy($id)
    {
        RapatAnggota::destroy($id);
        return back()->with('success', 'Data berhasil dihapus');
    }
}
