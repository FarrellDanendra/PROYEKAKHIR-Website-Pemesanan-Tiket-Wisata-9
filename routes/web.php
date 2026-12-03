<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VerifikasiPengelolaController;
use App\Http\Controllers\KategoriWisataController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PengajuanPengelolaController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PromoTiketController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\WisataController;
use Illuminate\Support\Facades\Route;

// 1. Halaman utama langsung menuju katalog wisata (Publik) atau dashboard petugas
Route::get('/', function () {
    if (auth()->check() && auth()->user()->hasRole('petugas')) {
        return redirect()->route('petugas.dashboard');
    }

    return redirect()->route('wisata.index');
});

Route::post('/subscribe', [PromoTiketController::class, 'subscribe'])->name('subscribe');

Route::view('/klien-api', 'klien.wisata')->name('klien.api');

// Katalog wisata (Publik)
Route::get('/wisata', [WisataController::class, 'index'])->name('wisata.index');

// Route Auth + Verified + Tidak Diblokir
Route::middleware(['auth', 'verified', 'not.blocked'])->group(function () {
    // Redirect otomatis /dashboard sesuai role
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->hasRole('pengelola')) {
            return redirect()->route('pengelola.dashboard');
        }
        if ($user->hasRole('petugas')) {
            return redirect()->route('petugas.dashboard');
        }
        if ($user->hasRole('wisatawan')) {
            return redirect()->route('wisatawan.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    // Dashboard, Kelola Pengguna, Kategori & Promo Tiket (Hanya Admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.update-role');
        Route::patch('/users/{user}/toggle-block', [AdminUserController::class, 'toggleBlock'])->name('users.toggle-block');

        Route::get('/verifikasi-pengelola', [VerifikasiPengelolaController::class, 'index'])->name('verifikasi-pengelola.index');
        Route::patch('/verifikasi-pengelola/{pengajuan}/setujui', [VerifikasiPengelolaController::class, 'approve'])->name('verifikasi-pengelola.approve');
        Route::patch('/verifikasi-pengelola/{pengajuan}/tolak', [VerifikasiPengelolaController::class, 'reject'])->name('verifikasi-pengelola.reject');
    });

    // Promo Tiket & Subscriber (Hanya Admin)
    Route::middleware('role:admin')->prefix('admin/promo')->name('admin.promo.')->group(function () {
        Route::get('/', [PromoTiketController::class, 'index'])->name('index');
        Route::post('/', [PromoTiketController::class, 'store'])->name('store');
        Route::patch('/{promo}/toggle', [PromoTiketController::class, 'toggle'])->name('toggle');
        Route::delete('/{promo}', [PromoTiketController::class, 'destroy'])->name('destroy');
        Route::post('/send', [PromoTiketController::class, 'sendToSubscriber'])->name('send');
    });

    // Kategori Wisata (Hanya Admin)
    Route::resource('kategori', KategoriWisataController::class)->middleware('role:admin');

    // Dashboard (Hanya Pengelola)
    Route::middleware('role:pengelola')->prefix('pengelola')->name('pengelola.')->group(function () {
        Route::get('/dashboard', fn () => view('pengelola.dashboard'))->name('dashboard');
    });

    // Kelola & CRUD Wisata (Hanya Pengelola - definisikan /wisata/create sebelum /wisata/{wisata})
    Route::middleware('role:pengelola')->group(function () {
        Route::get('/kelola-wisata', [WisataController::class, 'manage'])->name('wisata.manage');
        Route::get('/wisata/create', [WisataController::class, 'create'])->name('wisata.create');
        Route::post('/wisata', [WisataController::class, 'store'])->name('wisata.store');
        Route::get('/wisata/{wisata}/edit', [WisataController::class, 'edit'])->name('wisata.edit');
        Route::put('/wisata/{wisata}', [WisataController::class, 'update'])->name('wisata.update');
        Route::patch('/wisata/{wisata}', [WisataController::class, 'update']);
        Route::delete('/wisata/{wisata}', [WisataController::class, 'destroy'])->name('wisata.destroy');
    });

    // Dashboard Wisatawan (Halaman Pesanan Saya) & Pengajuan Jadi Pengelola Wisata
    Route::middleware('role:wisatawan')->prefix('wisatawan')->name('wisatawan.')->group(function () {
        Route::get('/dashboard', [PemesananController::class, 'wisatawanDashboard'])->name('dashboard');
    });

    Route::middleware('role:wisatawan')->group(function () {
        Route::get('/ajukan-pengelola', [PengajuanPengelolaController::class, 'create'])->name('pengajuan-pengelola.create');
        Route::post('/ajukan-pengelola', [PengajuanPengelolaController::class, 'store'])->name('pengajuan-pengelola.store');
    });

    Route::get('/pengajuan-pengelola/{pengajuan}/dokumen/{jenis}', [PengajuanPengelolaController::class, 'dokumen'])
        ->name('pengajuan-pengelola.dokumen');

    // Role Petugas (hanya input kode tiket, detail tiket terkonfirmasi, riwayat, profile)
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');
        Route::get('/checkin', [PetugasController::class, 'checkinForm'])->name('checkin');
        Route::post('/checkin', [PetugasController::class, 'checkinStore'])->name('checkin.store');
        Route::get('/tiket/{pemesanan}', [PetugasController::class, 'show'])->name('show');
    });

    // Halaman Bersama Admin & Pengelola
    Route::middleware('role:admin|pengelola')->prefix('manajemen')->name('manajemen.')->group(function () {
        Route::get('/ringkasan', fn () => view('manajemen.ringkasan'))->name('ringkasan');
    });

    // Laporan Rekap (Admin & Pengelola)
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->middleware('role:admin|pengelola')
        ->name('laporan.index');

    // Testimoni Wisata (Hanya Wisatawan)
    Route::post('/wisata/{wisata}/testimoni', [TestimoniController::class, 'store'])
        ->middleware('role:wisatawan')
        ->name('wisata.testimoni.store');
    Route::delete('/testimoni/{testimoni}', [TestimoniController::class, 'destroy'])
        ->middleware('role:wisatawan')
        ->name('testimoni.destroy');

    // Notifikasi (Admin, Pengelola, Wisatawan - kecuali Petugas)
    Route::middleware('role:admin|pengelola|wisatawan')->prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/{notifikasi}/read', [NotifikasiController::class, 'read'])->name('read');
        Route::post('/read-all', [NotifikasiController::class, 'readAll'])->name('read-all');
        Route::delete('/{notifikasi}', [NotifikasiController::class, 'destroy'])->name('destroy');
        Route::delete('/', [NotifikasiController::class, 'destroyAll'])->name('destroy-all');
    });

    // Pemesanan Tiket, Pembayaran & Pengajuan Refund (Hanya Wisatawan)
    Route::middleware('role:wisatawan')->group(function () {
        Route::get('/pemesanan/pembayaran', [PemesananController::class, 'checkout'])->name('pemesanan.checkout');
        Route::post('/pemesanan/pembayaran', [PemesananController::class, 'processCheckout'])->name('pemesanan.checkout.process');
        Route::get('/pemesanan/{pemesanan}/bayar', [PemesananController::class, 'payPending'])->name('pemesanan.pay');
        Route::post('/pemesanan/{pemesanan}/bayar', [PemesananController::class, 'processPending'])->name('pemesanan.pay.process');
        Route::get('/pemesanan/{pemesanan}/refund', [PemesananController::class, 'refundForm'])->name('pemesanan.refund.form');
        Route::post('/pemesanan/{pemesanan}/refund', [PemesananController::class, 'refundStore'])->name('pemesanan.refund.store');
    });

    // Pengelolaan Data Pemesanan (Hanya Pengelola untuk wisatanya sendiri; Wisatawan dapat melihat detail & invoice miliknya)
    Route::middleware('role:pengelola|wisatawan')->group(function () {
        Route::get('/pemesanan', [PemesananController::class, 'index'])->name('pemesanan.index');
        Route::get('/pemesanan/{pemesanan}/invoice', [PemesananController::class, 'invoice'])->name('pemesanan.invoice');
        Route::get('/pemesanan/{pemesanan}', [PemesananController::class, 'show'])->name('pemesanan.show');
    });

    Route::middleware('role:pengelola')->group(function () {
        Route::patch('/pemesanan/{pemesanan}/payment-decision', [PemesananController::class, 'paymentDecision'])
            ->name('pemesanan.payment.decision');
        Route::patch('/pemesanan/{pemesanan}/refund-decision', [PemesananController::class, 'refundDecision'])
            ->name('pemesanan.refund.decision');
        Route::delete('/pemesanan/{pemesanan}', [PemesananController::class, 'destroy'])
            ->name('pemesanan.destroy');
    });

    // Profile Settings (Semua role termasuk Petugas)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Detail Wisata (Publik, diletakkan SETELAH /wisata/create agar tidak bentrok)
Route::get('/wisata/{wisata}', [WisataController::class, 'show'])->name('wisata.show');

require __DIR__.'/auth.php';
