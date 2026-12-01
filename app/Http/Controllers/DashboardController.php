<?php

namespace App\Http\Controllers; // lokasi controller

use App\Models\Kunjungan; // model kunjungan
use App\Models\Obat; // model obat
use App\Models\Siswa; // model siswa

class DashboardController extends Controller // controller halaman dashboard
{ // awal class
    public function index() // menampilkan statistik
    { // awal fungsi
        return view('dashboard', [ // buka view dashboard sambil mengirim data
            'totalSiswa' => Siswa::count(), // hitung semua siswa
            'totalObat' => Obat::count(), // hitung semua obat
            'totalKunjungan' => Kunjungan::count(), // hitung semua kunjungan
            'kunjunganHariIni' => Kunjungan::whereDate('tanggal_kunjungan', today())->count(), // hitung kunjungan hari ini
            'obatTerbanyak' => Obat::has('kunjungan') // hanya obat yang pernah diberikan
                ->withSum('kunjungan', 'jumlah_obat') // jumlahkan obat yang keluar
                ->orderByDesc('kunjungan_sum_jumlah_obat') // urutkan dari yang terbanyak
                ->take(5) // ambil 5 teratas
                ->get(), // jalankan query
            'stokMenipis' => Obat::where('jumlah_stok', '<=', 10)->orderBy('jumlah_stok')->get(), // obat dengan stok 10 ke bawah
            'hampirKadaluarsa' => Obat::whereDate('tanggal_kadaluarsa', '<=', today()->addDays(30)) // kadaluarsa dalam 30 hari atau sudah lewat
                ->orderBy('tanggal_kadaluarsa') // yang paling dekat di atas
                ->get(), // jalankan query
            'kunjunganTerbaru' => Kunjungan::with(['siswa', 'obat']) // ambil sekalian data siswa dan obat
                ->latest('tanggal_kunjungan') // urutkan dari tanggal terbaru
                ->latest('id') // kalau tanggalnya sama, yang terakhir diinput di atas
                ->take(5) // ambil 5 saja
                ->get(), // jalankan query
        ]); // akhir data view
    } // akhir fungsi
} // akhir class
