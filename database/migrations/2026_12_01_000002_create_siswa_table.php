<?php

use Illuminate\Database\Migrations\Migration; // class dasar untuk migration
use Illuminate\Database\Schema\Blueprint; // dipakai untuk mendefinisikan kolom
use Illuminate\Support\Facades\Schema; // dipakai untuk membuat tabel

return new class extends Migration // migration tanpa nama class
{ // awal class
    public function up(): void // dijalankan saat php artisan migrate
    { // awal fungsi up
        Schema::create('siswa', function (Blueprint $table) { // buat tabel siswa
            $table->id(); // primary key id (angka otomatis)
            $table->string('nama', 100); // nama lengkap siswa
            $table->string('kelas', 20); // contoh: XI PPLG 1
            $table->string('jurusan', 50); // contoh: PPLG
            $table->enum('jenis_kelamin', ['L', 'P']); // L = laki-laki, P = perempuan
            $table->string('no_hp', 15); // nomor HP siswa atau orang tua
            $table->timestamps(); // kolom created_at dan updated_at
        }); // selesai membuat tabel
    } // akhir fungsi up

    public function down(): void // dijalankan saat rollback
    { // awal fungsi down
        Schema::dropIfExists('siswa'); // hapus tabel siswa
    } // akhir fungsi down
}; // akhir class
