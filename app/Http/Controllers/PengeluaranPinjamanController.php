<?php
namespace App\Http\Controllers;

use App\Models\Pengeluaran;
use App\Models\Pemasukan;
use App\Models\Anggota;
use Illuminate\Http\Request;

class PengeluaranPinjamanController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $pengeluarans = Pengeluaran::with('anggota')
        ->where('tipe', 0)
        ->when($search, function ($query) use ($search) {
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        })
        ->get();

    return view('admin.pengeluaran.pinjaman.index', compact('pengeluarans'));
}


    public function create()
    {
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.pengeluaran.pinjaman.create', compact('anggotas'));
    }

  public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'id_anggota' => 'required|exists:anggotas,id',
        'jumlah' => 'required|numeric',
        'lama_pinjaman' => 'required|integer|min:1|max:60' // tambah validasi lama pinjaman
    ]);

    $anggota = Anggota::findOrFail($request->id_anggota);
    $jumlah = $request->jumlah;
    $lamaPinjaman = $request->lama_pinjaman;

    // ✅ Cek pinjaman sebelumnya yang belum lunas
    $belumLunas = Pemasukan::where('id_anggota', $request->id_anggota)
                    ->where('status', 0)
                    ->exists();

    if ($belumLunas) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['msg' => 'Anggota ini masih memiliki angsuran pinjaman yang belum lunas.']);
    }

    // Simpan ke pengeluaran
    $pengeluaran = Pengeluaran::create([
        'tanggal' => $request->tanggal,
        'id_anggota' => $request->id_anggota,
        'alamat' => $anggota->alamat,
        'jumlah' => $jumlah,
        'tipe' => 0
    ]);

    // Hitung angsuran pokok per bulan
    $angsuranPokok = ceil(($jumlah / $lamaPinjaman) / 1000) * 1000;

    // Hitung bunga sesuai lama pinjaman (24% per tahun)
    $bungaPerTahun = 0.24;
    $bungaTotal = $jumlah * ($bungaPerTahun * ($lamaPinjaman / 12));
    $bungaPerBulan = ceil(($bungaTotal / $lamaPinjaman) / 1000) * 1000;

    // Simpan pemasukan sesuai lama pinjaman
    for ($i = 1; $i <= $lamaPinjaman; $i++) {
        Pemasukan::create([
            'tanggal' => \Carbon\Carbon::parse($request->tanggal)->addMonths($i), // mulai 1 bulan setelah pengeluaran
            'id_anggota' => $request->id_anggota,
            'angsuran_pokok' => $angsuranPokok,
            'bunga' => $bungaPerBulan,
            'angsuran_awal' => $angsuranPokok,
            'bunga_awal' => $bungaPerBulan,
            'jumlah' => $angsuranPokok + $bungaPerBulan,
            'jumlah_awal' => $angsuranPokok + $bungaPerBulan,
            'tipe' => 0,
            'id_pengeluaran' => $pengeluaran->id,
            'status' => 0
        ]);
    }

    return redirect()->route('pengeluaran_pinjaman.index')
        ->with('success', 'Pengeluaran dan pemasukan berhasil ditambahkan.');
}





    public function edit($id)
    {
        $pengeluaran = Pengeluaran::findOrFail($id);
        $anggotas = Anggota::where('status', 0)->get();
        return view('admin.pengeluaran.pinjaman.edit', compact('pengeluaran', 'anggotas'));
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

    // 🔍 Cek apakah masih ada angsuran pinjaman yang belum lunas selain dari pinjaman ini
    $belumLunas = Pemasukan::where('id_anggota', $request->id_anggota)
                    ->where('id_pengeluaran', '!=', $pengeluaran->id)
                    ->where('status', 0)
                    ->exists();

    if ($belumLunas) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['msg' => 'Anggota ini masih memiliki angsuran pinjaman lain yang belum lunas.']);
    }

    // Simpan tanggal lama untuk hapus data pemasukan terkait
    $tanggalLama = $pengeluaran->tanggal;
    $anggotaLama = $pengeluaran->id_anggota;

    // Update data pengeluaran
    $pengeluaran->update([
        'tanggal' => $request->tanggal,
        'id_anggota' => $request->id_anggota,
        'alamat' => $anggota->alamat,
        'jumlah' => $request->jumlah
    ]);


   Pemasukan::where('id_pengeluaran', $pengeluaran->id)
        ->where('id_anggota', $request->id_anggota)
        ->delete();

    // Hitung angsuran pokok & bunga proporsional
    $lamaPinjaman = $request->lama_pinjaman;
    $angsuranPokok = ceil(($request->jumlah / $lamaPinjaman) / 1000) * 1000;

    $bungaPerTahun = 0.24;
    $bungaTotal = $request->jumlah * ($bungaPerTahun * ($lamaPinjaman / 12));
    $bungaPerBulan = ceil(($bungaTotal / $lamaPinjaman) / 1000) * 1000;

    // Tambahkan ulang pemasukan pinjaman sesuai lama pinjaman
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
            'tipe' => 0,
            'status' => 0
        ]);
    }

    return redirect()->route('pengeluaran_pinjaman.index')
        ->with('success', 'Pengeluaran dan pemasukan berhasil diperbarui.');
}


   public function destroy($id)
{
    $pengeluaran = Pengeluaran::findOrFail($id);

    // Hapus juga semua pemasukan terkait pinjaman ini
    Pemasukan::where('id_anggota', $pengeluaran->id_anggota)
        ->where('tanggal', '>=', $pengeluaran->tanggal)
        ->where('tipe', 0)
        ->delete();

    // Hapus pengeluaran
    $pengeluaran->delete();

    return redirect()->route('pengeluaran_pinjaman.index')->with('success', 'Pengeluaran dan pemasukan terkait berhasil dihapus.');
}

}
