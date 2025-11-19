<?php

namespace App\Http\Controllers;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use Illuminate\Support\Collection;
use carbon\Carbon;
use Carbon\CarbonPeriod;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TransaksiManual;

class BukuPengecekanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    // Tentukan tanggal awal filter
    $tanggalAwal = null;
    if ($bulan && $tahun) {
        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth()->format('Y-m-d');
    }

    // Hitung saldo awal (sebelum tanggal filter)
    $saldoAwal = 0;

    if ($tanggalAwal) {
        $totalPemasukanSebelumnya = Pemasukan::where('status', 1)
            ->where('tanggal', '<', $tanggalAwal)
            ->sum(DB::raw('angsuran_pokok + bunga'));

        $totalPengeluaranSebelumnya = Pengeluaran::where('tanggal', '<', $tanggalAwal)
            ->sum('jumlah');

        $totalManualSebelumnya = TransaksiManual::where('tanggal', '<', $tanggalAwal)
            ->sum(DB::raw('pemasukan - pengeluaran'));

        $saldoAwal = $totalPemasukanSebelumnya - $totalPengeluaranSebelumnya + $totalManualSebelumnya;
    }

    // Ambil data Pemasukan
    $pinjamans = Pemasukan::where('status', 1)
        ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->select('id', 'tanggal', 'angsuran_pokok', 'bunga', 'tipe', 'id_anggota')
        ->get()
        ->map(function ($item) {
            $pemasukan = $item->angsuran_pokok + $item->bunga;
            return [
                'id' => $item->id,
                'tanggal' => $item->tanggal,
                'id_anggota' => $item->id_anggota,
                'keterangan' => $this->getTipeText($item->tipe),
                'pemasukan' => $pemasukan,
                'pengeluaran' => null,
                'tipe_sumber' => 'pemasukan',
            ];
        });

    // Ambil data Pengeluaran
    $pengeluarans = Pengeluaran::when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->select('id', 'tanggal', 'jumlah', 'tipe', 'id_anggota')
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'tanggal' => $item->tanggal,
                'id_anggota' => $item->id_anggota,
                'keterangan' => $this->getTipeText($item->tipe),
                'pemasukan' => null,
                'pengeluaran' => $item->jumlah,
                'tipe_sumber' => 'pengeluaran',
            ];
        });

    // 🔥 Tambahkan transaksi manual
    $manuals = TransaksiManual::when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->select('id', 'tanggal', 'id_anggota', 'keterangan', 'pemasukan', 'pengeluaran')
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'tanggal' => $item->tanggal,
                'id_anggota' => $item->id_anggota,
                'keterangan' => $item->keterangan,
                'pemasukan' => $item->pemasukan,
                'pengeluaran' => $item->pengeluaran,
                'tipe_sumber' => 'manual', // penanda untuk bisa edit
            ];
        });

    // Gabungkan semua data
    $dataGabungan = collect($pinjamans)
        ->merge($pengeluarans)
        ->merge($manuals)
        ->sortBy('tanggal')
        ->values();

    // Hitung saldo dimulai dari saldo awal
    $saldo = $saldoAwal;
    $dataGabungan = $dataGabungan->map(function ($item) use (&$saldo) {
        $pemasukan = $item['pemasukan'] ?? 0;
        $pengeluaran = $item['pengeluaran'] ?? 0;
        $saldo += $pemasukan - $pengeluaran;
        $item['saldo'] = $saldo;
        return $item;
    });

    return view('admin.buku_cek.index', compact('dataGabungan'));
}





