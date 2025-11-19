<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Contracts\Http\Kernel;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\PengawasController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\SaranAnggotaController;
use App\Http\Controllers\SaranPengawasController;
use App\Http\Controllers\SaranPejabatController;
use App\Http\Controllers\RapatAnggotaController;
use App\Http\Controllers\RapatPengurusController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\PemasukanController;
use App\Http\Controllers\PemasukanPinjamanController;
use App\Http\Controllers\PemasukanP3kumController;
use App\Http\Controllers\PemasukanBansosController;
use App\Http\Controllers\PengeluaranPinjamanController;
use App\Http\Controllers\PengeluaranP3kumController;
use App\Http\Controllers\PengeluaranBansosController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\BukuPengecekanController;
use App\Http\Controllers\BukuPinjamanController;
use App\Http\Controllers\BukuBansosController;
use App\Http\Controllers\BukuP3kumController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserSimpananController;
use App\Http\Controllers\UserPinjamanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\UserPengajuanController;
use App\Http\Controllers\PengajuanController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware(['auth'])->group(function () {
    Route::get('profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('profile', [AuthController::class, 'profileUpdate'])->name('profile.update');
});


// Route Admin (pakai middleware 'auth' dan 'admin', prefix admin)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('anggota', AnggotaController::class);
    Route::resource('pengurus', PengurusController::class);
    Route::resource('pengawas', PengawasController::class)->parameters([
        'pengawas' => 'pengawas'
    ]);
    Route::resource('saran_anggota', SaranAnggotaController::class)->parameters([
        'saran_anggota' => 'saran_anggota'
    ]);
            Route::resource('transaksi-manual', \App\Http\Controllers\TransaksiManualController::class);
    Route::get('simpanan/{id_anggota}/detail', [SimpananController::class, 'detail'])->name('simpanan.detail');
    Route::resource('saran_pengawas', SaranPengawasController::class);
    Route::resource('saran_pejabat', SaranPejabatController::class);
    Route::resource('rapat_anggota', RapatAnggotaController::class);
    Route::resource('rapat_pengurus', RapatPengurusController::class);
    Route::resource('surat_masuk', SuratMasukController::class);
    Route::resource('surat_keluar', SuratKeluarController::class);
    Route::resource('inventaris', InventarisController::class);
    Route::resource('pemasukan_pinjaman', PemasukanPinjamanController::class);
    Route::resource('pemasukan', PemasukanController::class);
    Route::resource('pemasukan_p3kum', PemasukanP3kumController::class);
    Route::resource('pemasukan_bansos', PemasukanBansosController::class);
    Route::resource('simpanan', SimpananController::class);
    Route::resource('pengeluaran', PengeluaranController::class);
    Route::resource('pengeluaran_pinjaman', PengeluaranPinjamanController::class);
    Route::resource('pengeluaran_p3kum', PengeluaranP3kumController::class);
    Route::resource('pengeluaran_bansos', PengeluaranBansosController::class);
    Route::resource('buku_pengecekan', BukuPengecekanController::class)->only(['index']);
    Route::resource('buku_pengecekan_pinjaman', BukuPinjamanController::class);
    Route::get('/buku-pengecekan-pinjaman/pdf', [BukuPinjamanController::class, 'cetakPdf'])->name('buku-pengecekan-pinjaman.pdf');
    Route::resource('buku_pengecekan_p3kum', BukuP3kumController::class);
    Route::get('/buku-pengecekan/-p3kumpdf', [BukuP3kumController::class, 'cetakPdf'])->name('buku-pengecekan-p3kum.pdf');
    Route::resource('buku_pengecekan_bansos', BukuBansosController::class);
    Route::get('/buku-pengecekan-bansos/pdf', [BukuBansosController::class, 'cetakPdf'])->name('buku-pengecekan-bansos.pdf');

    Route::resource('pengajuan-admin', PengajuanController::class)
        ->only(['index', 'edit', 'update'])
        ->names([
            'index' => 'admin.pengajuan.index',
            'edit'  => 'admin.pengajuan.edit',
            'update'=> 'admin.pengajuan.update',
        ]);

    // Detail routes
    Route::get('anggota/{id}/detail', [AnggotaController::class, 'detail'])->name('anggota.detail');
    Route::get('pengurus/{id}/detail', [PengurusController::class, 'detail'])->name('pengurus.detail');
    Route::get('pengawas/{id}/detail', [PengawasController::class, 'detail'])->name('pengawas.detail');

    // Buku pengecekan - SHU
    Route::get('/buku-pengecekan/shu', [BukuPengecekanController::class, 'hitungSHU'])->name('buku_cek.shu');
    Route::get('/shu', [BukuPengecekanController::class, 'hitungSHU'])->name('shu.index');

    // Detail pemasukan (pinjaman, p3kum, bansos)
    Route::get('/pemasukan/pinjaman/{anggotaId}/{pengeluaranId}/detail', [PemasukanPinjamanController::class, 'detail'])->name('pemasukan_pinjaman.detail');
    Route::get('/pemasukan/p3kum/{anggotaId}/{pengeluaranId}/detail', [PemasukanP3kumController::class, 'detail'])->name('pemasukan_p3kum.detail');
    Route::get('/pemasukan/bansos/{anggotaId}/{pengeluaranId}/detail', [PemasukanBansosController::class, 'detail'])->name('pemasukan_bansos.detail');

    // Cetak PDF buku pengecekan
    Route::get('/buku-pengecekan/pdf', [BukuPengecekanController::class, 'cetakPdf'])->name('buku-pengecekan.pdf');
});


    // Route User (tanpa prefix, pakai middleware 'auth' atau sesuai kebutuhan)
    Route::prefix('user')->middleware(['auth', 'user'])->group(function () {
        Route::resource('saran', SaranController::class);

        Route::get('/simpanan-user', [UserSimpananController::class, 'index'])->name('simpanan-user.index');
        Route::get('/simpanan-user/create', [UserSimpananController::class, 'create'])->name('simpanan-user.create');
        Route::post('/simpanan-user', [UserSimpananController::class, 'store'])->name('simpanan-user.store');
        Route::post('/simpanan-user/pembayaran', [UserSimpananController::class, 'pembayaran'])->name('simpanan-user.pembayaran');

        Route::resource('pinjaman-user', UserPinjamanController::class)->except(['show']);
        Route::get('/pinjaman-user/pembayaran', [UserPinjamanController::class, 'pembayaran'])->name('pinjaman-user.pembayaran');

        Route::resource('pengajuan', UserPengajuanController::class);

        Route::get('/notifikasi-user', [NotifikasiController::class, 'index'])->name('notifikasi-user.index');
    });
