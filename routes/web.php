<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GerejaController;
use App\Http\Controllers\Admin\JemaatController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\Admin\StrukturOrganisasiController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// ==================== HALAMAN PUBLIK (TANPA LOGIN) ====================
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');


// Halaman Terpisah Menu Tentang
Route::prefix('tentang')->name('public.tentang.')->group(function () {
    Route::get('/profil-gereja', [PublicController::class, 'profilGereja'])->name('profil');
    Route::get('/visi-misi', [PublicController::class, 'visiMisi'])->name('visi-misi');
    Route::get('/struktur-organisasi', [PublicController::class, 'strukturOrganisasi'])->name('struktur');
});


Route::prefix('informasi')->name('public.')->group(function () {
    Route::get('/15-gereja', [PublicController::class, 'gerejaIndex'])->name('gereja.index');
    Route::get('/15-gereja/{slug}', [PublicController::class, 'gerejaShow'])->name('gereja.show');
    Route::get('/data-jemaat', [PublicController::class, 'jemaatIndex'])->name('jemaat.index');
    Route::get('/data-kegiatan', [PublicController::class, 'kegiatanIndex'])->name('kegiatan.index');
    Route::get('/data-kegiatan/{slug}', [PublicController::class, 'kegiatanShow'])->name('kegiatan.show');
    Route::get('/data-pengurus', [PublicController::class, 'pengurusIndex'])->name('pengurus.index');
});

// ==================== AUTENTIKASI ADMIN ====================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== DASHBOARD ADMIN (TERPROTEKSI) ====================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin_klasis,admin_gereja'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Akses Admin Klasis & Admin Gereja (Terisolasi per gereja)
    Route::resource('jemaat', JemaatController::class)->except(['show']);

    // Akses Admin Klasis & Admin Gereja (Terisolasi per gereja)
    Route::resource('jemaat', JemaatController::class)->except(['show']);
    Route::resource('kegiatan', KegiatanController::class)->except(['show']);
    Route::resource('pengurus', PengurusController::class)->except(['show'])->parameters([
        'pengurus' => 'pengurus',
    ]);

    // Laporan & Statistik
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');

    // Khusus Admin Klasis
    Route::middleware('role:admin_klasis')->group(function () {
        Route::resource('gereja', GerejaController::class)->except(['show']);
        Route::resource('struktur', StrukturOrganisasiController::class)->except(['show']);
        Route::resource('users', UserManagementController::class)->except(['show']);
        Route::get('/pengaturan-website', [WebsiteSettingController::class, 'index'])->name('settings.index');
        Route::put('/pengaturan-website', [WebsiteSettingController::class, 'update'])->name('settings.update');
    });
});