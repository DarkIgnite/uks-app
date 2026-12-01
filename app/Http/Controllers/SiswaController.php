<?php

namespace App\Http\Controllers; // lokasi controller

use App\Models\Siswa; // model siswa
use Illuminate\Http\Request; // data dari form atau URL

class SiswaController extends Controller // controller CRUD siswa
{ // awal class
    public function index(Request $request) // LIHAT: daftar siswa
    { // awal fungsi
        $query = Siswa::query(); // siapkan query tabel siswa

        if ($request->filled('cari')) { // kalau kotak pencarian diisi
            $query->where(function ($q) use ($request) { // kelompokkan kondisi pencarian
                $q->where('nama', 'like', '%' . $request->cari . '%') // cari berdasarkan nama
                    ->orWhere('no_hp', 'like', '%' . $request->cari . '%'); // atau berdasarkan nomor HP
            }); // akhir kelompok
        } // akhir pencarian

        if ($request->filled('kelas')) { // kalau filter kelas dipilih
            $query->where('kelas', $request->kelas); // tampilkan kelas itu saja
        } // akhir filter

        if ($request->filled('jurusan')) { // kalau filter jurusan dipilih
            $query->where('jurusan', $request->jurusan); // tampilkan jurusan itu saja
        } // akhir filter

        $siswa = $query->orderBy('nama')->paginate(10)->withQueryString(); // urut nama, 10 per halaman, filter tetap terbawa
        $daftarKelas = Siswa::distinct()->orderBy('kelas')->pluck('kelas'); // daftar kelas unik untuk pilihan filter
        $daftarJurusan = Siswa::distinct()->orderBy('jurusan')->pluck('jurusan'); // daftar jurusan unik

        return view('siswa.index', compact('siswa', 'daftarKelas', 'daftarJurusan')); // tampilkan halaman daftar
    } // akhir fungsi

    public function create() // TAMBAH: tampilkan form kosong
    { // awal fungsi
        return view('siswa.form', ['siswa' => new Siswa()]); // kirim siswa kosong ke form
    } // akhir fungsi

    public function store(Request $request) // TAMBAH: simpan data baru
    { // awal fungsi
        Siswa::create($this->validasi($request)); // validasi dulu, lalu simpan

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    public function show(Siswa $siswa) // LIHAT: detail siswa dan riwayat kunjungannya
    { // awal fungsi
        $riwayat = $siswa->kunjungan()->with('obat')->latest('tanggal_kunjungan')->get(); // ambil kunjungan milik siswa ini

        return view('siswa.show', compact('siswa', 'riwayat')); // tampilkan halaman detail
    } // akhir fungsi

    public function edit(Siswa $siswa) // UBAH: tampilkan form berisi data lama
    { // awal fungsi
        return view('siswa.form', compact('siswa')); // pakai form yang sama dengan tambah
    } // akhir fungsi

    public function update(Request $request, Siswa $siswa) // UBAH: simpan perubahan
    { // awal fungsi
        $siswa->update($this->validasi($request)); // validasi dulu, lalu perbarui

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diubah.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    public function destroy(Siswa $siswa) // HAPUS: hapus siswa
    { // awal fungsi
        if ($siswa->kunjungan()->exists()) { // kalau siswa punya riwayat kunjungan
            return back()->with('error', 'Siswa tidak bisa dihapus karena punya riwayat kunjungan.'); // batalkan penghapusan
        } // akhir pengecekan

        $siswa->delete(); // hapus dari database

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    private function validasi(Request $request): array // aturan validasi untuk tambah dan ubah
    { // awal fungsi
        return $request->validate([ // kalau gagal, otomatis kembali ke form dengan pesan error
            'nama' => ['required', 'string', 'max:100'], // wajib, maksimal 100 huruf
            'kelas' => ['required', 'string', 'max:20'], // wajib
            'jurusan' => ['required', 'string', 'max:50'], // wajib
            'jenis_kelamin' => ['required', 'in:L,P'], // hanya boleh L atau P
            'no_hp' => ['required', 'regex:/^[0-9]{8,15}$/'], // hanya angka, 8 sampai 15 digit
        ]); // akhir aturan
    } // akhir fungsi
} // akhir class
