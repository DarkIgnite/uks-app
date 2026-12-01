<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <div class="flex flex-wrap items-center justify-between gap-2"> {{-- judul kiri, tombol kanan --}}
            <h2 class="judul">Riwayat Kunjungan: {{ $siswa->nama }}</h2> {{-- judul dengan nama siswa --}}
            <a href="{{ route('kunjungan.create', ['siswa_id' => $siswa->id]) }}" class="tombol-biru">+ Catat Kunjungan</a> {{-- siswa otomatis terpilih di form --}}
        </div> {{-- akhir baris judul --}}
    </x-slot> {{-- akhir judul --}}

    <div class="kartu"> {{-- biodata --}}
        <p><b>Kelas:</b> {{ $siswa->kelas }} ({{ $siswa->jurusan }})</p> {{-- kelas dan jurusan --}}
        <p><b>Jenis Kelamin:</b> {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p> {{-- ubah L/P jadi tulisan --}}
        <p><b>No HP:</b> {{ $siswa->no_hp }}</p> {{-- nomor HP --}}
        <p><b>Jumlah Kunjungan:</b> {{ $riwayat->count() }}</p> {{-- total kunjungan --}}
    </div> {{-- akhir biodata --}}

    <div class="kartu overflow-x-auto"> {{-- kartu riwayat --}}
        <table class="tabel"> {{-- tabel riwayat --}}
            <thead><tr><th>Tanggal</th><th>Keluhan</th><th>Obat</th><th>Jumlah</th></tr></thead> {{-- judul kolom --}}
            <tbody> {{-- isi tabel --}}
                @forelse ($riwayat as $item) {{-- ulangi riwayat --}}
                    <tr> {{-- satu baris --}}
                        <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td> {{-- waktu --}}
                        <td>{{ $item->keluhan }}</td> {{-- keluhan --}}
                        <td>{{ $item->obat->nama_obat }}</td> {{-- obat dari relasi --}}
                        <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td> {{-- jumlah --}}
                    </tr> {{-- akhir baris --}}
                @empty {{-- kalau belum pernah berkunjung --}}
                    <tr><td colspan="4" class="text-center text-gray-500">Belum pernah berkunjung.</td></tr> {{-- pesan kosong --}}
                @endforelse {{-- akhir perulangan --}}
            </tbody> {{-- akhir isi --}}
        </table> {{-- akhir tabel --}}
    </div> {{-- akhir kartu --}}

    <a href="{{ route('siswa.index') }}" class="tombol-abu">Kembali</a> {{-- tombol kembali --}}
</x-app-layout> {{-- akhir layout --}}
