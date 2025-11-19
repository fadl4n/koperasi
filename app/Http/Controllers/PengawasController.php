<?php

namespace App\Http\Controllers;

use App\Models\Pengawas;
use Illuminate\Http\Request;

class PengawasController extends Controller
{
    public function index(Request $request)
    {
       $search = $request->input('search');

    $pengawas = Pengawas::orderBy('status', 'desc')
        ->orderBy('nama', 'asc')
        ->when($search, function ($query) use ($search) {
            $query->where('nama', 'like', "%{$search}%");
        })
        ->get();
        return view('admin.pengawas.index', compact('pengawas'));
    }

    public function create()
    {
        return view('admin.pengawas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required', 'umur' => 'required|integer',
            'jenis_kelamin' => 'required', 'pekerjaan' => 'required',
            'tempat_tinggal' => 'required', 'jabatan' => 'required',
            'tanggal_dipilih' => 'required|date', 'status' => 'required|integer',
            'tanggal_berhenti' => 'nullable|date',
            'sebab' => 'nullable|string',
        ]);

        Pengawas::create($request->all());
        return redirect()->route('pengawas.index')->with('success', 'Data pengawas berhasil ditambahkan.');
    }

    public function edit(Pengawas $pengawas)
    {
        return view('admin.pengawas.edit', compact('pengawas'));
    }

    public function update(Request $request, Pengawas $pengawas)
    {
        $request->validate([
            'nama' => 'required', 'umur' => 'required|integer',
            'jenis_kelamin' => 'required', 'pekerjaan' => 'required',
            'tempat_tinggal' => 'required', 'jabatan' => 'required',
            'tanggal_dipilih' => 'required|date', 'status' => 'required|integer',
            'tanggal_berhenti' => 'nullable|date',
            'sebab' => 'nullable|string',
        ]);

        $pengawas->update($request->all());
        return redirect()->route('pengawas.index')->with('success', 'Data pengawas berhasil diupdate.');
    }

    public function destroy(Pengawas $pengawas)
    {
        $pengawas->delete();
        return back()->with('success', 'Data pengawas berhasil dihapus.');
    }
     public function detail($id)
{
    $pengawas = Pengawas::findOrFail($id);

    if ($pengawas->status != 0) {
        return redirect()->route('pengawas.index')->with('error', 'Data pengawas tidak aktif.');
    }

    return view('admin.pengawas.detail', compact('pengawas'));
}

}
