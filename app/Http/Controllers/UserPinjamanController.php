<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Pemasukan;
use App\Models\Anggota;

class UserPinjamanController extends Controller
{
     public function index()
{
    $user = Auth::user();
    $anggota = Anggota::where('id', $user->id_anggota)->firstOrFail();

    $pemasukans = Pemasukan::where('id_anggota', $anggota->id)
       // Status 0 (belum) muncul lebih dulu
        ->orderBy('tanggal', 'asc') // Lalu urut berdasarkan tanggal
        ->get();

    return view('user.pinjaman.index', compact('pemasukans'));
}


    // GET /pinjaman-user/create
    public function create()
    {
        $user = Auth::user();
        $anggota = Anggota::where('id', $user->id_anggota)->firstOrFail();

        $tagihan = Pemasukan::where('id_anggota', $anggota->id)

            ->where('status', 0)
            ->orderBy('tanggal', 'asc')
            ->first();

        return view('user.pinjaman.create', compact('tagihan', 'anggota'));
    }

    // POST /pinjaman-user
public function store(Request $request)
{
    $request->validate([
        'id_anggota' => 'required|exists:anggotas,id',
        'id_pemasukan' => 'required|exists:pinjamans,id',
        'angsuran_pokok' => 'nullable|numeric|min:0',
        'bunga' => 'nullable|numeric|min:0',
        'angsuran_awal' => 'nullable|numeric|min:0',
        'bunga_awal' => 'nullable|numeric|min:0',
        'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $pemasukan = Pemasukan::findOrFail($request->id_pemasukan);

    $angsuranPokok = $request->angsuran_awal ?? $request->angsuran_pokok ?? 0;
    $bunga = $request->bunga_awal ?? $request->bunga ?? 0;
    $totalBayar = $angsuranPokok + $bunga;
    $tagihanSebelumnya = $pemasukan->jumlah_awal;
    $selisih = $totalBayar - $tagihanSebelumnya;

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
        $pemasukan->bukti_pembayaran = $path;
            $pemasukan->status = 1;
    }

    // Update nilai sekarang
    $pemasukan->angsuran_pokok = $angsuranPokok;
    $pemasukan->bunga = $bunga;
    $pemasukan->angsuran_awal = $angsuranPokok;
    $pemasukan->bunga_awal = $bunga;
    $pemasukan->jumlah = $totalBayar;
    $pemasukan->sisa_pembayaran = $pemasukan->jumlah_awal - $totalBayar;

    $pemasukan->save();

    // Ambil cicilan berikutnya
    $pemasukanBerikutnyaList = Pemasukan::where('id_anggota', $request->id_anggota)
        ->where('tanggal', '>', $pemasukan->tanggal)
        ->orderBy('tanggal', 'asc')
        ->get();

    // Jika KURANG BAYAR
    if ($selisih < 0) {
        $sisaKurang = abs($selisih);

        foreach ($pemasukanBerikutnyaList as $berikutnya) {
            $berikutnya->angsuran_awal += $sisaKurang;
            $berikutnya->jumlah = $berikutnya->angsuran_awal + $berikutnya->bunga_awal;
            $berikutnya->jumlah_awal = $berikutnya->jumlah;
            $berikutnya->status = 0;
            $berikutnya->save();
            break; // hanya update 1 cicilan berikutnya
        }
    }

    // Jika LEBIH BAYAR
    if ($selisih > 0) {
        $sisaKelebihan = $selisih;

        foreach ($pemasukanBerikutnyaList as $berikutnya) {
            if ($sisaKelebihan <= 0) break;

            // Kurangi angsuran_awal
            if ($berikutnya->angsuran_awal >= $sisaKelebihan) {
                $berikutnya->angsuran_awal -= $sisaKelebihan;
                $sisaKelebihan = 0;
            } else {
                $sisaKelebihan -= $berikutnya->angsuran_awal;
                $berikutnya->angsuran_awal = 0;
            }

            // Kurangi bunga_awal
            if ($sisaKelebihan > 0) {
                if ($berikutnya->bunga_awal >= $sisaKelebihan) {
                    $berikutnya->bunga_awal -= $sisaKelebihan;
                    $sisaKelebihan = 0;
                } else {
                    $sisaKelebihan -= $berikutnya->bunga_awal;
                    $berikutnya->bunga_awal = 0;
                }
            }

            $berikutnya->jumlah = $berikutnya->angsuran_awal + $berikutnya->bunga_awal;
            $berikutnya->jumlah_awal = $berikutnya->jumlah;
            $berikutnya->status = ($berikutnya->jumlah_awal == 0) ? 1 : 0;
            $berikutnya->save();
        }
    }

    return redirect()->route('pinjaman-user.index')->with('success', 'Pembayaran berhasil dikirim!');
}


public function pembayaran(Request $request)
{
    $pemasukan = Pemasukan::findOrFail($request->id_pemasukan);

    // Validasi cicilan terakhir
    $lastPemasukan = Pemasukan::where('id_anggota', $request->id_anggota)
        ->where('id_pengeluaran', $pemasukan->id_pengeluaran)
        ->orderBy('tanggal', 'desc')
        ->first();

    if ($lastPemasukan && $lastPemasukan->id == $pemasukan->id) {
        if (($request->angsuran_awal ?? 0) != $pemasukan->angsuran_awal) {
            return redirect()->route('pinjaman-user.create', ['id_anggota' => $request->id_anggota])
                ->withInput()
                ->withErrors(['angsuran_awal' => 'Angsuran pokok cicilan terakhir harus sama dengan jumlah tagihan.']);
        }

        if (($request->bunga_awal ?? 0) != $pemasukan->bunga_awal) {
            return redirect()->route('pinjaman-user.create', ['id_anggota' => $request->id_anggota])
                ->withInput()
                ->withErrors(['bunga_awal' => 'Bunga cicilan terakhir harus sama dengan jumlah tagihan.']);
        }
    }

    return view('user.pinjaman.pembayaran', [
        'request' => $request
    ]);
}


}
