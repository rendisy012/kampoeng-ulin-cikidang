<?php

use Illuminate\Support\Facades\Route;
use App\Models\Villa;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\adminweb\DashboardController as AdminWebDashboard;
use App\Http\Controllers\adminweb\AdminWebCmsController; 
use App\Http\Controllers\adminresto\DashboardController as AdminRestoDashboard;
use App\Http\Controllers\adminresto\MenuController as AdminRestoMenu;
use App\Http\Controllers\adminresto\RestoSettingController;
use App\Http\Controllers\Public\RestaurantPublicController;
use App\Http\Controllers\Public\VillaPublicController;

// Controller User/tamu
use App\Http\Controllers\user\ProfileController;
use App\Http\Controllers\user\UserReviewController;

// Controller Admin Villa
use App\Http\Controllers\adminvilla\DashboardController;
use App\Http\Controllers\adminvilla\KatalogVillaController;
use App\Http\Controllers\adminvilla\ReservasiVillaController;
use App\Http\Controllers\adminvilla\FacilityController;
use App\Http\Controllers\adminvilla\ReportSettingController;
use App\Http\Controllers\adminvilla\AddonController; // Controller Add-on Admin Villa

/*
|--------------------------------------------------------------------------
| 1. PUBLIK (GUEST & USER)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Resto Publik
Route::get('/restoran', [RestaurantPublicController::class, 'index'])->name('restoran.index');
Route::get('/restoran/{id}', [RestaurantPublicController::class, 'show'])->name('restoran.show');

// Halaman Daftar Villa Publik
Route::get('/daftar-villa', [VillaPublicController::class, 'index'])->name('villas.index');

// Halaman Detail Villa Publik
Route::get('/villa/{id}', [VillaPublicController::class, 'show'])->name('villas.show');

// RUTE WEBHOOK 
Route::post('/api/midtrans/notification', [VillaPublicController::class, 'handleWebhook']);

// Rute Reservasi (Wajib Login / Auth)
Route::middleware('auth')->group(function () {
    Route::get('/reservasi/villa/{id}', [VillaPublicController::class, 'createReservation'])->name('reservasi.villa');
    Route::post('/reservasi/villa/{id}', [VillaPublicController::class, 'storeReservation'])->name('reservasi.store');
    Route::get('/reservasi/{id}/payment', [VillaPublicController::class, 'paymentPage'])->name('reservasi.payment');
    Route::post('/reservasi/{id}/payment', [VillaPublicController::class, 'processPayment'])->name('reservasi.processPayment');
});

/*
|--------------------------------------------------------------------------
| 2. AUTENTIKASI (LOGIN, REGISTER & FORGOT PASSWORD)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Rute Lupa Password
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');

    // 1. Form Tampilan Reset Password (diakses dari link email)
    Route::get('/reset-password/{token}', function ($token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');

    // 2. Proses Update Password Baru di Database
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| 3. DASHBOARD / PANEL MULTI ROLE (HARUS LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // A. Profile Customer / User
    Route::middleware('role:user')->prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');
        Route::get('/reservasi/{id}/invoice', [ProfileController::class, 'downloadInvoice'])->name('reservasi.invoice');
        // Rute untuk Menyimpan Ulasan (Review) Pengguna
        Route::post('/review', [UserReviewController::class, 'store'])->name('review.store');
    });

    // B. Panel Admin Web (Termasuk CMS Beranda / Home)
    Route::middleware('role:admin_web')->prefix('admin-web')->name('adminweb.')->group(function () {
        Route::get('/dashboard', [AdminWebDashboard::class, 'index'])->name('dashboard');

        // 1. CMS Tentang Kami
        Route::get('/tentang-kami', [AdminWebCmsController::class, 'editTentang'])->name('tentang.edit');
        Route::put('/tentang-kami', [AdminWebCmsController::class, 'updateTentang'])->name('tentang.update');

        // 2. CMS Tiket & Jam Operasional
        Route::get('/tiket-jam', [AdminWebCmsController::class, 'editTiket'])->name('tiket.edit');
        Route::put('/tiket-jam', [AdminWebCmsController::class, 'updateTiket'])->name('tiket.update');

        // 3. CMS Fasilitas Lengkap
        Route::get('/fasilitas', [AdminWebCmsController::class, 'indexFasilitas'])->name('fasilitas.index');
        Route::post('/fasilitas', [AdminWebCmsController::class, 'storeFasilitas'])->name('fasilitas.store');
        Route::put('/fasilitas/{id}', [AdminWebCmsController::class, 'updateFasilitas'])->name('fasilitas.update');
        Route::delete('/fasilitas/{id}', [AdminWebCmsController::class, 'destroyFasilitas'])->name('fasilitas.destroy');

        // 4. CMS Paket Aktivitas
        Route::get('/paket-aktivitas', [AdminWebCmsController::class, 'indexPaket'])->name('paket.index');
        Route::post('/paket-aktivitas', [AdminWebCmsController::class, 'storePaket'])->name('paket.store');
        Route::put('/paket-aktivitas/{id}', [AdminWebCmsController::class, 'updatePaket'])->name('paket.update');
        Route::delete('/paket-aktivitas/{id}', [AdminWebCmsController::class, 'destroyPaket'])->name('paket.destroy');

        // 5. CMS Berita & Cerita
        Route::get('/berita', [AdminWebCmsController::class, 'indexBerita'])->name('berita.index');
        Route::post('/berita', [AdminWebCmsController::class, 'storeBerita'])->name('berita.store');
        Route::put('/berita/{id}', [AdminWebCmsController::class, 'updateBerita'])->name('berita.update');
        Route::delete('/berita/{id}', [AdminWebCmsController::class, 'destroyBerita'])->name('berita.destroy');
    });

    // C. Panel Admin Resto
    Route::middleware('role:admin_resto')->prefix('admin-resto')->name('adminresto.')->group(function () {
        Route::get('/dashboard', [AdminRestoDashboard::class, 'index'])->name('dashboard');

        Route::get('/menu', [AdminRestoMenu::class, 'index'])->name('menu.index');
        Route::post('/menu', [AdminRestoMenu::class, 'store'])->name('menu.store');
        Route::put('/menu/{id}', [AdminRestoMenu::class, 'update'])->name('menu.update');
        Route::delete('/menu/{id}', [AdminRestoMenu::class, 'destroy'])->name('menu.destroy');

        Route::get('/settings', [RestoSettingController::class, 'edit'])->name('settings.index');
        Route::put('/settings', [RestoSettingController::class, 'update'])->name('settings.update');
    });

    // D. Panel Admin Villa
    Route::prefix('admin/villa')->name('adminvilla.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Katalog Villa
        Route::get('/catalog', [KatalogVillaController::class, 'index'])->name('catalog.index');
        Route::post('/catalog', [KatalogVillaController::class, 'store'])->name('catalog.store');
        Route::put('/catalog/{id}', [KatalogVillaController::class, 'update'])->name('catalog.update');
        Route::delete('/catalog/{id}', [KatalogVillaController::class, 'destroy'])->name('catalog.destroy');

        // Reservasi
        Route::get('/reservations', [ReservasiVillaController::class, 'index'])->name('reservations.index');
        Route::patch('/reservations/{id}', [ReservasiVillaController::class, 'updateStatus'])->name('reservations.update');
        Route::delete('/reservations/{id}', [ReservasiVillaController::class, 'destroy'])->name('reservations.destroy');

        // Fasilitas Villa
        Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
        Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
        Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

        // 🌟 Kelola Add-on & Paket Tambahan (Admin Villa)
        Route::get('/addons', [AddonController::class, 'index'])->name('addons.index');
        Route::post('/addons', [AddonController::class, 'store'])->name('addons.store');
        Route::put('/addons/{id}', [AddonController::class, 'update'])->name('addons.update');
        Route::delete('/addons/{id}', [AddonController::class, 'destroy'])->name('addons.destroy');

        // Laporan Pendapatan & Pengaturan Akun
        Route::get('/reports', [ReportSettingController::class, 'indexReports'])->name('reports.index');
        Route::get('/settings', [ReportSettingController::class, 'indexSettings'])->name('settings.account');
        Route::post('/settings/update', [ReportSettingController::class, 'updateAccount'])->name('settings.update');

        // Rute Scanner QR Code & API Check-In/Out
        Route::get('/scanner', function () {
            return view('adminvilla.scanner');
        })->name('scanner');

        Route::post('/api/scan-checkin', [ReservasiVillaController::class, 'scanCheckin'])->name('scanner.process');
        Route::post('/api/konfirmasi-checkin/{id}', [ReservasiVillaController::class, 'konfirmasiCheckin'])->name('scanner.confirm');
        Route::post('/api/checkout/{id}', [ReservasiVillaController::class, 'processCheckout'])->name('reservation.checkout');
    });

});