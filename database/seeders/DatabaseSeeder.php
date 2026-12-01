<?php

namespace Database\Seeders; // lokasi seeder

use Illuminate\Database\Seeder; // class dasar seeder

class DatabaseSeeder extends Seeder // seeder utama
{ // awal class
    public function run(): void // dijalankan saat php artisan db:seed
    { // awal fungsi
        $this->call([ // jalankan seeder lain secara berurutan
            UserSeeder::class, // akun login
            SiswaSeeder::class, // contoh data siswa
            ObatSeeder::class, // contoh data obat
        ]); // akhir daftar seeder
    } // akhir fungsi
} // akhir class
