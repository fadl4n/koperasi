<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaranPejabat;

class SaranPejabatController extends Controller
{
    public function index()
    {
        $sarans = SaranPejabat::all();
        return view('admin.saran_pejabat.index', compact('sarans'));
    }

    public function create()
    {
        return view('admin.saran_pejabat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required|string|max:100',
            'saran' => 'required|string',
            'alamat' => 'required|string',
            'jabatan' => 'required|string|max:100',
        ]);

        SaranPejabat::create($request->all());

        return redirect()->route('saran_pejabat.index')->with('success', 'Saran berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $saran = SaranPejabat::findOrFail($id);
        return view('admin.saran_pejabat.edit', compact('saran'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'nama' => 'required|string|max:100',
            'saran' => 'required|string',
            'alamat' => 'required|string',
            'jabatan' => 'required|string|max:100',
        ]);

        $saran = SaranPejabat::findOrFail($id);
        $saran->update($request->all());

        return redirect()->route('saran_pejabat.index')->with('success', 'Saran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $saran = SaranPejabat::findOrFail($id);
        $saran->delete();

        return redirect()->route('saran_pejabat.index')->with('success', 'Saran berhasil dihapus.');
    }
}
