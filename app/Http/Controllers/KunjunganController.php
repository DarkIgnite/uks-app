<?php

namespace App\Http\Controllers; // lokasi controller

use App\Exports\KunjunganExport; // class untuk export Excel
use App\Models\Kunjungan; // model kunjungan
use App\Models\Obat; // model obat
use App\Models\Siswa; // model siswa
use Barryvdh\DomPDF\Facade\Pdf; // library pembuat PDF
use Illuminate\Http\Request; // data dari form atau URL
use Maatwebsite\Excel\Facades\Excel; // library pembuat Excel

class KunjunganController extends Controller // controller CRUD kunjungan
{ // awal class
    public function index(Request $request) // LIHAT: daftar kunjungan
    { // awal fungsi
        $kunjungan = $this->cariKunjungan($request)->paginate(10)->withQueryString(); // data sesuai filter, 10 per halaman

        return view('kunjungan.index', compact('kunjungan')); // tampilkan halaman daftar
    } // akhir fungsi

    public function create() // TAMBAH: tampilkan form kosong
    { // awal fungsi
        return $this->form(new Kunjungan()); // buka form dengan data kosong
    } // akhir fungsi

    public function store(Request $request) // TAMBAH: simpan kunjungan baru
    { // awal fungsi
        $data = $this->validasi($request); // validasi input
        $obat = Obat::findOrFail($data['obat_id']); // ambil obat yang dipilih

        if ($data['jumlah_obat'] > $obat->jumlah_stok) { // kalau jumlah melebihi stok
            return back()->withInput()->withErrors(['jumlah_obat' => 'Stok tidak cukup. Sisa stok: ' . $obat->jumlah_stok]); // kembali ke form dengan error
        } // akhir cek stok

        if ($obat->tanggal_kadaluarsa->lt($data['tanggal_kunjungan'])) { // kalau obat sudah lewat kadaluarsa pada hari itu
            return back()->withInput()->withErrors(['obat_id' => 'Obat ini sudah kadaluarsa.']); // kembali ke form dengan error
        } // akhir cek kadaluarsa

        Kunjungan::create($data); // simpan kunjungan
        $obat->decrement('jumlah_stok', $data['jumlah_obat']); // kurangi stok obat

        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil dicatat.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    public function edit(Kunjungan $kunjungan) // UBAH: tampilkan form berisi data lama
    { // awal fungsi
        return $this->form($kunjungan); // buka form dengan data kunjungan ini
    } // akhir fungsi

    public function update(Request $request, Kunjungan $kunjungan) // UBAH: simpan perubahan
    { // awal fungsi
        $data = $this->validasi($request); // validasi input
        $obatBaru = Obat::findOrFail($data['obat_id']); // obat yang dipilih sekarang
        $stokTersedia = $obatBaru->jumlah_stok; // stok yang bisa dipakai

        if ($obatBaru->id === $kunjungan->obat_id) { // kalau obatnya tidak diganti
            $stokTersedia += $kunjungan->jumlah_obat; // jumlah lama dihitung kembali sebagai stok
        } // akhir pengecekan

        if ($data['jumlah_obat'] > $stokTersedia) { // kalau jumlah baru melebihi stok
            return back()->withInput()->withErrors(['jumlah_obat' => 'Stok tidak cukup. Maksimal: ' . $stokTersedia]); // kembali ke form dengan error
        } // akhir cek stok

        if ($obatBaru->tanggal_kadaluarsa->lt($data['tanggal_kunjungan'])) { // kalau obat sudah lewat kadaluarsa pada hari itu
            return back()->withInput()->withErrors(['obat_id' => 'Obat ini sudah kadaluarsa.']); // kembali ke form dengan error
        } // akhir cek kadaluarsa

        $kunjungan->obat->increment('jumlah_stok', $kunjungan->jumlah_obat); // 1. kembalikan stok obat lama
        $kunjungan->update($data); // 2. simpan perubahan kunjungan
        Obat::findOrFail($data['obat_id'])->decrement('jumlah_stok', $data['jumlah_obat']); // 3. kurangi stok obat baru

        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil diubah.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    public function destroy(Kunjungan $kunjungan) // HAPUS: hapus kunjungan
    { // awal fungsi
        $kunjungan->obat->increment('jumlah_stok', $kunjungan->jumlah_obat); // kembalikan stok obat
        $kunjungan->delete(); // hapus dari database

        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil dihapus.'); // kembali ke daftar dengan pesan
    } // akhir fungsi

    public function exportPdf(Request $request) // download laporan PDF
    { // awal fungsi
        $kunjungan = $this->cariKunjungan($request)->get(); // ambil semua data sesuai filter

        return Pdf::loadView('kunjungan.pdf', compact('kunjungan')) // ubah view menjadi PDF
            ->setPaper('a4', 'landscape') // kertas A4 mendatar
            ->download('laporan-kunjungan-uks.pdf'); // download dengan nama ini
    } // akhir fungsi

    public function exportExcel(Request $request) // download laporan Excel
    { // awal fungsi
        $kunjungan = $this->cariKunjungan($request)->get(); // ambil semua data sesuai filter

        return Excel::download(new KunjunganExport($kunjungan), 'laporan-kunjungan-uks.xlsx'); // download file Excel
    } // akhir fungsi

    private function cariKunjungan(Request $request) // query pencarian, dipakai daftar, PDF, dan Excel
    { // awal fungsi
        $query = Kunjungan::with(['siswa', 'obat'])->latest('tanggal_kunjungan')->latest('id'); // ambil beserta siswa dan obat, terbaru di atas

        if ($request->filled('cari')) { // kalau kotak pencarian diisi
            $query->where(function ($q) use ($request) { // kelompokkan kondisi pencarian
                $q->where('keluhan', 'like', '%' . $request->cari . '%') // cari di keluhan
                    ->orWhereHas('siswa', function ($siswa) use ($request) { // atau cari di tabel siswa
                        $siswa->where('nama', 'like', '%' . $request->cari . '%'); // berdasarkan nama siswa
                    }); // akhir pencarian siswa
            }); // akhir kelompok
        } // akhir pencarian

        if ($request->filled('dari')) { // kalau tanggal awal diisi
            $query->whereDate('tanggal_kunjungan', '>=', $request->dari); // mulai dari tanggal itu
        } // akhir filter awal

        if ($request->filled('sampai')) { // kalau tanggal akhir diisi
            $query->whereDate('tanggal_kunjungan', '<=', $request->sampai); // sampai tanggal itu
        } // akhir filter akhir

        return $query; // kembalikan query
    } // akhir fungsi

    private function form(Kunjungan $kunjungan) // menyiapkan data untuk form tambah dan ubah
    { // awal fungsi
        return view('kunjungan.form', [ // buka view form
            'kunjungan' => $kunjungan, // data kunjungan
            'daftarSiswa' => Siswa::orderBy('nama')->get(), // pilihan siswa
            'daftarObat' => Obat::orderBy('nama_obat')->get(), // pilihan obat
        ]); // akhir data view
    } // akhir fungsi

    private function validasi(Request $request): array // aturan validasi untuk tambah dan ubah
    { // awal fungsi
        return $request->validate([ // kalau gagal, otomatis kembali ke form
            'siswa_id' => ['required', 'exists:siswa,id'], // siswa harus ada di database
            'obat_id' => ['required', 'exists:obat,id'], // obat harus ada di database
            'tanggal_kunjungan' => ['required', 'date'], // wajib berupa tanggal
            'keluhan' => ['required', 'string', 'max:500'], // wajib
            'jumlah_obat' => ['required', 'integer', 'min:1'], // minimal 1
        ]); // akhir aturan
    } // akhir fungsi
} // akhir class
