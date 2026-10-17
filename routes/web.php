<?php

use Illuminate\Support\Facades\Route;
use App\Models\Villa;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\RestaurantPublicController;
use App\Http\Controllers\Public\VillaPublicController;
use App\Http\Controllers\Public\RestoController; // <-- TAMBAHAN CONTROLLER BARU

// Controller User/tamu
use App\Http\Controllers\user\ProfileController;
use App\Http\Controllers\user\UserReviewController;

// Controller Admin Terpusat
use App\Http\Controllers\Admin\web\DashboardController as AdminWebDashboard;
use App\Http\Controllers\Admin\web\AdminWebCmsController; 
use App\Http\Controllers\Admin\resto\DashboardController as AdminRestoDashboard;
use App\Http\Controllers\Admin\resto\MenuController as AdminRestoMenu;
use App\Http\Controllers\Admin\resto\RestoSettingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\villa\KatalogVillaController;
use App\Http\Controllers\Admin\villa\ReservasiVillaController;
use App\Http\Controllers\Admin\villa\FacilityController;
use App\Http\Controllers\Admin\villa\ReportSettingController;
use App\Http\Controllers\Admin\villa\AddonController;
use App\Http\Controllers\Admin\villa\ServiceChatController;




/*
|--------------------------------------------------------------------------
| 1. PUBLIK (GUEST & USER)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Resto Publik
Route::get('/restoran', [RestoController::class, 'index'])->name('restoran.profile');
Route::get('/restoran/menu', [RestoController::class, 'menu'])->name('restoran.menu');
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

    //pusat layanan chet
    Route::post('/user/service/store', [App\Http\Controllers\user\ProfileController::class, 'storeServiceMessage'])->name('user.service.store');
    Route::get('/user/service/messages', [App\Http\Controllers\user\ProfileController::class, 'getServiceMessages'])->name('user.service.messages');
    Route::delete('/user/service/delete/{id}', [App\Http\Controllers\user\ProfileController::class, 'deleteServiceMessage'])->name('user.service.delete');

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

    Route::get('/reset-password/{token}', function ($token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');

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
        Route::post('/review', [UserReviewController::class, 'store'])->name('review.store');
        Route::post('/reservasi/{id}/cancel', [ProfileController::class, 'cancelReservation'])->name('reservasi.cancel');

        // RUTE SERVICE / LAPOR KENDALA TAMU (USER)
        Route::post('/service/store', function (\Illuminate\Http\Request $request) {
            $request->validate([
                'message' => 'nullable|string|max:1000',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            ]);

            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('service-photos', 'public');
            }

            $tableName = \Illuminate\Support\Facades\Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';

            \Illuminate\Support\Facades\DB::table($tableName)->insert([
                'user_id' => auth()->id(),
                'message' => $request->message ?? '[Mengirim Lampiran Foto]',
                'photo' => $photoPath,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Laporan kendala berhasil dikirim.');
        })->name('service.store');

        // RUTE HAPUS PESAN CHAT OLEH USER
        Route::delete('/service/delete/{id}', function ($id) {
            $tableName = \Illuminate\Support\Facades\Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';
            \Illuminate\Support\Facades\DB::table($tableName)
                ->where('id', $id)
                ->where('user_id', auth()->id())
                ->delete();
            return response()->json(['success' => true]);
        })->name('service.delete');
    });

    // B. SATU PANEL ADMIN TERPUSAT (ROLE: admin)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        
        // Dashboard Admin Utama Terpusat
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

        // --- B.1 SUB-MENU ADMIN WEB (CMS) ---
        Route::prefix('web')->name('web.')->group(function () {
            Route::get('/tentang-kami', [AdminWebCmsController::class, 'editTentang'])->name('tentang.edit');
            Route::put('/tentang-kami', [AdminWebCmsController::class, 'updateTentang'])->name('tentang.update');
            Route::get('/tiket-jam', [AdminWebCmsController::class, 'editTiket'])->name('tiket.edit');
            Route::put('/tiket-jam', [AdminWebCmsController::class, 'updateTiket'])->name('tiket.update');
            Route::get('/fasilitas', [AdminWebCmsController::class, 'indexFasilitas'])->name('fasilitas.index');
            Route::post('/fasilitas', [AdminWebCmsController::class, 'storeFasilitas'])->name('fasilitas.store');
            Route::put('/fasilitas/{id}', [AdminWebCmsController::class, 'updateFasilitas'])->name('fasilitas.update');
            Route::delete('/fasilitas/{id}', [AdminWebCmsController::class, 'destroyFasilitas'])->name('fasilitas.destroy');
            Route::get('/paket-aktivitas', [AdminWebCmsController::class, 'indexPaket'])->name('paket.index');
            Route::post('/paket-aktivitas', [AdminWebCmsController::class, 'storePaket'])->name('paket.store');
            Route::put('/paket-aktivitas/{id}', [AdminWebCmsController::class, 'updatePaket'])->name('paket.update');
            Route::delete('/paket-aktivitas/{id}', [AdminWebCmsController::class, 'destroyPaket'])->name('paket.destroy');
            Route::get('/berita', [AdminWebCmsController::class, 'indexBerita'])->name('berita.index');
            Route::post('/berita', [AdminWebCmsController::class, 'storeBerita'])->name('berita.store');
            Route::put('/berita/{id}', [AdminWebCmsController::class, 'updateBerita'])->name('berita.update');
            Route::delete('/berita/{id}', [AdminWebCmsController::class, 'destroyBerita'])->name('berita.destroy');
        });

        // --- B.2 SUB-MENU ADMIN RESTO ---
        Route::prefix('resto')->name('resto.')->group(function () {
            Route::get('/menu', [AdminRestoMenu::class, 'index'])->name('menu.index');
            Route::post('/menu', [AdminRestoMenu::class, 'store'])->name('menu.store');
            Route::put('/menu/{id}', [AdminRestoMenu::class, 'update'])->name('menu.update');
            Route::delete('/menu/{id}', [AdminRestoMenu::class, 'destroy'])->name('menu.destroy');
            Route::get('/settings', [RestoSettingController::class, 'edit'])->name('settings.index');
            Route::put('/settings', [RestoSettingController::class, 'update'])->name('settings.update');
        });

        // --- B.3 SUB-MENU ADMIN VILLA & RESERVASI ---
        Route::prefix('villa')->name('villa.')->group(function () {
            // Katalog Villa
            Route::get('/catalog', [KatalogVillaController::class, 'index'])->name('catalog.index');
            Route::post('/catalog', [KatalogVillaController::class, 'store'])->name('catalog.store');
            Route::put('/catalog/{id}', [KatalogVillaController::class, 'update'])->name('catalog.update');
            Route::delete('/catalog/{id}', [KatalogVillaController::class, 'destroy'])->name('catalog.destroy');

            //pusat layanan
            // Rute Halaman Khusus Pusat Layanan & Kendala Tamu (Admin)
            Route::get('/service/manage', [App\Http\Controllers\Admin\villa\ServiceChatController::class, 'indexManagement'])->name('service.index');
            Route::get('/services/fetch', [ReservasiVillaController::class, 'fetch'])
            ->name('service.fetch');

            // Reservasi
            Route::get('/reservations', [ReservasiVillaController::class, 'index'])->name('reservations.index');
            Route::patch('/reservations/{id}', [ReservasiVillaController::class, 'updateStatus'])->name('reservations.update');
            Route::delete('/reservations/{id}', [ReservasiVillaController::class, 'destroy'])->name('reservations.destroy');

            // [TAMBAHAN BARU]: Konfirmasi Refund oleh Admin
            Route::post('/reservations/{id}/confirm-refund', [ReservasiVillaController::class, 'confirmRefund'])->name('reservations.confirm_refund');

            // Fasilitas Villa
            Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
            Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
            Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
            Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

            // Kelola Add-on & Paket Tambahan
            Route::get('/addons', [AddonController::class, 'index'])->name('addons.index');
            Route::post('/addons', [AddonController::class, 'store'])->name('addons.store');
            Route::put('/addons/{id}', [AddonController::class, 'update'])->name('addons.update');
            Route::delete('/addons/{id}', [AddonController::class, 'destroy'])->name('addons.destroy');

            // Laporan Pendapatan & Pengaturan Akun (TETAP SEPERTI ASLINYA: reports.index)
            Route::get('/reports', [ReportSettingController::class, 'indexReports'])->name('reports.index');
            Route::get('/reports-view', [ReportSettingController::class, 'indexReports'])->name('reports');
            Route::get('/settings', [ReportSettingController::class, 'indexSettings'])->name('settings.account');
            Route::put('/settings/update', [ReportSettingController::class, 'updateAccount'])->name('settings.update');

            // Rute Scanner QR Code & API Check-In/Out
            Route::get('/scanner', function () {
                return view('admin.villa.scanner');
            })->name('scanner');

            Route::post('/api/scan-checkin', [ReservasiVillaController::class, 'scanCheckin'])->name('scanner.process');
            Route::post('/api/konfirmasi-checkin/{id}', [ReservasiVillaController::class, 'konfirmasiCheckin'])->name('scanner.confirm');
            Route::post('/api/checkout/{id}', [ReservasiVillaController::class, 'processCheckout'])->name('reservation.checkout');

            // Rute Admin Membalas Kendala Tamu
            Route::post('/service/reply/{id}', function (\Illuminate\Http\Request $request, $id) {
                $request->validate([
                    'admin_reply' => 'required|string|max:1000',
                ]);

                $tableName = \Illuminate\Support\Facades\Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';

                \Illuminate\Support\Facades\DB::table($tableName)->where('id', $id)->update([
                    'admin_reply' => $request->admin_reply,
                    'status' => 'resolved',
                    'admin_replied_at' => now(),
                    'updated_at' => now(),
                ]);

                return back()->with('success', 'Balasan kendala berhasil dikirim ke tamu.');
            })->name('service.reply');

            // Rute Hapus Balasan Admin Saja
            Route::delete('/service/delete-reply/{id}', function ($id) {
                $tableName = \Illuminate\Support\Facades\Schema::hasTable('guest_services') ? 'guest_services' : 'complaints';
                \Illuminate\Support\Facades\DB::table($tableName)->where('id', $id)->update([
                    'admin_reply' => null,
                    'status' => 'pending'
                ]);
                return response()->json(['success' => true]);
            })->name('service.delete-reply');
        });

    });

});