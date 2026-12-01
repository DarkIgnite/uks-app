<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <div class="flex flex-wrap items-center justify-between gap-2"> {{-- judul kiri, tombol kanan --}}
            <h2 class="judul">Data Obat &amp; P3K</h2> {{-- judul halaman --}}
            @if (Auth::user()->role === 'admin') {{-- khusus admin --}}
                <a href="{{ route('obat.create') }}" class="tombol-biru">+ Tambah Obat</a> {{-- tombol tambah --}}
            @endif {{-- akhir cek admin --}}
        </div> {{-- akhir baris judul --}}
    </x-slot> {{-- akhir judul --}}

    <form method="GET" class="kartu flex flex-wrap gap-3"> {{-- form pencarian --}}
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama obat..." class="input sm:w-72"> {{-- kotak pencarian --}}
        <select name="kategori" class="input sm:w-56"> {{-- filter kategori --}}
            <option value="">Semua kategori</option> {{-- tanpa filter --}}
            @foreach ($daftarKategori as $kategori) {{-- ulangi daftar kategori --}}
                <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option> {{-- satu pilihan --}}
            @endforeach {{-- akhir perulangan --}}
        </select> {{-- akhir filter --}}
        <button type="submit" class="tombol-biru">Cari</button> {{-- tombol cari --}}
        <a href="{{ route('obat.index') }}" class="tombol-abu">Reset</a> {{-- hapus filter --}}
    </form> {{-- akhir form --}}

    <div class="kartu overflow-x-auto"> {{-- kartu tabel --}}
        <table class="tabel"> {{-- tabel obat --}}
            <thead><tr><th>No</th><th>Foto</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Kadaluarsa</th><th>Aksi</th></tr></thead> {{-- judul kolom --}}
            <tbody> {{-- isi tabel --}}
                @forelse ($obat as $item) {{-- ulangi setiap obat --}}
                    <tr> {{-- satu baris --}}
                        <td>{{ $obat->firstItem() + $loop->index }}</td> {{-- nomor urut --}}
                        <td> {{-- kolom foto --}}
                            @if ($item->foto) {{-- kalau ada foto --}}
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_obat }}" class="h-14 w-14 rounded object-cover"> {{-- tampilkan foto --}}
                            @else {{-- kalau tidak ada --}}
                                <span class="text-gray-400">-</span> {{-- tampilkan strip --}}
                            @endif {{-- akhir cek foto --}}
                        </td> {{-- akhir kolom foto --}}
                        <td>{{ $item->nama_obat }}</td> {{-- nama --}}
                        <td>{{ $item->kategori }}</td> {{-- kategori --}}
                        <td class="{{ $item->jumlah_stok <= 10 ? 'font-semibold text-red-600' : '' }}">{{ $item->jumlah_stok }} {{ $item->satuan }}</td> {{-- merah kalau stok menipis --}}
                        <td class="{{ $item->tanggal_kadaluarsa->lt(today()) ? 'font-semibold text-red-600' : '' }}">{{ $item->tanggal_kadaluarsa->format('d/m/Y') }}{{ $item->tanggal_kadaluarsa->lt(today()) ? ' (kadaluarsa)' : '' }}</td> {{-- merah kalau sudah lewat --}}
                        <td> {{-- kolom aksi --}}
                            @if (Auth::user()->role === 'admin') {{-- khusus admin --}}
                                <div class="flex gap-2"> {{-- tombol berjejer --}}
                                    <a href="{{ route('obat.edit', $item) }}" class="aksi-biru">Ubah</a> {{-- ubah --}}
                                    <form method="POST" action="{{ route('obat.destroy', $item) }}" onsubmit="return confirm('Yakin hapus obat ini?')"> {{-- form hapus dengan konfirmasi --}}
                                        @csrf {{-- token keamanan --}}
                                        @method('DELETE') {{-- metode DELETE --}}
                                        <button type="submit" class="aksi-merah">Hapus</button> {{-- tombol hapus --}}
                                    </form> {{-- akhir form --}}
                                </div> {{-- akhir tombol --}}
                            @else {{-- akun biasa --}}
                                <span class="text-gray-400">Hanya lihat</span> {{-- tidak ada tombol --}}
                            @endif {{-- akhir cek admin --}}
                        </td> {{-- akhir kolom aksi --}}
                    </tr> {{-- akhir baris --}}
                @empty {{-- kalau kosong --}}
                    <tr><td colspan="7" class="text-center text-gray-500">Data obat tidak ditemukan.</td></tr> {{-- pesan kosong --}}
                @endforelse {{-- akhir perulangan --}}
            </tbody> {{-- akhir isi --}}
        </table> {{-- akhir tabel --}}
        <div class="mt-4">{{ $obat->links() }}</div> {{-- tombol pindah halaman --}}
    </div> {{-- akhir kartu --}}
</x-app-layout> {{-- akhir layout --}}