private function getTipeText($tipe)
{
    return match ((int)$tipe) {
        0 => 'Pinjaman',
        1 => 'Bansos',
        2 => 'P3KUM',
        default => 'Tidak Diketahui',
    };
}
public function cetakPdf(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    $tanggalAwal = null;
    if ($bulan && $tahun) {
        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth()->format('Y-m-d');
    }

    $saldoAwal = 0;
    if ($tanggalAwal) {
        $totalPemasukanSebelumnya = Pemasukan::where('status', 1)
            ->where('tanggal', '<', $tanggalAwal)
            ->sum(DB::raw('angsuran_pokok + bunga'));

        $totalPengeluaranSebelumnya = Pengeluaran::where('tanggal', '<', $tanggalAwal)
            ->sum('jumlah');

        $totalManualSebelumnya = TransaksiManual::where('tanggal', '<', $tanggalAwal)
            ->sum(DB::raw('pemasukan - pengeluaran'));

        $saldoAwal = $totalPemasukanSebelumnya - $totalPengeluaranSebelumnya + $totalManualSebelumnya;
    }

    $dataGabungan = [];

    // Pemasukan
    foreach (Pemasukan::where('status', 1)
        ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->get() as $pinjaman) {
        $dataGabungan[] = [
            'tanggal' => $pinjaman->tanggal,
            'id_anggota' => $pinjaman->id_anggota,
            'keterangan' => $this->getTipeText($pinjaman->tipe),
            'pemasukan' => $pinjaman->angsuran_pokok + $pinjaman->bunga,
            'pengeluaran' => 0,
        ];
    }

    // Pengeluaran
    foreach (Pengeluaran::when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->get() as $pengeluaran) {
        $dataGabungan[] = [
            'tanggal' => $pengeluaran->tanggal,
            'id_anggota' => $pengeluaran->id_anggota,
            'keterangan' => $this->getTipeText($pengeluaran->tipe),
            'pemasukan' => 0,
            'pengeluaran' => $pengeluaran->jumlah,
        ];
    }

    // 🔥 Transaksi Manual
    foreach (TransaksiManual::when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->get() as $manual) {
        $dataGabungan[] = [
            'tanggal' => $manual->tanggal,
            'id_anggota' => $manual->id_anggota,
            'keterangan' => $manual->keterangan,
            'pemasukan' => $manual->pemasukan,
            'pengeluaran' => $manual->pengeluaran,
        ];
    }

    // Urutkan
    usort($dataGabungan, fn($a, $b) => strtotime($a['tanggal']) <=> strtotime($b['tanggal']));

    // Hitung saldo
    $saldo = $saldoAwal;
    foreach ($dataGabungan as &$item) {
        $saldo += $item['pemasukan'];
        $saldo -= $item['pengeluaran'];
        $item['saldo'] = $saldo;
    }

    $pdf = Pdf::loadView('admin.buku_cek.pdf', compact('dataGabungan'));
    return $pdf->stream('buku-pengecekan.pdf');
}


// Fungsi bantu keterangan
private function getKeterangan($tipe)
{
    return match ((int) $tipe) {
        0 => 'Pinjaman',
        1 => 'Bansos',
        2 => 'P3KUM',
        default => 'Tidak Diketahui',
    };
}


public function hitungSHU(Request $request)
{
    // Tahun dipilih dari request, default ke tahun sekarang
    $tahun = $request->input('tahun', now()->year);

    // Awal dan akhir tahun
    $start = Carbon::createFromDate($tahun, 1, 1);
    $end = Carbon::createFromDate($tahun, 12, 31);

    // Hitung SHU tahun itu
    $shu = $this->hitungSaldoAntara($start, $end);

    $distribusi = [
        'total_shu' => $shu,
        'untuk_anggota' => $shu * 0.50,
        'cadangan' => $shu * 0.20,
        'pengurus' => $shu * 0.10,
        'pengawas' => $shu * 0.05,
        'pendidikan' => $shu * 0.05,
        'dana_kesejahteraan' => $shu * 0.05,
        'dana_sosial' => $shu * 0.025,
        'pengembangan_daerah_kerja' => $shu * 0.025,
    ];

    return view('admin.buku_cek.shu', compact('distribusi', 'tahun', 'start', 'end'));
}


private function hitungSaldoAntara($start, $end)
{
    $pemasukan = Pemasukan::where('status', 1)
        ->whereDate('tanggal', '>=', $start)
        ->whereDate('tanggal', '<=', $end)
        ->get()
        ->sum(fn($item) => $item->angsuran_pokok + $item->bunga);

    $pengeluaran = Pengeluaran::whereDate('tanggal', '>=', $start)
        ->whereDate('tanggal', '<=', $end)
        ->sum('jumlah');

    $manual = TransaksiManual::whereDate('tanggal', '>=', $start)
        ->whereDate('tanggal', '<=', $end)
        ->sum(DB::raw('pemasukan - pengeluaran'));

    return $pemasukan - $pengeluaran + $manual;
}



}
