<?php

return [ // pesan validasi dalam Bahasa Indonesia
    'required' => ':attribute wajib diisi.', // kolom kosong
    'string' => ':attribute harus berupa teks.', // bukan teks
    'integer' => ':attribute harus berupa angka bulat.', // bukan angka
    'date' => ':attribute harus berupa tanggal yang benar.', // bukan tanggal
    'email' => ':attribute harus berupa alamat email.', // bukan email
    'unique' => ':attribute sudah digunakan.', // data kembar
    'exists' => ':attribute yang dipilih tidak ditemukan.', // tidak ada di database
    'in' => ':attribute yang dipilih tidak valid.', // di luar pilihan
    'image' => ':attribute harus berupa gambar.', // bukan gambar
    'mimes' => ':attribute harus berformat: :values.', // format file salah
    'uploaded' => ':attribute gagal diupload. Coba file yang lebih kecil.', // upload gagal
    'regex' => ':attribute tidak valid. Isi angka saja, 8 sampai 15 digit.', // format nomor HP salah
    'confirmed' => 'Konfirmasi :attribute tidak cocok.', // password tidak sama
    'current_password' => 'Password saat ini salah.', // password lama salah
    'lowercase' => ':attribute harus huruf kecil.', // harus huruf kecil
    'max' => [ // batas maksimal
        'numeric' => ':attribute maksimal :max.', // untuk angka
        'string' => ':attribute maksimal :max karakter.', // untuk teks
        'file' => ':attribute maksimal :max KB.', // untuk file
    ], // akhir max
    'min' => [ // batas minimal
        'numeric' => ':attribute minimal :min.', // untuk angka
        'string' => ':attribute minimal :min karakter.', // untuk teks
    ], // akhir min
    'attributes' => [ // nama kolom yang lebih enak dibaca
        'nama' => 'Nama', // nama
        'kelas' => 'Kelas', // kelas
        'jurusan' => 'Jurusan', // jurusan
        'jenis_kelamin' => 'Jenis kelamin', // jenis kelamin
        'no_hp' => 'Nomor HP', // nomor HP
        'nama_obat' => 'Nama obat', // nama obat
        'kategori' => 'Kategori', // kategori
        'jumlah_stok' => 'Jumlah stok', // stok
        'satuan' => 'Satuan', // satuan
        'tanggal_kadaluarsa' => 'Tanggal kadaluarsa', // kadaluarsa
        'foto' => 'Foto', // foto
        'siswa_id' => 'Siswa', // siswa
        'obat_id' => 'Obat', // obat
        'tanggal_kunjungan' => 'Tanggal kunjungan', // tanggal
        'keluhan' => 'Keluhan', // keluhan
        'jumlah_obat' => 'Jumlah obat', // jumlah
    ], // akhir attributes
]; // akhir daftar
