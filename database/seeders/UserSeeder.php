<?php

namespace Database\Seeders; // lokasi seeder

use App\Models\User; // model akun
use Illuminate\Database\Seeder; // class dasar seeder
use Illuminate\Support\Facades\Hash; // untuk mengenkripsi password

class UserSeeder extends Seeder // seeder akun login
{ // awal class
    public function run(): void // isi data
    { // awal fungsi
        User::create([ // buat akun admin
            'name' => 'Admin UKS', // nama
            'email' => 'admin@uks.test', // email untuk login
            'password' => Hash::make('password'), // password disimpan terenkripsi
            'role' => 'admin', // hak akses penuh
        ]); // akhir akun admin

        User::create([ // buat akun petugas biasa
            'name' => 'Petugas UKS', // nama
            'email' => 'petugas@uks.test', // email untuk login
            'password' => Hash::make('password'), // password disimpan terenkripsi
            'role' => 'user', // hak akses terbatas
        ]); // akhir akun petugas
    } // akhir fungsi
} // akhir class
