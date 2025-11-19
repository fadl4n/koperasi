<?php
namespace App\Http\Controllers;

use App\Models\SaranAnggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaranController extends Controller
{
    public function index()
    {
        $sarans = SaranAnggota::where('id_anggota', Auth::user()->id_anggota)->latest()->get();
        return view('user.saran.index', compact('sarans'));
    }

    public function create()
    {
        return view('user.saran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'saran'   => 'required|string',
        ]);

        SaranAnggota::create([
            'id_anggota' => Auth::user()->id_anggota,
            'tanggal'    => $request->tanggal,
            'saran'      => $request->saran,
            'status'     => 0,
        ]);

        return redirect()->route('saran.index')->with('success', 'SaranAnggota berhasil dikirim.');
    }

    public function show(SaranAnggota $saran)
    {
        // Opsional, bisa dipakai untuk detail
        return view('user.saran.show', compact('saran'));
    }

    public function edit(SaranAnggota $saran)
    {
        // Hanya anggota yang bisa edit saran miliknya sendiri
        if ($saran->id_anggota != Auth::user()->id_anggota) {
            abort(403);
        }

        return view('user.saran.edit', compact('saran'));
    }

    public function update(Request $request, SaranAnggota $saran)
    {
        if ($saran->id_anggota != Auth::user()->id_anggota) {
            abort(403);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'saran'   => 'required|string',
        ]);

        $saran->update([
            'tanggal' => $request->tanggal,
            'saran'   => $request->saran,
        ]);

        return redirect()->route('saran.index')->with('success', 'SaranAnggota berhasil diperbarui.');
    }

    public function destroy(SaranAnggota $saran)
    {
        if ($saran->id_anggota != Auth::user()->id_anggota) {
            abort(403);
        }

        $saran->delete();

        return redirect()->route('saran.index')->with('success', 'SaranAnggota berhasil dihapus.');
    }
}

