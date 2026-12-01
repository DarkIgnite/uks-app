<?php

use Illuminate\Database\Migrations\Migration; // class dasar untuk migration
use Illuminate\Database\Schema\Blueprint; // dipakai untuk mendefinisikan kolom
use Illuminate\Support\Facades\Schema; // dipakai untuk mengubah struktur database

return new class extends Migration // migration tanpa nama class
{ // awal class
    public function up(): void // dijalankan saat php artisan migrate
    { // awal fungsi up
        Schema::table('users', function (Blueprint $table) { // ubah tabel users yang sudah ada
            $table->enum('role', ['admin', 'user'])->default('user')->after('password'); // kolom role, bawaannya user
        }); // selesai mengubah tabel
    } // akhir fungsi up

    public function down(): void // dijalankan saat rollback
    { // awal fungsi down
        Schema::table('users', function (Blueprint $table) { // ubah tabel users
            $table->dropColumn('role'); // hapus kolom role
        }); // selesai mengubah tabel
    } // akhir fungsi down
}; // akhir class
