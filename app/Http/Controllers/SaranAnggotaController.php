<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaranAnggota;
use App\Models\Anggota;

class SaranAnggotaController extends Controller
{
    public function index()
    {
        $sarans = SaranAnggota::with('anggota')
        ->orderBy('tanggal','desc')
        ->get(); // Eager loading anggota
        return view('admin.saran_anggota.index', compact('sarans'));
    }

    public function create()
    {
        $anggotas = Anggota::where('status', 0)->get(); // Untuk dropdown pilihan anggota
        return view('admin.saran_anggota.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_anggota' => 'required|exists:anggotas,id',
            'saran' => 'required|string',
            'tanggal' => 'required',
            'tanggapan' => 'nullable|string',

        ]);

        SaranAnggota::create([
            'id_anggota' => $request->id_anggota,
            'saran' => $request->saran,
            'tanggal' => $request->tanggal,
            'tanggapan' => $request->tanggapan,

        ]);

        return redirect()->route('saran_anggota.index')->with('success', 'Saran berhasil ditambahkan');
    }

    public function edit(SaranAnggota $saran_anggota)
    {
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.saran_anggota.edit', compact('saran_anggota', 'anggotas'));
    }

    public function update(Request $request, SaranAnggota $saran_anggota)
    {
        $request->validate([
            'id_anggota' => 'required|exists:anggotas,id',
            'saran' => 'required|string',
              'tanggal' => 'required',
            'tanggapan' => 'nullable|string',

        ]);

        $saran_anggota->update([
            'id_anggota' => $request->id_anggota,
            'saran' => $request->saran,
             'tanggal' => $request->tanggal,
            'tanggapan' => $request->tanggapan,
            'status' => $request->status,
        ]);

        return redirect()->route('saran_anggota.index')->with('success', 'Saran berhasil diupdate');
    }

    public function destroy(SaranAnggota $saran_anggota)
    {
        $saran_anggota->delete();
        return redirect()->route('saran_anggota.index')->with('success', 'Saran berhasil dihapus');
    }
}
