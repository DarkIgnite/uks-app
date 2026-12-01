<x-app-layout> {{-- pakai layout utama --}}
    <x-slot name="header"> {{-- bagian judul --}}
        <h2 class="judul">{{ $obat->exists ? 'Ubah' : 'Tambah' }} Obat</h2> {{-- judul menyesuaikan --}}
    </x-slot> {{-- akhir judul --}}

    <form method="POST" action="{{ $obat->exists ? route('obat.update', $obat) : route('obat.store') }}" enctype="multipart/form-data" class="kartu max-w-2xl space-y-4"> {{-- enctype wajib untuk upload file --}}
        @csrf {{-- token keamanan --}}
        @if ($obat->exists) {{-- kalau mengubah --}}
            @method('PUT') {{-- metode PUT --}}
        @endif {{-- akhir pengecekan --}}

        <div> {{-- isian nama --}}
            <label class="label">Nama Obat / Perlengkapan</label> {{-- label --}}
            <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" class="input" required> {{-- input nama --}}
            <x-input-error :messages="$errors->get('nama_obat')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- isian kategori --}}
            <label class="label">Kategori</label> {{-- label --}}
            <input type="text" name="kategori" list="daftar-kategori" value="{{ old('kategori', $obat->kategori) }}" placeholder="Contoh: Obat Demam" class="input" required> {{-- bisa pilih saran atau ketik baru --}}
            <datalist id="daftar-kategori"> {{-- saran kategori yang sudah ada --}}
                @foreach ($daftarKategori as $kategori) {{-- ulangi kategori --}}
                    <option value="{{ $kategori }}"></option> {{-- satu saran --}}
                @endforeach {{-- akhir perulangan --}}
            </datalist> {{-- akhir saran --}}
            <x-input-error :messages="$errors->get('kategori')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div class="grid grid-cols-2 gap-4"> {{-- stok dan satuan sejajar --}}
            <div> {{-- isian stok --}}
                <label class="label">Jumlah Stok</label> {{-- label --}}
                <input type="number" name="jumlah_stok" min="0" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" class="input" required> {{-- input angka --}}
                <x-input-error :messages="$errors->get('jumlah_stok')" class="mt-1" /> {{-- pesan error --}}
            </div> {{-- akhir stok --}}
            <div> {{-- isian satuan --}}
                <label class="label">Satuan</label> {{-- label --}}
                <input type="text" name="satuan" value="{{ old('satuan', $obat->satuan) }}" placeholder="tablet / botol / pcs" class="input" required> {{-- input satuan --}}
                <x-input-error :messages="$errors->get('satuan')" class="mt-1" /> {{-- pesan error --}}
            </div> {{-- akhir satuan --}}
        </div> {{-- akhir baris --}}

        <div> {{-- isian kadaluarsa --}}
            <label class="label">Tanggal Kadaluarsa</label> {{-- label --}}
            <input type="date" name="tanggal_kadaluarsa" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa?->format('Y-m-d')) }}" class="input" required> {{-- pilih tanggal --}}
            <x-input-error :messages="$errors->get('tanggal_kadaluarsa')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div> {{-- isian foto --}}
            <label class="label">Foto Obat (opsional, maksimal 2 MB)</label> {{-- label --}}
            @if ($obat->foto) {{-- kalau sudah punya foto --}}
                <img src="{{ asset('storage/' . $obat->foto) }}" alt="Foto saat ini" class="mb-2 h-24 rounded"> {{-- pratinjau foto lama --}}
            @endif {{-- akhir cek foto --}}
            <input type="file" name="foto" accept="image/*" class="block w-full text-sm"> {{-- pilih file foto --}}
            <x-input-error :messages="$errors->get('foto')" class="mt-1" /> {{-- pesan error --}}
        </div> {{-- akhir isian --}}

        <div class="flex gap-2"> {{-- tombol --}}
            <button type="submit" class="tombol-biru">Simpan</button> {{-- simpan --}}
            <a href="{{ route('obat.index') }}" class="tombol-abu">Batal</a> {{-- kembali --}}
        </div> {{-- akhir tombol --}}
    </form> {{-- akhir form --}}
</x-app-layout> {{-- akhir layout --}}
