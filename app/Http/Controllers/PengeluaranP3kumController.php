<?php

namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\Pemasukan;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PengeluaranP3kumController extends Controller
{
   public function index(Request $request)
{
    $search = $request->search;

    $pengeluarans = Pengeluaran::with('anggota')
        ->where('tipe', 2)
        ->when($search, function ($query) use ($search) {
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        })
        ->get();

    return view('admin.pengeluaran.p3kum.index', compact('pengeluarans'));
}


    public function create()
    {
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.pengeluaran.p3kum.create', compact('anggotas'));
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
            return redirect()->back()
                ->withInput()
                ->withErrors(['msg' => 'Anggota ini masih memiliki angsuran  yang belum lunas.']);
        }

        // Simpan ke pengeluaran
        $pengeluaran = Pengeluaran::create([
            'tanggal' => $request->tanggal,
            'id_anggota' => $request->id_anggota,
            'alamat' => $anggota->alamat,
            'jumlah' => $jumlah,
            'tipe' => 2
        ]);

        // Hitung angsuran pokok
        $angsuranPokok = ceil(($jumlah / $lamaPinjaman) / 1000) * 1000;

        // Hitung bunga (24% per tahun)
        $bungaPerTahun = 0.24;
        $bungaTotal = $jumlah * ($bungaPerTahun * ($lamaPinjaman / 12));
        $bungaPerBulan = ceil(($bungaTotal / $lamaPinjaman) / 1000) * 1000;

        // Simpan pemasukan sesuai lama pinjaman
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
                'tipe' => 2,
                'status' => 0
            ]);
        }

        return redirect()->route('pengeluaran_p3kum.index')
            ->with('success', 'Pengeluaran dan pemasukan berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.pengeluaran.p3kum.edit', compact('pengeluaran', 'anggotas'));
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

    // ✅ Cek apakah masih ada pinjaman belum lunas selain yang ini
    $belumLunas = Pemasukan::where('id_anggota', $request->id_anggota)
                    ->where('status', 0)
                    ->where('id_pengeluaran', '!=', $pengeluaran->id)
                    ->exists();

    if ($belumLunas) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['msg' => 'Anggota ini masih memiliki angsuran P3KUM yang belum lunas.']);
    }

    // Update pengeluaran
    $pengeluaran->update([
        'tanggal' => $request->tanggal,
        'id_anggota' => $request->id_anggota,
        'alamat' => $anggota->alamat,
        'jumlah' => $request->jumlah
    ]);

    // Hapus pemasukan lama hanya yang terkait pinjaman ini
    Pemasukan::where('id_pengeluaran', $pengeluaran->id)->delete();

    // Hitung angsuran pokok
    $angsuranPokok = ceil(($request->jumlah / $lamaPinjaman) / 1000) * 1000;

    // Hitung bunga (24% per tahun)
    $bungaPerTahun = 0.24;
    $bungaTotal = $request->jumlah * ($bungaPerTahun * ($lamaPinjaman / 12));
    $bungaPerBulan = ceil(($bungaTotal / $lamaPinjaman) / 1000) * 1000;

    // Simpan pemasukan baru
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
            'tipe' => 2,
            'status' => 0
        ]);
    }

    return redirect()->route('pengeluaran_p3kum.index')
        ->with('success', 'Pengeluaran dan pemasukan berhasil diperbarui.');
}


    public function destroy($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);

        // Hapus pemasukan terkait
        Pemasukan::where('id_anggota', $pengeluaran->id_anggota)
            ->where('tanggal', '>=', $pengeluaran->tanggal)
            ->where('tipe', 2)
            ->delete();

        // Hapus pengeluaran
        $pengeluaran->delete();

        return redirect()->route('pengeluaran_p3kum.index')->with('success', 'Pengeluaran dan pemasukan terkait berhasil dihapus.');
    }
}
