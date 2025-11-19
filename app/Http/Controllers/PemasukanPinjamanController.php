<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;

use App\Models\Pengeluaran;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PemasukanPinjamanController extends Controller
{
public function index(Request $request)
{
    $search = $request->search;

    // Ambil semua pemasukan pinjaman (tipe 0) beserta relasinya
    $pemasukanData = Pemasukan::where('tipe', 0)
          ->orderBy('nama', 'asc')
        ->with(['anggota', 'pengeluaran'])
        ->when($search, function ($query) use ($search) {
            $query->whereHas('anggota', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            });
        })
         ->whereHas('anggota') // pastikan ada relasi
        ->join('anggotas', 'pinjamans.id_anggota', '=', 'anggotas.id') // ✅ join agar bisa order
        ->orderBy('anggotas.nama', 'asc') // ✅ urutkan berdasarkan nama anggota
        ->select('pinjamans.*') // hindari ambil kolom dobel

        ->get()
        ->groupBy(function ($item) {
            return $item->id_anggota . '-' . $item->id_pengeluaran;
        });

    // Format datanya untuk dikirim ke view
    $anggotaList = $pemasukanData->map(function ($group) {
        $first = $group->first();

        $jumlah_pengeluaran = $first->pengeluaran->jumlah ?? 0;
        $jumlah_total = $jumlah_pengeluaran * 1.24;

        $all_lunas = $group->every(function ($p) {
            return $p->status == 1;
        });

        return [
            'anggota' => $first->anggota,
            'pengeluaran' => $first->pengeluaran,
            'id_pengeluaran' => $first->id_pengeluaran,
            'tanggal' => $first->pengeluaran->tanggal,
            'jumlah_pengeluaran' => $jumlah_pengeluaran,
            'jumlah_total' => $jumlah_total,
            'all_lunas' => $all_lunas,
        ];
    })->values();

    return view('admin.pemasukan.pinjaman.index', compact('anggotaList'));
}


 public function detail($anggotaId, $pengeluaranId)
{
    $pemasukans = Pemasukan::where('tipe', 0)
        ->where('id_anggota', $anggotaId)
        ->where('id_pengeluaran', $pengeluaranId)
        ->with('anggota', 'pengeluaran')
        ->get();
         $namaAnggota = $pemasukans->isNotEmpty() ? $pemasukans->first()->anggota->nama : null;
    return view('admin.pemasukan.pinjaman.detail', compact('pemasukans','namaAnggota'));
}




    public function create()
    {
        $anggotas = Anggota::all();
        return view('admin.pemasukan.pinjaman.create', compact('anggotas'));
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'tanggal' => 'required|date',
    //         'id_anggota' => 'required|exists:anggotas,id',
    //         'angsuran_pokok' => 'required|numeric',
    //         'bunga' => 'required|numeric',
    //         'status' => 'nullable|integer',
    //         'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    //     ]);

        // $buktiPath = null;
        // if ($request->hasFile('bukti_pembayaran')) {
        //     $buktiPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        // }

    //     Pemasukan::create([
    //         'tanggal' => $request->tanggal,
    //         'id_anggota' => $request->id_anggota,
    //         'angsuran_pokok' => $request->angsuran_pokok,
    //         'bunga' => $request->bunga,
    //         'jumlah' => $request->angsuran_pokok + $request->bunga,
    //         'status' => $request->status ?? 0,
    //         'bukti_pembayaran' => $buktiPath,
    //         'tipe' => 0,
    //     ]);

    //     return redirect()->route('pemasukan_pinjaman.index')->with('success', 'Data berhasil ditambahkan');
    // }

 public function edit(Pemasukan $pemasukan_pinjaman)
{
    // Cek apakah ada pembayaran sebelumnya yang belum lunas
    $previousPemasukan = Pemasukan::where('id_anggota', $pemasukan_pinjaman->id_anggota)
        ->where('id_pengeluaran', $pemasukan_pinjaman->id_pengeluaran)
        ->where('tanggal', '<', $pemasukan_pinjaman->tanggal)
        ->where('status', 0) // belum bayar
        ->orderBy('tanggal', 'desc')
        ->first();

    if ($previousPemasukan) {
        // Redirect ke detail dengan session error
        return redirect()->route('pemasukan_pinjaman.detail', [
            'anggotaId' => $pemasukan_pinjaman->id_anggota,
            'pengeluaranId' => $pemasukan_pinjaman->id_pengeluaran,
        ])->with('error', 'Pembayaran bulan sebelumnya (bulan ' . date('m', strtotime($previousPemasukan->tanggal)) . ') belum selesai. Tidak bisa mengedit pembayaran ini.');
    }

    // Jika tidak ada masalah, tampilkan halaman edit
    $anggotas = Anggota::all();
    return view('admin.pemasukan.pinjaman.edit', [
        'pemasukan' => $pemasukan_pinjaman,
        'anggotas' => $anggotas,
    ]);
}

public function update(Request $request, $id)
{
    $pemasukan = Pemasukan::findOrFail($id);

    // Validasi input
    $request->validate([
        'tanggal' => 'required|date',
        'id_anggota' => 'required',
        'angsuran_pokok' => 'required|numeric',
        'bunga' => 'required|numeric',
        'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $angsuranPokok = ceil($request->angsuran_pokok);
    $bunga = ceil($request->bunga);
    $totalBayar = $angsuranPokok + $bunga;
    $totalTagihan = $pemasukan->jumlah_awal;
    


    // === Validasi cicilan terakhir ===
    $lastPemasukan = Pemasukan::where('id_anggota', $request->id_anggota)
        ->where('id_pengeluaran', $pemasukan->id_pengeluaran)
        ->orderBy('tanggal', 'desc')
        ->first();

    if ($lastPemasukan && $lastPemasukan->id == $pemasukan->id) {
        if ($angsuranPokok != $pemasukan->angsuran_awal) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['angsuran_awal' => 'Angsuran pokok cicilan terakhir harus sama dengan jumlah tagihan.']);
        }

        if ($bunga != $pemasukan->bunga_awal) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['bunga_awal' => 'Bunga cicilan terakhir harus sama dengan jumlah tagihan.']);
        }
    }

    // Upload bukti pembayaran
    if ($request->hasFile('bukti_pembayaran')) {
        $file = $request->file('bukti_pembayaran');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('bukti_pembayaran', $namaFile, 'public');

        if ($pemasukan->bukti_pembayaran) {
            Storage::disk('public')->delete($pemasukan->bukti_pembayaran);
        }

        $pemasukan->bukti_pembayaran = $path;
    }

    // Hitung selisih pembayaran
    $selisih = $totalBayar - $totalTagihan;

    // Reset semua pemasukan berikutnya
    $pemasukanBerikutnyaList = Pemasukan::where('id_anggota', $request->id_anggota)
        ->where('tanggal', '>', $request->tanggal)
        ->orderBy('tanggal', 'asc')
        ->get();

    foreach ($pemasukanBerikutnyaList as $pemasukanReset) {
        $pemasukanReset->angsuran_awal = $pemasukanReset->angsuran_pokok;
        $pemasukanReset->bunga_awal = $pemasukanReset->bunga;
        $pemasukanReset->jumlah = $pemasukanReset->angsuran_awal + $pemasukanReset->bunga_awal;
        $pemasukanReset->jumlah_awal = $pemasukanReset->jumlah;
        $pemasukanReset->status = 0;
        $pemasukanReset->save();
    }

    // Update data sekarang
    $pemasukan->tanggal = $request->tanggal;
    $pemasukan->id_anggota = $request->id_anggota;
    $pemasukan->angsuran_pokok = $angsuranPokok;
    $pemasukan->bunga = $bunga;
    $pemasukan->sisa_pembayaran = $totalTagihan - $totalBayar;
    $pemasukan->status = ($pemasukan->bukti_pembayaran || $pemasukan->jumlah_awal == 0) ? 1 : 0;
    $pemasukan->save();


    // Jika KURANG bayar
    if ($selisih < 0) {
        $sisaKurang = abs($selisih);
        foreach ($pemasukanBerikutnyaList as $pemasukanBerikutnya) {
            $pemasukanBerikutnya->angsuran_awal += $sisaKurang;
            $pemasukanBerikutnya->jumlah = $pemasukanBerikutnya->angsuran_awal + $pemasukanBerikutnya->bunga_awal;
            $pemasukanBerikutnya->jumlah_awal = $pemasukanBerikutnya->jumlah;
            $pemasukanBerikutnya->status = 0;
            $pemasukanBerikutnya->save();
            break;
        }
    }

    // Jika LEBIH bayar
    if ($selisih > 0) {
        $sisaKelebihan = $selisih;
        foreach ($pemasukanBerikutnyaList as $pemasukanBerikutnya) {
            if ($sisaKelebihan <= 0) break;

            if ($pemasukanBerikutnya->angsuran_awal >= $sisaKelebihan) {
                $pemasukanBerikutnya->angsuran_awal -= $sisaKelebihan;
                $sisaKelebihan = 0;
            } else {
                $sisaKelebihan -= $pemasukanBerikutnya->angsuran_awal;
                $pemasukanBerikutnya->angsuran_awal = 0;
            }

            if ($sisaKelebihan > 0) {
                if ($pemasukanBerikutnya->bunga_awal >= $sisaKelebihan) {
                    $pemasukanBerikutnya->bunga_awal -= $sisaKelebihan;
                    $sisaKelebihan = 0;
                } else {
                    $sisaKelebihan -= $pemasukanBerikutnya->bunga_awal;
                    $pemasukanBerikutnya->bunga_awal = 0;
                }
            }

            $pemasukanBerikutnya->jumlah = $pemasukanBerikutnya->angsuran_awal + $pemasukanBerikutnya->bunga_awal;
            $pemasukanBerikutnya->jumlah_awal = $pemasukanBerikutnya->jumlah;
            $pemasukanBerikutnya->status = ($pemasukanBerikutnya->jumlah_awal == 0) ? 1 : 0;
            $pemasukanBerikutnya->save();
        }
    }

    return redirect()->route('pemasukan_pinjaman.detail', [
        'anggotaId' => $pemasukan->id_anggota,
        'pengeluaranId' => $pemasukan->id_pengeluaran,
    ])->with('success', 'Data berhasil diperbarui');
}







}
