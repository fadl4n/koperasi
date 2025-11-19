<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\Pemasukan;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PengeluaranBansosController extends Controller
{
   public function index(Request $request)
{
    $search = $request->search;

    $pengeluarans = Pengeluaran::with('anggota')
        ->where('tipe', 1)
        ->when($search, function ($query) use ($search) {
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        })
        ->get();

    return view('admin.pengeluaran.bansos.index', compact('pengeluarans'));
}


    public function create()
    {
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.pengeluaran.bansos.create', compact('anggotas'));
    }


    public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'id_anggota' => 'required|exists:anggotas,id',
        'jumlah' => 'required|numeric',
        'lama_pinjaman' => 'required|integer|min:1|max:60'
    ]);

    $anggota = Anggota::findOrFail($request->id_anggota);
    $jumlah = $request->jumlah;
    $lamaPinjaman = $request->lama_pinjaman;

    // ✅ Cek apakah masih ada pinjaman belum lunas
    $belumLunas = Pemasukan::where('id_anggota', $request->id_anggota)
        ->where('status', 0)
        ->exists();

    if ($belumLunas) {
        return back()->withInput()->withErrors(['msg' => 'Anggota ini masih memiliki pinjaman yang belum lunas.']);
    }

    // Simpan pengeluaran
    $pengeluaran = Pengeluaran::create([
        'tanggal' => $request->tanggal,
        'id_anggota' => $request->id_anggota,
        'alamat' => $anggota->alamat,
        'jumlah' => $jumlah,
        'lama_pinjaman' => $lamaPinjaman,
        'tipe' => 1
    ]);

    // Hitung angsuran pokok
    $angsuranPokok = ceil(($jumlah / $lamaPinjaman) / 1000) * 1000;

    // Hitung bunga per bulan (24% setahun, disesuaikan dengan lama pinjaman)
    $totalBungaPersen = 0.24 * ($lamaPinjaman / 12);
    $bungaPerBulan = ceil((($jumlah * $totalBungaPersen) / $lamaPinjaman) / 1000) * 1000;

    // Simpan pemasukan sesuai lama pinjaman
    for ($i = 1; $i <= $lamaPinjaman; $i++) {
        Pemasukan::create([
            'tanggal' => \Carbon\Carbon::parse($request->tanggal)->addMonths($i), // mulai bulan berikutnya
            'id_anggota' => $request->id_anggota,
            'id_pengeluaran' => $pengeluaran->id,
            'angsuran_pokok' => $angsuranPokok,
            'bunga' => $bungaPerBulan,
            'angsuran_awal' => $angsuranPokok,
            'bunga_awal' => $bungaPerBulan,
            'jumlah' => $angsuranPokok + $bungaPerBulan,
            'jumlah_awal' => $angsuranPokok + $bungaPerBulan,
            'tipe' => 1,
            'status' => 0
        ]);
    }

    return redirect()->route('pengeluaran_bansos.index')->with('success', 'Pengeluaran dan pemasukan berhasil ditambahkan.');
}

   public function edit($id)
{
    $pengeluaran = Pengeluaran::findOrFail($id);
    $anggotas = Anggota::where('status', 0)->get();
    return view('admin.pengeluaran.bansos.edit', compact('pengeluaran', 'anggotas'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'tanggal' => 'required|date',
        'id_anggota' => 'required|exists:anggotas,id',
        'jumlah' => 'required|numeric',
        'lama_pinjaman' => 'required|integer|min:1|max:60'
    ]);

    $pengeluaran = Pengeluaran::findOrFail($id);
    $anggota = Anggota::findOrFail($request->id_anggota);
    $lamaPinjaman = $request->lama_pinjaman;

    // Simpan data lama
    $tanggalLama = $pengeluaran->tanggal;
    $anggotaLama = $pengeluaran->id_anggota;

    // ✅ Cek pinjaman belum lunas selain milik pengeluaran ini
    $belumLunas = Pemasukan::where('id_anggota', $request->id_anggota)
        ->where('status', 0)
        ->where(function ($query) use ($anggotaLama, $tanggalLama) {
            $query->where('id_anggota', '!=', $anggotaLama)
                ->orWhere('tanggal', '<', $tanggalLama);
        })
        ->where('tipe', 1)
        ->exists();

    if ($belumLunas) {
        return back()->withInput()
            ->withErrors(['msg' => 'Anggota ini masih memiliki angsuran P3KUM yang belum lunas.']);
    }

    // Update pengeluaran
    $pengeluaran->update([
        'tanggal' => $request->tanggal,
        'id_anggota' => $request->id_anggota,
        'alamat' => $anggota->alamat,
        'jumlah' => $request->jumlah,
        'lama_pinjaman' => $lamaPinjaman
    ]);

    // Hapus pemasukan lama terkait pengeluaran ini
    Pemasukan::where('id_pengeluaran', $pengeluaran->id)->delete();

    // Hitung ulang angsuran & bunga
    $angsuranPokok = ceil(($request->jumlah / $lamaPinjaman) / 1000) * 1000;
    $totalBungaPersen = 0.24 * ($lamaPinjaman / 12);
    $bungaPerBulan = ceil((($request->jumlah * $totalBungaPersen) / $lamaPinjaman) / 1000) * 1000;

    // Tambah pemasukan baru sesuai lama pinjaman
    for ($i = 1; $i <= $lamaPinjaman; $i++) {
        Pemasukan::create([
            'tanggal' => \Carbon\Carbon::parse($request->tanggal)->addMonths($i),
            'id_anggota' => $request->id_anggota,
            'id_pengeluaran' => $pengeluaran->id,
            'angsuran_pokok' => $angsuranPokok,
            'bunga' => $bungaPerBulan,
            'angsuran_awal' => $angsuranPokok,
            'bunga_awal' => $bungaPerBulan,
            'jumlah' => $angsuranPokok + $bungaPerBulan,
            'jumlah_awal' => $angsuranPokok + $bungaPerBulan,
            'tipe' => 1,
            'status' => 0
        ]);
    }

    return redirect()->route('pengeluaran_bansos.index')->with('success', 'Pengeluaran dan pemasukan berhasil diperbarui.');
}


    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        // Hapus pemasukan terkait
        Pemasukan::where('id_anggota', $pengeluaran->id_anggota)
            ->where('tanggal', '>=', $pengeluaran->tanggal)
            ->where('tipe', 1)
            ->delete();

        // Hapus pengeluaran
        $pengeluaran->delete();

        return redirect()->route('pengeluaran_bansos.index')->with('success', 'Pengeluaran dan pemasukan terkait berhasil dihapus.');
    }
}
