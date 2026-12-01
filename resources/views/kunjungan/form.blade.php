<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <h2 class="judul">{{ $kunjungan->exists ? 'Ubah' : 'Catat' }} Kunjungan</h2> {{-- judul menyesuaikan --}}
    </x-slot> {{-- akhir judul --}}

    <form method="POST" action="{{ $kunjungan->exists ? route('kunjungan.update', $kunjungan) : route('kunjungan.store') }}" class="kartu max-w-2xl space-y-4"> {{-- tujuan form --}}
        @csrf {{-- token keamanan --}}
        @if ($kunjungan->exists) {{-- kalau mengubah --}}
            @method('PUT') {{-- metode PUT --}}
        @endif {{-- akhir pengecekan --}}

        <div> {{-- pilih siswa --}}
            <label class="label">1. Siswa yang berkunjung</label> {{-- label --}}
            <select name="siswa_id" class="input" required> {{-- pilihan siswa --}}
                <option value="">-- Pilih siswa --</option> {{-- pilihan awal --}}
                @foreach ($daftarSiswa as $s) {{-- ulangi semua siswa --}}
                    <option value="{{ $s->id }}" @selected(old('siswa_id', $kunjungan->siswa_id ?? request('siswa_id')) == $s->id)>{{ $s->nama }} - {{ $s->kelas }}</option> {{-- tampilkan nama dan kelas --}}
                @endforeach {{-- akhir perulangan --}}
            </select> {{-- akhir pilihan --}}
            <x-input-error :messages="$errors->get('siswa_id')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- waktu kunjungan --}}
            <label class="label">2. Tanggal berkunjung</label> {{-- label --}}
            <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', ($kunjungan->tanggal_kunjungan ?? today())->format('Y-m-d')) }}" class="input" required> {{-- otomatis terisi hari ini --}}
            <x-input-error :messages="$errors->get('tanggal_kunjungan')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- keluhan --}}
            <label class="label">3. Keluhan</label> {{-- label --}}
            <textarea name="keluhan" rows="2" placeholder="Contoh: pusing dan mual" class="input" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea> {{-- isi keluhan --}}
            <x-input-error :messages="$errors->get('keluhan')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div class="grid gap-4 sm:grid-cols-3"> {{-- obat dan jumlah sejajar --}}
            <div class="sm:col-span-2"> {{-- obat lebih lebar --}}
                <label class="label">4. Obat yang diberikan</label> {{-- label --}}
                <select name="obat_id" class="input" required> {{-- pilihan obat --}}
                    <option value="">-- Pilih obat --</option> {{-- pilihan awal --}}
                    @foreach ($daftarObat as $o) {{-- ulangi semua obat --}}
                        <option value="{{ $o->id }}" @selected(old('obat_id', $kunjungan->obat_id) == $o->id) @disabled($o->jumlah_stok < 1 && $kunjungan->obat_id != $o->id)>{{ $o->nama_obat }} (stok: {{ $o->jumlah_stok }} {{ $o->satuan }}){{ $o->tanggal_kadaluarsa->lt(today()) ? ' - kadaluarsa' : '' }}</option> {{-- obat habis tidak bisa dipilih --}}
                    @endforeach {{-- akhir perulangan --}}
                </select> {{-- akhir pilihan --}}
                <x-input-error :messages="$errors->get('obat_id')" class="mt-1" /> {{-- pesan error --}}
            </div> {{-- akhir obat --}}
            <div> {{-- jumlah --}}
                <label class="label">Jumlah</label> {{-- label --}}
                <input type="number" name="jumlah_obat" min="1" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat ?? 1) }}" class="input" required> {{-- bawaannya 1 --}}
                <x-input-error :messages="$errors->get('jumlah_obat')" class="mt-1" /> {{-- pesan error stok --}}
            </div> {{-- akhir jumlah --}}
        </div> {{-- akhir baris --}}

        <div class="flex gap-2"> {{-- tombol --}}
            <button type="submit" class="tombol-biru">Simpan</button> {{-- simpan --}}
            <a href="{{ route('kunjungan.index') }}" class="tombol-abu">Batal</a> {{-- kembali --}}
        </div> {{-- akhir tombol --}}
    </form> {{-- akhir form --}}
</x-app-layout> {{-- akhir layout --}}
