<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/', [App\Http\Controllers\PublicController::class, 'home'])->name('home');
    Route::get('/berita', [App\Http\Controllers\PublicController::class, 'berita'])->name('public.berita');
    Route::get('/berita/{slug}', [App\Http\Controllers\PublicController::class, 'beritaDetail'])->name('public.berita.detail');
    Route::get('/jadwal', [App\Http\Controllers\PublicController::class, 'jadwal'])->name('public.jadwal');
    Route::get('/pertandingan', [App\Http\Controllers\PublicController::class, 'pertandingan'])->name('public.pertandingan');
    Route::get('/pemain', [App\Http\Controllers\PublicController::class, 'searchSiswa'])->name('public.pemain.search');
    Route::get('/pemain/{id}', [App\Http\Controllers\PublicController::class, 'profilSiswa'])->name('public.pemain.profil');
    Route::get('/prestasi', [App\Http\Controllers\PublicController::class, 'prestasi'])->name('public.prestasi');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['role:admin', 'password.changed'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('siswa', App\Http\Controllers\Admin\SiswaController::class);
    Route::resource('pelatih', App\Http\Controllers\Admin\PelatihController::class);
    Route::resource('jadwal', App\Http\Controllers\Admin\JadwalController::class);
    Route::post('/jadwal-rutin', [App\Http\Controllers\Admin\JadwalRutinController::class, 'store'])->name('jadwal-rutin.store');
    Route::put('/jadwal-rutin/{jadwalRutin}', [App\Http\Controllers\Admin\JadwalRutinController::class, 'update'])->name('jadwal-rutin.update');
    Route::delete('/jadwal-rutin/{jadwalRutin}', [App\Http\Controllers\Admin\JadwalRutinController::class, 'destroy'])->name('jadwal-rutin.destroy');
    Route::get('/presensi', [App\Http\Controllers\Admin\PresensiController::class, 'index'])->name('presensi.index');
    Route::get('/presensi/{jadwal}', [App\Http\Controllers\Admin\PresensiController::class, 'show'])->name('presensi.show');
    Route::post('/presensi/{jadwal}', [App\Http\Controllers\Admin\PresensiController::class, 'store'])->name('presensi.store');
    Route::get('/penilaian/create', [App\Http\Controllers\Admin\PenilaianController::class, 'create'])->name('penilaian.create');
    Route::post('/penilaian', [App\Http\Controllers\Admin\PenilaianController::class, 'store'])->name('penilaian.store');
    Route::resource('informasi', App\Http\Controllers\Admin\InformasiController::class);
    Route::resource('prestasi', App\Http\Controllers\Admin\PrestasiController::class);
    Route::resource('pertandingan', App\Http\Controllers\Admin\PertandinganController::class);
    Route::resource('riwayat-gol', App\Http\Controllers\Admin\RiwayatGolController::class);
    Route::get('/akses', [App\Http\Controllers\Admin\AksesController::class, 'index'])->name('akses.index');
    Route::get('/password', [App\Http\Controllers\Admin\ProfileController::class, 'editPassword'])->name('password.edit');
    Route::put('/password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('password.update');
});

// Pelatih Routes
Route::prefix('pelatih')->name('pelatih.')->middleware(['role:pelatih', 'password.changed'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Pelatih\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa', [App\Http\Controllers\Pelatih\SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/{id}', [App\Http\Controllers\Pelatih\SiswaController::class, 'show'])->name('siswa.show');
    Route::get('/jadwal', [App\Http\Controllers\Pelatih\JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/presensi', [App\Http\Controllers\Pelatih\PresensiController::class, 'index'])->name('presensi.index');
    Route::get('/presensi/{jadwal}', [App\Http\Controllers\Pelatih\PresensiController::class, 'show'])->name('presensi.show');
    Route::post('/presensi/{jadwal}', [App\Http\Controllers\Pelatih\PresensiController::class, 'store'])->name('presensi.store');
    Route::resource('penilaian', App\Http\Controllers\Pelatih\PenilaianController::class)->except(['edit', 'update', 'destroy']);
    Route::get('/password', [App\Http\Controllers\Pelatih\ProfileController::class, 'editPassword'])->name('password.edit');
    Route::put('/password', [App\Http\Controllers\Pelatih\ProfileController::class, 'updatePassword'])->name('password.update');
});