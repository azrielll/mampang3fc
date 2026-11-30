<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [App\Http\Controllers\PublicController::class, 'home'])->name('home');
Route::get('/berita', [App\Http\Controllers\PublicController::class, 'berita'])->name('public.berita');
Route::get('/berita/{slug}', [App\Http\Controllers\PublicController::class, 'beritaDetail'])->name('public.berita.detail');
Route::get('/jadwal', [App\Http\Controllers\PublicController::class, 'jadwal'])->name('public.jadwal');
Route::get('/pertandingan', [App\Http\Controllers\PublicController::class, 'pertandingan'])->name('public.pertandingan');
Route::get('/pemain', [App\Http\Controllers\PublicController::class, 'searchSiswa'])->name('public.pemain.search');
Route::get('/pemain/{id}', [App\Http\Controllers\PublicController::class, 'profilSiswa'])->name('public.pemain.profil');
Route::get('/prestasi', [App\Http\Controllers\PublicController::class, 'prestasi'])->name('public.prestasi');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('siswa', App\Http\Controllers\Admin\SiswaController::class);
    Route::resource('pelatih', App\Http\Controllers\Admin\PelatihController::class);
    Route::resource('jadwal', App\Http\Controllers\Admin\JadwalController::class);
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
});

// Pelatih Routes
Route::prefix('pelatih')->name('pelatih.')->middleware('role:pelatih')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Pelatih\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa', [App\Http\Controllers\Pelatih\SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/{id}', [App\Http\Controllers\Pelatih\SiswaController::class, 'show'])->name('siswa.show');
    Route::get('/jadwal', [App\Http\Controllers\Pelatih\JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/presensi', [App\Http\Controllers\Pelatih\PresensiController::class, 'index'])->name('presensi.index');
    Route::get('/presensi/{jadwal}', [App\Http\Controllers\Pelatih\PresensiController::class, 'show'])->name('presensi.show');
    Route::post('/presensi/{jadwal}', [App\Http\Controllers\Pelatih\PresensiController::class, 'store'])->name('presensi.store');
    Route::resource('penilaian', App\Http\Controllers\Pelatih\PenilaianController::class)->except(['edit', 'update', 'destroy']);
});

// Orang Tua Routes
Route::prefix('orangtua')->name('orangtua.')->middleware('role:orang_tua')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\OrangTua\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/anak/{id}', [App\Http\Controllers\OrangTua\DashboardController::class, 'showAnak'])->name('anak.show');
    Route::get('/anak', [App\Http\Controllers\OrangTua\DashboardController::class, 'index'])->name('anak.index');
});