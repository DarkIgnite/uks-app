<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <h2 class="judul">{{ $siswa->exists ? 'Ubah' : 'Tambah' }} Siswa</h2> {{-- judul menyesuaikan tambah atau ubah --}}
    </x-slot> {{-- akhir judul --}}

    <form method="POST" action="{{ $siswa->exists ? route('siswa.update', $siswa) : route('siswa.store') }}" class="kartu max-w-2xl space-y-4"> {{-- tujuan form: update atau store --}}
        @csrf {{-- token keamanan --}}
        @if ($siswa->exists) {{-- kalau sedang mengubah --}}
            @method('PUT') {{-- pakai metode PUT --}}
        @endif {{-- akhir pengecekan --}}

        <div> {{-- isian nama --}}
            <label class="label">Nama Lengkap</label> {{-- label --}}
            <input type="text" name="nama" value="{{ old('nama', $siswa->nama) }}" class="input" required> {{-- input nama --}}
            <x-input-error :messages="$errors->get('nama')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- isian kelas --}}
            <label class="label">Kelas</label> {{-- label --}}
            <input type="text" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="Contoh: XI PPLG 1" class="input" required> {{-- input kelas --}}
            <x-input-error :messages="$errors->get('kelas')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- isian jurusan --}}
            <label class="label">Jurusan</label> {{-- label --}}
            <input type="text" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" placeholder="Contoh: PPLG" class="input" required> {{-- input jurusan --}}
            <x-input-error :messages="$errors->get('jurusan')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- isian jenis kelamin --}}
            <label class="label">Jenis Kelamin</label> {{-- label --}}
            <select name="jenis_kelamin" class="input" required> {{-- pilihan --}}
                <option value="">-- Pilih --</option> {{-- pilihan awal --}}
                <option value="L" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'L')>Laki-laki</option> {{-- L --}}
                <option value="P" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'P')>Perempuan</option> {{-- P --}}
            </select> {{-- akhir pilihan --}}
            <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- isian nomor HP --}}
            <label class="label">No HP Siswa / Orang Tua</label> {{-- label --}}
            <input type="tel" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" placeholder="Contoh: 081234567890" inputmode="numeric" class="input" required> {{-- input nomor, keyboard angka di HP --}}
            <x-input-error :messages="$errors->get('no_hp')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div class="flex gap-2"> {{-- tombol --}}
            <button type="submit" class="tombol-biru">Simpan</button> {{-- simpan --}}
            <a href="{{ route('siswa.index') }}" class="tombol-abu">Batal</a> {{-- kembali --}}
        </div> {{-- akhir tombol --}}
    </form> {{-- akhir form --}}
</x-app-layout> {{-- akhir layout --}}
