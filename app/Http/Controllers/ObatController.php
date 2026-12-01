<?php

namespace App\Http\Controllers; // lokasi controller

use App\Models\Obat; // model obat
use Illuminate\Http\Request; // data dari form atau URL
use Illuminate\Support\Facades\Storage; // untuk mengelola file upload

class ObatController extends Controller // controller CRUD obat
{ // awal class
    public function index(Request $request) // LIHAT: daftar obat
    { // awal fungsi
        $query = Obat::query(); // siapkan query tabel obat

        if ($request->filled('cari')) { // kalau kotak pencarian diisi
            $query->where('nama_obat', 'like', '%' . $request->cari . '%'); // cari berdasarkan nama
        } // akhir pencarian

        if ($request->filled('kategori')) { // kalau filter kategori dipilih
            $query->where('kategori', $request->kategori); // tampilkan kategori itu saja
        } // akhir filter

        $obat = $query->orderBy('nama_obat')->paginate(10)->withQueryString(); // urut nama, 10 per halaman
        $daftarKategori = Obat::distinct()->orderBy('kategori')->pluck('kategori'); // daftar kategori unik untuk filter

        return view('obat.index', compact('obat', 'daftarKategori')); // tampilkan halaman daftar
    } // akhir fungsi

    public function create() // TAMBAH: tampilkan form kosong
    { // awal fungsi
        return $this->form(new Obat()); // buka form dengan data kosong
    } // akhir fungsi

    public function store(Request $request) // TAMBAH: simpan data baru
    { // awal fungsi
        $data = $this->validasi($request); // validasi input

        if ($request->hasFile('foto')) { // kalau ada foto yang diupload
            $data['foto'] = $request->file('foto')->store('obat', 'public'); // simpan file ke storage/app/public/obat
        } // akhir upload

        Obat::create($data); // simpan ke database

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    public function edit(Obat $obat) // UBAH: tampilkan form berisi data lama
    { // awal fungsi
        return $this->form($obat); // pakai form yang sama dengan tambah
    } // akhir fungsi

    public function update(Request $request, Obat $obat) // UBAH: simpan perubahan
    { // awal fungsi
        $data = $this->validasi($request); // validasi input

        if ($request->hasFile('foto')) { // kalau foto diganti
            if ($obat->foto) { // dan sebelumnya sudah punya foto
                Storage::disk('public')->delete($obat->foto); // hapus foto lama
            } // akhir hapus foto lama
            $data['foto'] = $request->file('foto')->store('obat', 'public'); // simpan foto baru
        } else { // kalau tidak upload foto
            unset($data['foto']); // jangan ubah foto lama
        } // akhir pengecekan foto

        $obat->update($data); // perbarui database

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diubah.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    public function destroy(Obat $obat) // HAPUS: hapus obat
    { // awal fungsi
        if ($obat->kunjungan()->exists()) { // kalau obat pernah dipakai di kunjungan
            return back()->with('error', 'Obat tidak bisa dihapus karena sudah ada di riwayat kunjungan.'); // batalkan penghapusan
        } // akhir pengecekan

        if ($obat->foto) { // kalau punya foto
            Storage::disk('public')->delete($obat->foto); // hapus file fotonya
        } // akhir hapus foto

        $obat->delete(); // hapus dari database

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    private function form(Obat $obat) // menyiapkan data untuk form tambah dan ubah
    { // awal fungsi
        return view('obat.form', [ // buka view form
            'obat' => $obat, // data obat
            'daftarKategori' => Obat::distinct()->orderBy('kategori')->pluck('kategori'), // saran pilihan kategori
        ]); // akhir data view
    } // akhir fungsi

    private function validasi(Request $request): array // aturan validasi untuk tambah dan ubah
    { // awal fungsi
        return $request->validate([ // kalau gagal, otomatis kembali ke form
            'nama_obat' => ['required', 'string', 'max:100'], // wajib
            'kategori' => ['required', 'string', 'max:50'], // wajib
            'jumlah_stok' => ['required', 'integer', 'min:0'], // angka, tidak boleh minus
            'satuan' => ['required', 'string', 'max:20'], // wajib
            'tanggal_kadaluarsa' => ['required', 'date'], // wajib berupa tanggal
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // boleh kosong, harus gambar, maksimal 2 MB
        ]); // akhir aturan
    } // akhir fungsi
} // akhir class
