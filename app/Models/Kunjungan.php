<?php

namespace App\Models; // lokasi model

use Illuminate\Database\Eloquent\Model; // class dasar Eloquent ORM
use Illuminate\Database\Eloquent\Relations\BelongsTo; // tipe relasi "milik"

class Kunjungan extends Model // model untuk data kunjungan
{ // awal class
    protected $table = 'kunjungan'; // nama tabel di database

    protected $fillable = [ // kolom yang boleh diisi dari form
        'siswa_id', // siapa siswanya
        'obat_id', // obat apa yang diberikan
        'tanggal_kunjungan', // kapan berkunjung
        'keluhan', // keluhan siswa
        'jumlah_obat', // jumlah obat
    ]; // akhir daftar fillable

    protected $casts = [ // ubah tipe data otomatis
        'tanggal_kunjungan' => 'date', // supaya bisa diformat seperti tanggal
        'siswa_id' => 'integer', // pastikan berupa angka
        'obat_id' => 'integer', // pastikan berupa angka
        'jumlah_obat' => 'integer', // pastikan berupa angka
    ]; // akhir casts

    public function siswa(): BelongsTo // relasi: 1 kunjungan milik 1 siswa
    { // awal fungsi
        return $this->belongsTo(Siswa::class); // dihubungkan lewat kolom siswa_id
    } // akhir fungsi

    public function obat(): BelongsTo // relasi: 1 kunjungan memakai 1 obat
    { // awal fungsi
        return $this->belongsTo(Obat::class); // dihubungkan lewat kolom obat_id
    } // akhir fungsi
} // akhir class
