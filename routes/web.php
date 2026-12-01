<?php

use App\Http\Controllers\DashboardController; // controller dashboard
use App\Http\Controllers\KunjunganController; // controller kunjungan
use App\Http\Controllers\ObatController; // controller obat
use App\Http\Controllers\ProfileController; // controller profil (bawaan Breeze)
use App\Http\Controllers\SiswaController; // controller siswa
use Illuminate\Support\Facades\Route; // untuk membuat alamat URL

Route::get('/', function () { // halaman utama
    return redirect()->route('login'); // langsung arahkan ke halaman login
}); // akhir route

Route::middleware('auth')->group(function () { // semua di dalam sini wajib login
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // dashboard statistik

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); // form profil
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); // simpan profil
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); // hapus akun

    Route::middleware('admin')->group(function () { // khusus admin
        Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'siswa'])->except(['index', 'show']); // tambah, ubah, hapus siswa
        Route::resource('obat', ObatController::class)->parameters(['obat' => 'obat'])->except(['index', 'show']); // tambah, ubah, hapus obat
        Route::resource('kunjungan', KunjunganController::class)->parameters(['kunjungan' => 'kunjungan'])->only(['edit', 'update', 'destroy']); // ubah dan hapus kunjungan
    }); // akhir khusus admin

    Route::resource('siswa', SiswaController::class)->parameters(['siswa' => 'siswa'])->only(['index', 'show']); // lihat siswa (semua akun)
    Route::resource('obat', ObatController::class)->only(['index']); // lihat obat (semua akun)
    Route::get('/kunjungan/export/pdf', [KunjunganController::class, 'exportPdf'])->name('kunjungan.pdf'); // download PDF
    Route::get('/kunjungan/export/excel', [KunjunganController::class, 'exportExcel'])->name('kunjungan.excel'); // download Excel
    Route::resource('kunjungan', KunjunganController::class)->only(['index', 'create', 'store']); // lihat dan tambah kunjungan (semua akun)
}); // akhir wajib login

require __DIR__ . '/auth.php'; // route login dan logout dari Breeze
