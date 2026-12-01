<?php

namespace Database\Seeders; // lokasi seeder

use App\Models\Siswa; // model siswa
use Illuminate\Database\Seeder; // class dasar seeder

class SiswaSeeder extends Seeder // seeder data siswa
{ // awal class
    public function run(): void // isi data
    { // awal fungsi
        $data = [ // urutan: nama, kelas, jurusan, jenis kelamin, no hp (contoh)
            ['Ahmad Fauzan', 'XI PPLG 1', 'PPLG', 'L', '081200000001'], // siswa 1
            ['Rizky Pratama', 'XI PPLG 2', 'PPLG', 'L', '081200000002'], // siswa 2
            ['Dinda Putri', 'XI PPLG 1', 'PPLG', 'P', '081200000003'], // siswa 3
        ]; // akhir daftar siswa

        foreach ($data as [$nama, $kelas, $jurusan, $jk, $noHp]) { // ulangi untuk setiap siswa
            Siswa::create([ // simpan ke tabel siswa
                'nama' => $nama, // nama
                'kelas' => $kelas, // kelas
                'jurusan' => $jurusan, // jurusan
                'jenis_kelamin' => $jk, // jenis kelamin
                'no_hp' => $noHp, // nomor HP
            ]); // akhir simpan
        } // akhir perulangan
    } // akhir fungsi
} // akhir class
