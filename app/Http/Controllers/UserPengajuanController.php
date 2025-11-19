<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemasukan;

class UserPengajuanController extends Controller
{
    /**
     * Menampilkan semua data pengajuan milik user login.
     */
    public function index()
    {
        $idAnggota = Auth::user()->id_anggota;
        $pengajuans = Pengajuan::with('anggota')
            ->where('id_anggota', $idAnggota)
            ->latest()
            ->get();

        return view('user.pengajuan.index', compact('pengajuans'));
    }

    /**
     * Form tambah pengajuan.
     */
   public function create()
{
    // Cek apakah user punya pembayaran tertunda di Pemasukan
    $punyaTunggakan = Pemasukan::where('id_anggota', Auth::user()->id_anggota)
        ->where('status', 0)
        ->exists();

    if ($punyaTunggakan) {
        return redirect()->route('pengajuan.index')
            ->with('error', 'Anda masih memiliki pembayaran yang belum lunas. Tidak bisa membuat pengajuan baru.');
    }

    return view('user.pengajuan.create');
}

public function store(Request $request)
{
    // Cek ulang di store() untuk keamanan
    $punyaTunggakan = Pemasukan::where('id_anggota', Auth::user()->id_anggota)
        ->where('status', 0)
        ->exists();

    if ($punyaTunggakan) {
        return redirect()->route('pengajuan.index')
            ->with('error', 'Anda masih memiliki pembayaran yang belum lunas. Tidak bisa membuat pengajuan baru.');
    }

    $request->validate([
        'jumlah' => 'required|numeric|min:0',
        'tanggal' => 'required|date',
        'status' => 'required|integer|in:0,1,2',
        'alasan' => 'required|string',
        'lama_pinjaman' => 'required|numeric|min:0',
        'tanggapan' => 'nullable|string',
    ]);

    Pengajuan::create([
        'id_anggota' => Auth::user()->id_anggota,
        'jumlah' => $request->jumlah,
        'tanggal' => $request->tanggal,
        'status' => $request->status,
        'alasan' => $request->alasan,
        'lama_pinjaman' => $request->lama_pinjaman,
        'tanggapan' => $request->tanggapan,
    ]);

    return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil ditambahkan.');
}

    /**
     * Detail pengajuan.
     */
    public function show($id)
    {
        $pengajuan = Pengajuan::where('id', $id)
            ->where('id_anggota', Auth::user()->id_anggota)
            ->firstOrFail();

        return view('user.pengajuan.show', compact('pengajuan'));
    }

    /**
     * Form edit pengajuan.
     */
    public function edit($id)
    {
        $pengajuan = Pengajuan::where('id', $id)
            ->where('id_anggota', Auth::user()->id_anggota)
            ->firstOrFail();
         // Cegah edit jika status 1 atau 2
        if (in_array($pengajuan->status, [1, 2])) {
            return redirect()->route('pengajuan.index')->with('error', 'Pengajuan ini tidak bisa diedit.');
        }


        return view('user.pengajuan.edit', compact('pengajuan'));
    }

    /**
     * Update data.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'status' => 'required|integer|in:0,1,2',
            'tanggapan' => 'nullable|string',
            'alasan' => 'required|string',
            'lama_pinjaman' => 'required|numeric|min:0',
        ]);

        $pengajuan = Pengajuan::where('id', $id)
            ->where('id_anggota', Auth::user()->id_anggota)
            ->firstOrFail();

        $pengajuan->update([
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'status' => $pengajuan->status,
              'alasan' => 'required|string',
        'lama_pinjaman' => 'required|numeric|min:0',
            'tanggapan' => $pengajuan->tanggapan,
        ]);

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil diperbarui.');
    }

    /**
     * Hapus data.
     */
    public function destroy($id)
    {
        $pengajuan = Pengajuan::where('id', $id)
            ->where('id_anggota', Auth::user()->id_anggota)
            ->firstOrFail();

        $pengajuan->delete();

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil dihapus.');
    }
}
