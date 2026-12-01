<?php

namespace Database\Seeders; // lokasi seeder

use App\Models\Obat; // model obat
use Illuminate\Database\Seeder; // class dasar seeder

class ObatSeeder extends Seeder // seeder data obat
{ // awal class
    public function run(): void // isi data
    { // awal fungsi
        $data = [ // urutan: nama, kategori, stok, satuan
            ['Paracetamol', 'Obat Demam', 50, 'tablet'], // obat 1
            ['Antasida', 'Obat Maag', 30, 'tablet'], // obat 2
            ['Plester Luka', 'Perlengkapan P3K', 100, 'pcs'], // obat 3
        ]; // akhir daftar obat

        foreach ($data as [$nama, $kategori, $stok, $satuan]) { // ulangi untuk setiap obat
            Obat::create([ // simpan ke tabel obat
                'nama_obat' => $nama, // nama obat
                'kategori' => $kategori, // kategori
                'jumlah_stok' => $stok, // stok
                'satuan' => $satuan, // satuan
                'tanggal_kadaluarsa' => now()->addYear(), // contoh: kadaluarsa 1 tahun lagi
            ]); // akhir simpan
        } // akhir perulangan
    } // akhir fungsi
} // akhir class
