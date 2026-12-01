<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <div class="flex flex-wrap items-center justify-between gap-2"> {{-- judul kiri, tombol kanan --}}
            <h2 class="judul">Data Siswa</h2> {{-- judul halaman --}}
            @if (Auth::user()->role === 'admin') {{-- tombol hanya untuk admin --}}
                <a href="{{ route('siswa.create') }}" class="tombol-biru">+ Tambah Siswa</a> {{-- tombol tambah --}}
            @endif {{-- akhir cek admin --}}
        </div> {{-- akhir baris judul --}}
    </x-slot> {{-- akhir judul --}}

    <form method="GET" class="kartu flex flex-wrap gap-3"> {{-- form pencarian, data dikirim lewat URL --}}
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau nomor HP..." class="input sm:w-72"> {{-- kotak pencarian --}}
        <select name="kelas" class="input sm:w-56"> {{-- filter kelas --}}
            <option value="">Semua kelas</option> {{-- pilihan tanpa filter --}}
            @foreach ($daftarKelas as $kelas) {{-- ulangi daftar kelas --}}
                <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option> {{-- satu pilihan, tetap terpilih setelah dicari --}}
            @endforeach {{-- akhir perulangan --}}
        </select> {{-- akhir filter --}}
        <select name="jurusan" class="input sm:w-56"> {{-- filter jurusan --}}
            <option value="">Semua jurusan</option> {{-- pilihan tanpa filter --}}
            @foreach ($daftarJurusan as $jurusan) {{-- ulangi daftar jurusan --}}
                <option value="{{ $jurusan }}" @selected(request('jurusan') === $jurusan)>{{ $jurusan }}</option> {{-- satu pilihan --}}
            @endforeach {{-- akhir perulangan --}}
        </select> {{-- akhir filter --}}
        <button type="submit" class="tombol-biru">Cari</button> {{-- tombol cari --}}
        <a href="{{ route('siswa.index') }}" class="tombol-abu">Reset</a> {{-- hapus filter --}}
    </form> {{-- akhir form pencarian --}}

    <div class="kartu overflow-x-auto"> {{-- kartu tabel --}}
        <table class="tabel"> {{-- tabel siswa --}}
            <thead><tr><th>No</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>L/P</th><th>No HP</th><th>Aksi</th></tr></thead> {{-- judul kolom --}}
            <tbody> {{-- isi tabel --}}
                @forelse ($siswa as $item) {{-- ulangi setiap siswa --}}
                    <tr> {{-- satu baris --}}
                        <td>{{ $siswa->firstItem() + $loop->index }}</td> {{-- nomor urut mengikuti halaman --}}
                        <td>{{ $item->nama }}</td> {{-- nama --}}
                        <td>{{ $item->kelas }}</td> {{-- kelas --}}
                        <td>{{ $item->jurusan }}</td> {{-- jurusan --}}
                        <td>{{ $item->jenis_kelamin }}</td> {{-- jenis kelamin --}}
                        <td>{{ $item->no_hp }}</td> {{-- nomor HP --}}
                        <td> {{-- kolom aksi --}}
                            <div class="flex gap-2"> {{-- tombol berjejer --}}
                                <a href="{{ route('siswa.show', $item) }}" class="aksi-biru">Riwayat</a> {{-- lihat riwayat --}}
                                @if (Auth::user()->role === 'admin') {{-- khusus admin --}}
                                    <a href="{{ route('siswa.edit', $item) }}" class="aksi-biru">Ubah</a> {{-- ubah data --}}
                                    <form method="POST" action="{{ route('siswa.destroy', $item) }}" onsubmit="return confirm('Yakin hapus siswa ini?')"> {{-- form hapus dengan konfirmasi --}}
                                        @csrf {{-- token keamanan --}}
                                        @method('DELETE') {{-- ubah metode jadi DELETE --}}
                                        <button type="submit" class="aksi-merah">Hapus</button> {{-- tombol hapus --}}
                                    </form> {{-- akhir form hapus --}}
                                @endif {{-- akhir cek admin --}}
                            </div> {{-- akhir tombol --}}
                        </td> {{-- akhir kolom aksi --}}
                    </tr> {{-- akhir baris --}}
                @empty {{-- kalau data kosong --}}
                    <tr><td colspan="7" class="text-center text-gray-500">Data siswa tidak ditemukan.</td></tr> {{-- pesan kosong --}}
                @endforelse {{-- akhir perulangan --}}
            </tbody> {{-- akhir isi --}}
        </table> {{-- akhir tabel --}}
        <div class="mt-4">{{ $siswa->links() }}</div> {{-- tombol pindah halaman --}}
    </div> {{-- akhir kartu --}}
</x-app-layout> {{-- akhir layout --}}
