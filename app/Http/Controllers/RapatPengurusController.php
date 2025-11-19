<?php
namespace App\Http\Controllers;

use App\Models\RapatPengurus;
use App\Models\Pengurus;
use Illuminate\Http\Request;

class RapatPengurusController extends Controller
{
    public function index()
    {
        $rapats = RapatPengurus::latest()->get();
        return view('admin.rapat_pengurus.index', compact('rapats'));
    }

    public function create()
    {
        $jumlah_pengurus = Pengurus::where('status', 1)->count();
        return view('admin.rapat_pengurus.create', compact('jumlah_pengurus'));
    }

    public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'tempat_rapat' => 'required|string',
        'jenis_rapat' => 'required|string',
        'jumlah_pengurus_hadir' => 'required|integer',
        'pimpinan_rapat' => 'required|string',
        'acara_rapat' => 'required|string',
        'keputusan' => 'required|string',
    ]);

    $jumlah_pengurus = Pengurus::where('status', 1)->count();

    if ($request->jumlah_pengurus_hadir > $jumlah_pengurus) {
        return back()->withErrors(['jumlah_pengurus_hadir' => 'Jumlah hadir tidak boleh melebihi jumlah pengurus aktif.'])->withInput();
    }

    RapatPengurus::create([
        'tanggal' => $request->tanggal,
        'tempat_rapat' => $request->tempat_rapat,
        'jenis_rapat' => $request->jenis_rapat,
        'jumlah' => $jumlah_pengurus,
        'jumlah_pengurus_hadir' => $request->jumlah_pengurus_hadir,
        'pimpinan_rapat' => $request->pimpinan_rapat,
        'acara_rapat' => $request->acara_rapat,
        'keputusan' => $request->keputusan,
    ]);

    return redirect()->route('rapat_pengurus.index')->with('success', 'Data rapat berhasil ditambahkan.');
}

    public function edit($id)
    {
        $rapat = RapatPengurus::findOrFail($id);
        $jumlah_pengurus = Pengurus::where('status', 1)->count();
        return view('admin.rapat_pengurus.edit', compact('rapat', 'jumlah_pengurus'));
    }


public function update(Request $request, $id)
{
    $request->validate([
        'tanggal' => 'required|date',
        'tempat_rapat' => 'required|string',
        'jenis_rapat' => 'required|string',
        'jumlah_pengurus_hadir' => 'required|integer',
        'pimpinan_rapat' => 'required|string',
        'acara_rapat' => 'required|string',
        'keputusan' => 'required|string',
    ]);

    $jumlah_pengurus = Pengurus::where('status', 1)->count();

    if ($request->jumlah_pengurus_hadir > $jumlah_pengurus) {
        return back()->withErrors(['jumlah_pengurus_hadir' => 'Jumlah hadir tidak boleh melebihi jumlah pengurus aktif.'])->withInput();
    }

    $rapat = RapatPengurus::findOrFail($id);

    $rapat->update([
        'tanggal' => $request->tanggal,
        'tempat_rapat' => $request->tempat_rapat,
        'jenis_rapat' => $request->jenis_rapat,
        'jumlah' => $jumlah_pengurus,
        'jumlah_pengurus_hadir' => $request->jumlah_pengurus_hadir,
        'pimpinan_rapat' => $request->pimpinan_rapat,
        'acara_rapat' => $request->acara_rapat,
        'keputusan' => $request->keputusan,
    ]);

    return redirect()->route('rapat_pengurus.index')->with('success', 'Data rapat berhasil diperbarui.');
}

    public function destroy($id)
    {
        $rapat = RapatPengurus::findOrFail($id);
        $rapat->delete();

        return redirect()->route('rapat_pengurus.index')->with('success', 'Data rapat berhasil dihapus.');
    }
}
