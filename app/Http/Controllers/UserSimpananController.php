<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserSimpananController extends Controller
{
    public function index()
    {
        $simpanans = Simpanan::where('id_anggota', Auth::user()->id_anggota)
            ->latest()
            ->get();

        return view('user.simpanan.index', compact('simpanans'));
    }

    public function create()
    {
        return view('user.simpanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
    'tanggal' => 'required|date',
    'jumlah' => 'required|numeric|min:1',
    'status' => 'required|in:0,1,2',
    'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
]);

$buktiPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

Simpanan::create([
    'id_anggota' => Auth::user()->id_anggota,
    'tanggal' => $request->tanggal,
    'jumlah' => $request->jumlah,
    'status' => $request->status,
    'bukti_pembayaran' => $buktiPath, // pastikan kolom ini ada di DB
]);

        return redirect()->route('simpanan-user.index')->with('success', 'Simpanan berhasil ditambahkan.');
    }
    public function pembayaran(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'jumlah' => 'required|numeric|min:1',
        'status' => 'required|in:0,1,2',
    ]);

    return view('user.simpanan.pembayaran', [
        'tanggal' => $request->tanggal,
        'jumlah' => $request->jumlah,
        'status' => $request->status,
    ]);
}


}
