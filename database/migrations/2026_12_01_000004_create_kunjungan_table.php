<?php

use Illuminate\Database\Migrations\Migration; // class dasar untuk migration
use Illuminate\Database\Schema\Blueprint; // dipakai untuk mendefinisikan kolom
use Illuminate\Support\Facades\Schema; // dipakai untuk membuat tabel

return new class extends Migration // migration tanpa nama class
{ // awal class
    public function up(): void // dijalankan saat php artisan migrate
    { // awal fungsi up
        Schema::create('kunjungan', function (Blueprint $table) { // buat tabel kunjungan (tabel penghubung)
            $table->id(); // primary key id
            $table->foreignId('siswa_id')->constrained('siswa')->restrictOnDelete(); // relasi ke siswa, siswa yang punya riwayat tidak bisa dihapus
            $table->foreignId('obat_id')->constrained('obat')->restrictOnDelete(); // relasi ke obat, obat yang pernah dipakai tidak bisa dihapus
            $table->date('tanggal_kunjungan'); // tanggal siswa berkunjung
            $table->text('keluhan'); // keluhan yang dirasakan siswa
            $table->unsignedInteger('jumlah_obat')->default(1); // jumlah obat yang diberikan
            $table->timestamps(); // kolom created_at dan updated_at
        }); // selesai membuat tabel
    } // akhir fungsi up

    public function down(): void // dijalankan saat rollback
    { // awal fungsi down
        Schema::dropIfExists('kunjungan'); // hapus tabel kunjungan
    } // akhir fungsi down
}; // akhir class
