<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\SaranAnggota;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotifikasiController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $idAnggota = $user->id_anggota;
        $hariIni = Carbon::now();
        $notifikasi = [];
        $pinjamans = Pemasukan::where('tipe', 0)
            ->where('id_anggota', $idAnggota)
            ->orderBy('tanggal', 'asc')
            ->get();

        foreach ($pinjamans as $pinjaman) {
            $tanggalPinjam = Carbon::parse($pinjaman->tanggal);
            $lamaPinjaman = max(1, $hariIni->diffInMonths($tanggalPinjam));

            for ($i = 0; $i < $lamaPinjaman; $i++) {
                $jatuhTempo = $tanggalPinjam->copy()->addMonths($i);
                $peringatanMulai = $jatuhTempo->copy()->addDays(20);

                $pengeluaran = Pemasukan::where('id_anggota', $idAnggota)
                    ->where('tipe', 0)
                    ->whereMonth('tanggal', $jatuhTempo->month)
                    ->whereYear('tanggal', $jatuhTempo->year)
                    ->first();

                if (!$pengeluaran) continue;

                $totalBayar = Pemasukan::where('id_anggota', $idAnggota)
                    ->where('status', 1)
                    ->whereMonth('tanggal', $jatuhTempo->month)
                    ->whereYear('tanggal', $jatuhTempo->year)
                    ->sum('jumlah');

                if ($totalBayar < $pengeluaran->jumlah && $hariIni->greaterThanOrEqualTo($peringatanMulai)) {
                    $notifikasi[] = [
                        'tipe' => 'pinjaman',
                        'tanggal' => $jatuhTempo,
                        'pesan' => "Tagihan jatuh tempo pada <strong>" . $jatuhTempo->format('d F Y') . "</strong>.
                                Belum lunas. Total: <strong>Rp " . number_format($pengeluaran->jumlah, 0, ',', '.') . "</strong>"
                    ];
                }
            }
        }
        $saranNotif = SaranAnggota::where('id_anggota', $idAnggota)
            ->whereIn('status', [1, 2])
            ->get();

        foreach ($saranNotif as $saran) {
            $tanggalTanggapan = Carbon::parse($saran->updated_at);
            if ($hariIni->diffInDays($tanggalTanggapan) <= 7) {
                $statusText = $saran->status == 1 ? 'ditanggapi' : 'ditolak';
                $notifikasi[] = [
                    'tipe' => 'saran',
                    'tanggal' => $tanggalTanggapan,
                    'pesan' => "Saran Anda tanggal <strong>" . Carbon::parse($saran->tanggal)->format('d F Y') .
                        "</strong> telah <strong>$statusText</strong>. Cek tanggapan Anda."
                ];
            }
        }
        $pengajuanNotif = Pengajuan::where('id_anggota', $idAnggota)
            ->whereIn('status', [1, 2])
            ->get();

        foreach ($pengajuanNotif as $pengajuan) {
            $tanggalUpdate = Carbon::parse($pengajuan->updated_at);
            if ($hariIni->diffInDays($tanggalUpdate) <= 7) {
                $statusText = $pengajuan->status == 1 ? 'disetujui' : 'ditolak';
                $notifikasi[] = [
                    'tipe' => 'pengajuan',
                    'tanggal' => $tanggalUpdate,
                    'pesan' => "Pengajuan Anda tanggal <strong>" . Carbon::parse($pengajuan->tanggal)->format('d F Y') .
                        "</strong> telah <strong>$statusText</strong>."
                ];
            }
        }
        $jumlahNotifikasi = count($notifikasi);

        return view('user.notifikasi.index', compact('notifikasi', 'jumlahNotifikasi'));
    }
}
