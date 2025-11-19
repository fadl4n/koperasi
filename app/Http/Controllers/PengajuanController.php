<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        // Admin melihat semua pengajuan
        $pengajuans = Pengajuan::with('anggota')->latest()->get();
        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function edit($id)
    {
        $pengajuan = Pengajuan::with('anggota')->findOrFail($id);
        return view('admin.pengajuan.edit', compact('pengajuan'));
    }

   public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:0,1,2',
        'tanggapan' => 'nullable|string',
    ]);

    $pengajuan = Pengajuan::findOrFail($id);
    $pengajuan->status = $request->status;
    $pengajuan->tanggapan = $request->tanggapan;
    $pengajuan->save();

    return redirect()
        ->route('admin.pengajuan.index')
        ->with('success', 'Pengajuan berhasil diperbarui.');
}

}
