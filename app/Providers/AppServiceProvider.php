<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Pemasukan;
use App\Models\SaranAnggota;
use App\Models\Pengajuan;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
  public function boot()
{
    View::composer('*', function ($view) {
        if (Auth::check()) {
            $user = Auth::user();
            $idAnggota = $user->id_anggota;
            $hariIni = Carbon::now();
            $jumlahNotifikasi = 0;

            // Notifikasi pinjaman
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
                        $jumlahNotifikasi++;
                    }
                }
            }

            // Notifikasi saran
            $saranNotif = SaranAnggota::where('id_anggota', $idAnggota)
                ->whereIn('status', [1, 2])
                ->get();

            foreach ($saranNotif as $saran) {
                $tanggalTanggapan = Carbon::parse($saran->updated_at);
                if ($hariIni->diffInDays($tanggalTanggapan) <= 7) {
                    $jumlahNotifikasi++;
                }
            }

            // 🔔 Notifikasi pengajuan
            $pengajuanNotif = Pengajuan::where('id_anggota', $idAnggota)
                ->whereIn('status', [1, 2])
                ->get();

            foreach ($pengajuanNotif as $pengajuan) {
                $tanggalUpdate = Carbon::parse($pengajuan->updated_at);
                if ($hariIni->diffInDays($tanggalUpdate) <= 7) {
                    $jumlahNotifikasi++;
                }
            }

            // Share ke semua view
            $view->with('jumlahNotifikasi', $jumlahNotifikasi);
        }
    });
}

}
