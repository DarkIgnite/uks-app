<?php

namespace App\Models; // lokasi model

use Illuminate\Database\Eloquent\Model; // class dasar Eloquent ORM
use Illuminate\Database\Eloquent\Relations\HasMany; // tipe relasi satu ke banyak

class Siswa extends Model // model untuk data siswa
{ // awal class
    protected $table = 'siswa'; // nama tabel di database

    protected $fillable = [ // kolom yang boleh diisi dari form
        'nama', // nama siswa
        'kelas', // kelas
        'jurusan', // jurusan
        'jenis_kelamin', // jenis kelamin
        'no_hp', // nomor HP
    ]; // akhir daftar fillable

    public function kunjungan(): HasMany // relasi: 1 siswa punya banyak kunjungan
    { // awal fungsi
        return $this->hasMany(Kunjungan::class); // dihubungkan lewat kolom siswa_id
    } // akhir fungsi
} // akhir class
