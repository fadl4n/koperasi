<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anggota;
use App\Models\Pengurus;
use App\Models\Pengawas;
use Carbon\Carbon;
use App\Models\Pengeluaran;
use App\Models\Pemasukan;


class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $jumlahAnggota = Anggota::count();
        $jumlahPengurus = Pengurus::count();
        $jumlahPengawas = Pengawas::count();

        $pinjamans = Pemasukan::all();

        $peringatan = [];
        $hariIni = Carbon::now();

        foreach ($pinjamans as $pinjaman) {
            $tanggalPinjam = Carbon::parse($pinjaman->tanggal);
            $idAnggota = $pinjaman->id_anggota;

            $lamaPinjaman = max(1, $hariIni->diffInMonths($tanggalPinjam));

            for ($i = 0; $i < $lamaPinjaman; $i++) {
                $jatuhTempo = $tanggalPinjam->copy()->addMonths($i);


                // Ambil data pengeluaran bulan ini
                $pengeluaran = Pemasukan::where('id_anggota', $idAnggota)
                    ->whereMonth('tanggal', $jatuhTempo->month)
                    ->whereYear('tanggal', $jatuhTempo->year)
                    ->first();

                // Jika tidak ada pengeluaran, skip (tidak ada data tagihan)
                if (!$pengeluaran) continue;

                // Cek apakah sudah bayar
                $totalBayar = Pemasukan::where('id_anggota', $idAnggota)
                    ->where('status', 1)
                    ->whereMonth('tanggal', $jatuhTempo->month)
                    ->whereYear('tanggal', $jatuhTempo->year)
                    ->sum('jumlah');

                $selisihHari = $hariIni->diffInDays($jatuhTempo, false);

                // Jika sudah H-5 atau lebih dekat, dan belum bayar, munculkan notif
                if ($totalBayar < $pengeluaran->jumlah && $selisihHari <= 5) {
                    $anggota = Anggota::find($idAnggota);

                    $peringatan[] = [
                        'nama' => optional($anggota)->nama,
                        'jatuh_tempo' => $jatuhTempo->format('d F Y'),
                        'angsuran_awal' => number_format($pengeluaran->angsuran_awal, 0, ',', '.'),
                        'bunga_awal' => number_format($pengeluaran->bunga, 0, ',', '.'),
                        'jumlah' => number_format($pengeluaran->jumlah, 0, ',', '.'),
                    ];
                }
            }
        }

        return view('admin.dashboard', compact(
            'jumlahAnggota',
            'jumlahPengurus',
            'jumlahPengawas',
            'peringatan'
        ));
    }
}
