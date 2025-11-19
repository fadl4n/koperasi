<?php

// app/Http/Controllers/SaranPengurusController.php

namespace App\Http\Controllers;

use App\Models\SaranPengawas;
use App\Models\Pengawas;
use Illuminate\Http\Request;

class SaranPengawasController extends Controller
{
    public function index()
    {
        $data = SaranPengawas::with('pengawas')->latest()->get();
        return view('admin.saran_pengawas.index', compact('data'));
    }

    public function create()
    {
        $pengawas = Pengawas::all();
        return view('admin.saran_pengawas.create', compact('pengawas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pengawas' => 'required|exists:pengawas,id',
            'tanggal' => 'required|date',
            'saran' => 'required',

        ]);

        SaranPengawas::create($request->all());
        return redirect()->route('saran_pengawas.index')->with('success', 'Data berhasil disimpan');
    }

    public function edit(SaranPengawas $saran_pengawas)
    {
        $pengawas = Pengawas::all();
        return view('admin.saran_pengawas.edit', compact('saran_pengawas', 'pengawas'));
    }

    public function update(Request $request, SaranPengawas $saran_pengawas)
    {
        $request->validate([
            'id_pengawas' => 'required|exists:pengawas,id',
            'tanggal' => 'required|date',
            'saran' => 'required',
            'status' => 'required|in:0,1,2',
        ]);

        $saran_pengawas->update($request->all());
        return redirect()->route('saran_pengawas.index')->with('success', 'Data berhasil diperbarui');
    }

   public function destroy($id)
{
    $item = SaranPengawas::findOrFail($id);
    $item->delete();

    return redirect()->route('saran_pengawas.index')
        ->with('success', 'Data berhasil dihapus!');
}

}
