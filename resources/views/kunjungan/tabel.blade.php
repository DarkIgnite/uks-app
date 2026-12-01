<table> {{-- tabel laporan, dipakai PDF dan Excel --}}
    <thead> {{-- kepala tabel --}}
        <tr> {{-- baris judul --}}
            <th>No</th> {{-- nomor --}}
            <th>Tanggal</th> {{-- tanggal --}}
            <th>Nama Siswa</th> {{-- nama --}}
            <th>Kelas</th> {{-- kelas --}}
            <th>Jurusan</th> {{-- jurusan --}}
            <th>Keluhan</th> {{-- keluhan --}}
            <th>Obat</th> {{-- obat --}}
            <th>Jumlah</th> {{-- jumlah --}}
            <th>Satuan</th> {{-- satuan --}}
        </tr> {{-- akhir baris judul --}}
    </thead> {{-- akhir kepala --}}
    <tbody> {{-- isi tabel --}}
        @foreach ($kunjungan as $item) {{-- ulangi setiap kunjungan --}}
            <tr> {{-- satu baris --}}
                <td>{{ $loop->iteration }}</td> {{-- nomor urut --}}
                <td data-type="s">{{ $item->tanggal_kunjungan->format('d/m/Y') }}</td> {{-- data-type s artinya dibaca Excel sebagai teks --}}
                <td data-type="s">{{ $item->siswa->nama }}</td> {{-- nama --}}
                <td data-type="s">{{ $item->siswa->kelas }}</td> {{-- kelas --}}
                <td data-type="s">{{ $item->siswa->jurusan }}</td> {{-- jurusan --}}
                <td data-type="s">{{ $item->keluhan }}</td> {{-- keluhan --}}
                <td data-type="s">{{ $item->obat->nama_obat }}</td> {{-- obat --}}
                <td>{{ $item->jumlah_obat }}</td> {{-- jumlah berupa angka --}}
                <td data-type="s">{{ $item->obat->satuan }}</td> {{-- satuan --}}
            </tr> {{-- akhir baris --}}
        @endforeach {{-- akhir perulangan --}}
    </tbody> {{-- akhir isi --}}
</table> {{-- akhir tabel --}}
