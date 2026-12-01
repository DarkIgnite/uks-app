<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <div class="flex flex-wrap items-center justify-between gap-2"> {{-- judul di kiri, tombol di kanan --}}
            <h2 class="judul">Dashboard</h2> {{-- judul halaman --}}
            <a href="{{ route('kunjungan.create') }}" class="tombol-biru">+ Catat Kunjungan</a> {{-- jalan pintas tambah kunjungan --}}
        </div> {{-- akhir baris judul --}}
    </x-slot> {{-- akhir judul --}}

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4"> {{-- 4 kartu angka --}}
        <div class="kartu"><p class="text-gray-500">Total Siswa</p><p class="text-3xl font-bold">{{ $totalSiswa }}</p></div> {{-- jumlah siswa --}}
        <div class="kartu"><p class="text-gray-500">Total Obat</p><p class="text-3xl font-bold">{{ $totalObat }}</p></div> {{-- jumlah obat --}}
        <div class="kartu"><p class="text-gray-500">Total Kunjungan</p><p class="text-3xl font-bold">{{ $totalKunjungan }}</p></div> {{-- jumlah kunjungan --}}
        <div class="kartu"><p class="text-gray-500">Kunjungan Hari Ini</p><p class="text-3xl font-bold text-indigo-600">{{ $kunjunganHariIni }}</p></div> {{-- kunjungan hari ini --}}
    </div> {{-- akhir kartu angka --}}

    <div class="grid gap-4 lg:grid-cols-3"> {{-- tiga kolom --}}
        <div class="kartu"> {{-- kartu obat terbanyak --}}
            <h3 class="mb-3 font-semibold">Obat Paling Sering Diberikan</h3> {{-- judul kartu --}}
            @forelse ($obatTerbanyak as $item) {{-- ulangi 5 obat teratas --}}
                <div class="mb-3"> {{-- satu obat --}}
                    <div class="flex justify-between text-sm"><span>{{ $item->nama_obat }}</span><span>{{ $item->kunjungan_sum_jumlah_obat }} {{ $item->satuan }}</span></div> {{-- nama dan jumlah --}}
                    <div class="mt-1 h-2 rounded bg-gray-200"> {{-- latar grafik batang --}}
                        <div class="h-2 rounded bg-indigo-600" style="width: {{ $item->kunjungan_sum_jumlah_obat / $obatTerbanyak->max('kunjungan_sum_jumlah_obat') * 100 }}%"></div> {{-- panjang batang dalam persen --}}
                    </div> {{-- akhir latar --}}
                </div> {{-- akhir satu obat --}}
            @empty {{-- kalau belum ada data --}}
                <p class="text-gray-500">Belum ada data.</p> {{-- pesan kosong --}}
            @endforelse {{-- akhir perulangan --}}
        </div> {{-- akhir kartu --}}

        <div class="kartu"> {{-- kartu stok menipis --}}
            <h3 class="mb-3 font-semibold">Stok Menipis (10 ke bawah)</h3> {{-- judul kartu --}}
            @forelse ($stokMenipis as $item) {{-- ulangi obat yang stoknya sedikit --}}
                <div class="flex justify-between border-t py-2 text-sm"><span>{{ $item->nama_obat }}</span><span class="font-semibold text-red-600">{{ $item->jumlah_stok }} {{ $item->satuan }}</span></div> {{-- nama dan sisa stok --}}
            @empty {{-- kalau semua stok aman --}}
                <p class="text-gray-500">Semua stok aman.</p> {{-- pesan aman --}}
            @endforelse {{-- akhir perulangan --}}
        </div> {{-- akhir kartu --}}

        <div class="kartu"> {{-- kartu kadaluarsa --}}
            <h3 class="mb-3 font-semibold">Kadaluarsa (30 hari ke depan)</h3> {{-- judul kartu --}}
            @forelse ($hampirKadaluarsa as $item) {{-- ulangi obat yang hampir atau sudah kadaluarsa --}}
                <div class="flex justify-between border-t py-2 text-sm"><span>{{ $item->nama_obat }}</span><span class="font-semibold text-red-600">{{ $item->tanggal_kadaluarsa->format('d/m/Y') }}</span></div> {{-- nama dan tanggal --}}
            @empty {{-- kalau tidak ada --}}
                <p class="text-gray-500">Tidak ada obat yang mendekati kadaluarsa.</p> {{-- pesan aman --}}
            @endforelse {{-- akhir perulangan --}}
        </div> {{-- akhir kartu --}}
    </div> {{-- akhir tiga kolom --}}

    <div class="kartu overflow-x-auto"> {{-- kartu kunjungan terbaru, bisa digeser di HP --}}
        <h3 class="mb-3 font-semibold">Kunjungan Terbaru</h3> {{-- judul kartu --}}
        <table class="tabel"> {{-- tabel --}}
            <thead><tr><th>Tanggal</th><th>Siswa</th><th>Keluhan</th><th>Obat</th></tr></thead> {{-- judul kolom --}}
            <tbody> {{-- isi tabel --}}
                @forelse ($kunjunganTerbaru as $item) {{-- ulangi kunjungan terbaru --}}
                    <tr> {{-- satu baris --}}
                        <td>{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td> {{-- waktu kunjungan --}}
                        <td>{{ $item->siswa->nama }}</td> {{-- nama siswa dari relasi --}}
                        <td>{{ $item->keluhan }}</td> {{-- keluhan --}}
                        <td>{{ $item->obat->nama_obat }} ({{ $item->jumlah_obat }})</td> {{-- obat dan jumlah --}}
                    </tr> {{-- akhir baris --}}
                @empty {{-- kalau belum ada --}}
                    <tr><td colspan="4" class="text-center text-gray-500">Belum ada kunjungan.</td></tr> {{-- pesan kosong --}}
                @endforelse {{-- akhir perulangan --}}
            </tbody> {{-- akhir isi --}}
        </table> {{-- akhir tabel --}}
    </div> {{-- akhir kartu --}}
</x-app-layout> {{-- akhir layout --}}
