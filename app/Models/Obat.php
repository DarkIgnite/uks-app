<?php

namespace App\Models; // lokasi model

use Illuminate\Database\Eloquent\Model; // class dasar Eloquent ORM
use Illuminate\Database\Eloquent\Relations\HasMany; // tipe relasi satu ke banyak

class Obat extends Model // model untuk data obat
{ // awal class
    protected $table = 'obat'; // nama tabel di database

    protected $fillable = [ // kolom yang boleh diisi dari form
        'nama_obat', // nama obat
        'kategori', // kategori
        'jumlah_stok', // jumlah stok
        'satuan', // satuan
        'tanggal_kadaluarsa', // tanggal kadaluarsa
        'foto', // lokasi foto
    ]; // akhir daftar fillable

    protected $casts = [ // ubah tipe data otomatis
        'tanggal_kadaluarsa' => 'date', // supaya bisa diformat dan dibandingkan seperti tanggal
        'jumlah_stok' => 'integer', // pastikan berupa angka
    ]; // akhir casts

    public function kunjungan(): HasMany // relasi: 1 obat bisa diberikan di banyak kunjungan
    { // awal fungsi
        return $this->hasMany(Kunjungan::class); // dihubungkan lewat kolom obat_id
    } // akhir fungsi
} // akhir class
