<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemasukan;
use App\Models\Pengeluaran;
use App\Models\Anggota;
use App\Models\TransaksiManual;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class BukuP3kumController extends Controller
{
     public function index(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;

        // Tentukan tanggal awal filter
        $tanggalAwal = null;
        if ($bulan && $tahun) {
            $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1)
                ->startOfMonth()
                ->format('Y-m-d');
        }

        // Hitung saldo awal (hanya tipe = 0 pinjaman)
        $saldoAwal = 0;
        if ($tanggalAwal) {
            $totalPemasukanSebelumnya = Pemasukan::where('status', 1)
                ->where('tipe', 2)
                ->where('tanggal', '<', $tanggalAwal)
                ->sum(DB::raw('angsuran_pokok + bunga'));

            $totalPengeluaranSebelumnya = Pengeluaran::where('tipe', 2)
                ->where('tanggal', '<', $tanggalAwal)
                ->sum('jumlah');

            $totalManualSebelumnya = TransaksiManual::where('tanggal', '<', $tanggalAwal)
                ->sum(DB::raw('pemasukan - pengeluaran'));

            $saldoAwal = $totalPemasukanSebelumnya - $totalPengeluaranSebelumnya + $totalManualSebelumnya;
        }

        // Ambil data Pemasukan (tipe 0)
        $pinjamans = Pemasukan::where('status', 1)
            ->where('tipe', 2)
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
                    'keterangan' => 'P3kum',
                    'pemasukan' => $pemasukan,
                    'pengeluaran' => null,
                    'tipe_sumber' => 'pemasukan',
                ];
            });

        // Ambil data Pengeluaran (tipe 0)
        $pengeluarans = Pengeluaran::where('tipe', 2)
            ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
            ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
            ->select('id', 'tanggal', 'jumlah', 'tipe', 'id_anggota')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'tanggal' => $item->tanggal,
                    'id_anggota' => $item->id_anggota,
                    'keterangan' => 'P3kum',
                    'pemasukan' => null,
                    'pengeluaran' => $item->jumlah,
                    'tipe_sumber' => 'pengeluaran',
                ];
            });

        // Transaksi manual tetap ikut
        $manuals = TransaksiManual::where('tipe', 2)
        ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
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
                    'tipe_sumber' => 'manual',
                ];
            });

        // Gabungkan data
        $dataGabungan = collect($pinjamans)
            ->merge($pengeluarans)
            ->merge($manuals)
            ->sortBy('tanggal')
            ->values();

        // Hitung saldo
        $saldo = $saldoAwal;
        $dataGabungan = $dataGabungan->map(function ($item) use (&$saldo) {
            $pemasukan = $item['pemasukan'] ?? 0;
            $pengeluaran = $item['pengeluaran'] ?? 0;
            $saldo += $pemasukan - $pengeluaran;
            $item['saldo'] = $saldo;
            return $item;
        });

        return view('admin.buku_cek.p3kum.index', compact('dataGabungan'));
    }
     public function create()
    {
        $anggotas = Anggota::all();
        return view('admin.buku_cek.p3kum.create', compact('anggotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'id_anggota' => 'nullable|exists:anggotas,id',
            'keterangan' => 'required|string|max:255',
            'pemasukan' => 'nullable|numeric|min:0',
            'pengeluaran' => 'nullable|numeric|min:0',
        ]);

        TransaksiManual::create([
            'tanggal' => $request->tanggal,
            'id_anggota' => $request->id_anggota,
            'keterangan' => $request->keterangan,
            'pemasukan' => $request->pemasukan ?? 0,
            'pengeluaran' => $request->pengeluaran ?? 0,
            'tipe' => 2, // selalu Pinjaman
        ]);

       return redirect()->route('buku_pengecekan_p3kum.index')
    ->with('success', 'Transaksi berhasil ditambahkan.');

    }

    public function edit($id)
    {
        $manual = TransaksiManual::findOrFail($id);
        $anggotas = Anggota::all();
        return view('admin.buku_cek.p3kum.edit', compact('manual', 'anggotas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'id_anggota' => 'nullable|exists:anggotas,id',
            'keterangan' => 'required|string|max:255',
            'pemasukan' => 'nullable|numeric|min:0',
            'pengeluaran' => 'nullable|numeric|min:0',
        ]);

        $manual = TransaksiManual::findOrFail($id);
        $manual->update([
            'tanggal' => $request->tanggal,
            'id_anggota' => $request->id_anggota,
            'keterangan' => $request->keterangan,
            'pemasukan' => $request->pemasukan ?? 0,
            'pengeluaran' => $request->pengeluaran ?? 0,
            'tipe' => 2, // tetap Pinjaman
        ]);

      return redirect()->route('buku_pengecekan_p3kum.index')
    ->with('success', 'Transaksi berhasil diperbarui.');

    }
    public function destroy($id)
{
    $manual = TransaksiManual::findOrFail($id);

    // Hanya hapus jika tipe = 0 (Pinjaman)
    if ($manual->tipe != 2) {
        return redirect()->route('buku_pengecekan_p3kum.index')
            ->with('error', 'Transaksi bukan tipe P3kum.');
    }

    $manual->delete();

    return redirect()->route('buku_pengecekan_p3kum.index')
        ->with('success', 'Transaksi berhasil dihapus.');
}
public function cetakPdf(Request $request)
{
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    // Ambil data pinjaman sama seperti di index
    $pinjamans = Pemasukan::where('status', 1)
        ->where('tipe', 2)
        ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->get();

    $pengeluarans = Pengeluaran::where('tipe', 2)
        ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->get();

    $manuals = TransaksiManual::where('tipe', 2)
        ->when($bulan, fn($q) => $q->whereMonth('tanggal', $bulan))
        ->when($tahun, fn($q) => $q->whereYear('tanggal', $tahun))
        ->get();

    // Gabungkan dan urutkan
    $dataGabungan = collect($pinjamans)
        ->map(fn($item) => [
            'tanggal' => $item->tanggal,
            'nama' => $item->anggota->nama ?? '-',
            'keterangan' => 'P3kum',
            'pemasukan' => $item->angsuran_pokok + $item->bunga,
            'pengeluaran' => null,
        ])
        ->merge(
            $pengeluarans->map(fn($item) => [
                'tanggal' => $item->tanggal,
                'nama' => $item->anggota->nama ?? '-',
                'keterangan' => 'P3kum',
                'pemasukan' => null,
                'pengeluaran' => $item->jumlah,
            ])
        )
        ->merge(
            $manuals->map(fn($item) => [
                'tanggal' => $item->tanggal,
                'nama' => $item->anggota->nama ?? '-',
                'keterangan' => $item->keterangan,
                'pemasukan' => $item->pemasukan,
                'pengeluaran' => $item->pengeluaran,
            ])
        )
        ->sortBy('tanggal')
        ->values();

    // Hitung saldo
    $saldo = 0;
    $dataGabungan = $dataGabungan->map(function ($item) use (&$saldo) {
        $pemasukan = $item['pemasukan'] ?? 0;
        $pengeluaran = $item['pengeluaran'] ?? 0;
        $saldo += $pemasukan - $pengeluaran;
        $item['saldo'] = $saldo;
        return $item;
    });

    // Render view PDF
    $pdf = Pdf::loadView('admin.buku_cek.pinjaman.pdf', [
        'dataGabungan' => $dataGabungan,
        'bulan' => $bulan,
        'tahun' => $tahun
    ])->setPaper('a4', 'portrait');

    return $pdf->stream('buku_pinjaman_' . ($bulan ?? 'all') . '_' . ($tahun ?? date('Y')) . '.pdf');
}

}
