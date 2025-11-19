<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SimpananController extends Controller
{
           // INDEX → Rekap simpanan per anggota
    public function index(Request $request)
    {
        $search = $request->search;

        $rekap = Simpanan::with('anggota')
            ->selectRaw('id_anggota, SUM(jumlah) as total_simpanan')
            ->groupBy('id_anggota')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('anggota', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->get();

        return view('admin.simpanan.index', compact('rekap'));
    }

    // DETAIL → Transaksi simpanan per anggota
    public function detail($id_anggota, Request $request)
    {
        $search = $request->search;

        $anggota = Anggota::findOrFail($id_anggota);

        $simpanans = Simpanan::with('anggota')
            ->where('id_anggota', $id_anggota) // penting → filter berdasarkan anggota
            ->when($search, function ($query) use ($search) {
                $query->where('tanggal', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('admin.simpanan.detail', compact('simpanans', 'anggota'));
    }

    public function create()
    {
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.simpanan.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'id_anggota' => 'required|exists:anggotas,id',
            'jumlah' => 'required|numeric|min:1',
            'status' => 'required',
            'bukti_pembayaran' => 'required'
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

       Simpanan::create([
    'tanggal' => $request->tanggal,
    'id_anggota' => $request->id_anggota,
    'jumlah' => $request->jumlah,
    'status' => $request->status,
    'bukti_pembayaran' => $buktiPath,
]);


        return redirect()->route('simpanan.index')->with('success', 'Data simpanan berhasil ditambahkan.');
    }

    public function edit(Simpanan $simpanan)
    {
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.simpanan.edit', compact('simpanan', 'anggotas'));
    }

    public function update(Request $request, Simpanan $simpanan)
{
    $request->validate([
        'tanggal' => 'required|date',
        'id_anggota' => 'required|exists:anggotas,id',
        'jumlah' => 'required|numeric|min:1',
        'status' => 'required',
        'bukti_pembayaran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Optional file upload
    ]);

    $data = $request->only(['tanggal', 'id_anggota', 'jumlah', 'status']);

    if ($request->hasFile('bukti_pembayaran')) {
        // Hapus bukti lama jika ada
        if ($simpanan->bukti_pembayaran && Storage::disk('public')->exists($simpanan->bukti_pembayaran)) {
            Storage::disk('public')->delete($simpanan->bukti_pembayaran);
        }

        // Upload baru
        $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
    }

    $simpanan->update($data);

    return redirect()->route('simpanan.index')->with('success', 'Data simpanan berhasil diperbarui.');
}


    public function destroy(Simpanan $simpanan)
    {
        $simpanan->delete();
        return redirect()->route('simpanan.index')->with('success', 'Data simpanan berhasil dihapus.');
    }
}
