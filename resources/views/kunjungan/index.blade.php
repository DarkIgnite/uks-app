<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <div class="flex flex-wrap items-center justify-between gap-2"> {{-- judul kiri, tombol kanan --}}
            <h2 class="judul">Data Kunjungan</h2> {{-- judul halaman --}}
            <div class="flex gap-2"> {{-- kumpulan tombol --}}
                <a href="{{ route('kunjungan.pdf', request()->query()) }}" class="tombol-merah">Export PDF</a> {{-- PDF mengikuti filter --}}
                <a href="{{ route('kunjungan.excel', request()->query()) }}" class="tombol-hijau">Export Excel</a> {{-- Excel mengikuti filter --}}
                <a href="{{ route('kunjungan.create') }}" class="tombol-biru">+ Catat Kunjungan</a> {{-- tambah --}}
            </div> {{-- akhir tombol --}}
        </div> {{-- akhir baris judul --}}
    </x-slot> {{-- akhir judul --}}

    <form method="GET" class="kartu flex flex-wrap items-end gap-3"> {{-- form pencarian dan filter --}}
        <div> {{-- pencarian --}}
            <label class="label">Cari</label> {{-- label --}}
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Nama siswa atau keluhan..." class="input sm:w-72"> {{-- kotak cari --}}
        </div> {{-- akhir pencarian --}}
        <div> {{-- tanggal awal --}}
            <label class="label">Dari tanggal</label> {{-- label --}}
            <input type="date" name="dari" value="{{ request('dari') }}" class="input"> {{-- pilih tanggal --}}
        </div> {{-- akhir tanggal awal --}}
        <div> {{-- tanggal akhir --}}
            <label class="label">Sampai tanggal</label> {{-- label --}}
            <input type="date" name="sampai" value="{{ request('sampai') }}" class="input"> {{-- pilih tanggal --}}
        </div> {{-- akhir tanggal akhir --}}
        <button type="submit" class="tombol-biru">Cari</button> {{-- tombol cari --}}
        <a href="{{ route('kunjungan.index') }}" class="tombol-abu">Reset</a> {{-- hapus filter --}}
    </form> {{-- akhir form --}}

    <div class="kartu overflow-x-auto"> {{-- kartu tabel --}}
        <table class="tabel"> {{-- tabel kunjungan --}}
            <thead><tr><th>No</th><th>Tanggal</th><th>Siswa</th><th>Keluhan</th><th>Obat</th><th>Jumlah</th><th>Aksi</th></tr></thead> {{-- judul kolom --}}
            <tbody> {{-- isi tabel --}}
                @forelse ($kunjungan as $item) {{-- ulangi setiap kunjungan --}}
                    <tr> {{-- satu baris --}}
                        <td>{{ $kunjungan->firstItem() + $loop->index }}</td> {{-- nomor urut --}}
                        <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td> {{-- kapan berkunjung --}}
                        <td>{{ $item->siswa->nama }}<br><span class="text-gray-500">{{ $item->siswa->kelas }}</span></td> {{-- siapa siswanya --}}
                        <td>{{ $item->keluhan }}</td> {{-- keluhan --}}
                        <td>{{ $item->obat->nama_obat }}</td> {{-- obat yang diberikan --}}
                        <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td> {{-- jumlah --}}
                        <td> {{-- kolom aksi --}}
                            @if (Auth::user()->role === 'admin') {{-- khusus admin --}}
                                <div class="flex gap-2"> {{-- tombol berjejer --}}
                                    <a href="{{ route('kunjungan.edit', $item) }}" class="aksi-biru">Ubah</a> {{-- ubah --}}
                                    <form method="POST" action="{{ route('kunjungan.destroy', $item) }}" onsubmit="return confirm('Yakin hapus kunjungan ini? Stok obat akan dikembalikan.')"> {{-- form hapus dengan konfirmasi --}}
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
                    <tr><td colspan="7" class="text-center text-gray-500">Data kunjungan tidak ditemukan.</td></tr> {{-- pesan kosong --}}
                @endforelse {{-- akhir perulangan --}}
            </tbody> {{-- akhir isi --}}
        </table> {{-- akhir tabel --}}
        <div class="mt-4">{{ $kunjungan->links() }}</div> {{-- tombol pindah halaman --}}
    </div> {{-- akhir kartu --}}
</x-app-layout> {{-- akhir layout --}}
