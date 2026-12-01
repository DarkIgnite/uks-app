<?php

use Illuminate\Database\Migrations\Migration; // class dasar untuk migration
use Illuminate\Database\Schema\Blueprint; // dipakai untuk mendefinisikan kolom
use Illuminate\Support\Facades\Schema; // dipakai untuk membuat tabel

return new class extends Migration // migration tanpa nama class
{ // awal class
    public function up(): void // dijalankan saat php artisan migrate
    { // awal fungsi up
        Schema::create('obat', function (Blueprint $table) { // buat tabel obat
            $table->id(); // primary key id
            $table->string('nama_obat', 100); // nama obat atau perlengkapan P3K
            $table->string('kategori', 50); // contoh: Obat Demam, Perlengkapan P3K
            $table->unsignedInteger('jumlah_stok')->default(0); // stok tersedia, tidak boleh minus
            $table->string('satuan', 20); // contoh: tablet, botol, pcs
            $table->date('tanggal_kadaluarsa'); // tanggal kadaluarsa
            $table->string('foto')->nullable(); // lokasi file foto (bonus upload), boleh kosong
            $table->timestamps(); // kolom created_at dan updated_at
        }); // selesai membuat tabel
    } // akhir fungsi up

    public function down(): void // dijalankan saat rollback
    { // awal fungsi down
        Schema::dropIfExists('obat'); // hapus tabel obat
    } // akhir fungsi down
}; // akhir class
