<nav x-data="{ open: false }" class="border-b border-gray-100 bg-white"> {{-- menu atas, open untuk menu HP --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"> {{-- wadah menu --}}
        <div class="flex h-16 justify-between"> {{-- satu baris menu --}}
            <div class="flex"> {{-- sisi kiri --}}
                <a href="{{ route('dashboard') }}" class="flex items-center text-lg font-bold text-indigo-600">UKS Sekolah</a> {{-- nama aplikasi --}}
                <div class="hidden space-x-8 sm:ms-10 sm:flex"> {{-- link menu untuk layar besar --}}
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-nav-link> {{-- menu dashboard --}}
                    <x-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')">Data Siswa</x-nav-link> {{-- menu siswa --}}
                    <x-nav-link :href="route('obat.index')" :active="request()->routeIs('obat.*')">Data Obat</x-nav-link> {{-- menu obat --}}
                    <x-nav-link :href="route('kunjungan.index')" :active="request()->routeIs('kunjungan.*')">Kunjungan</x-nav-link> {{-- menu kunjungan --}}
                </div> {{-- akhir link menu --}}
            </div> {{-- akhir sisi kiri --}}

            <div class="hidden sm:flex sm:items-center sm:gap-3"> {{-- sisi kanan untuk layar besar --}}
                <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 hover:text-indigo-600">{{ Auth::user()->name }} ({{ Auth::user()->role }})</a> {{-- nama dan role, klik untuk profil --}}
                <form method="POST" action="{{ route('logout') }}"> {{-- form logout --}}
                    @csrf {{-- token keamanan form --}}
                    <button type="submit" class="tombol-abu">Logout</button> {{-- tombol keluar --}}
                </form> {{-- akhir form logout --}}
            </div> {{-- akhir sisi kanan --}}

            <div class="flex items-center sm:hidden"> {{-- tombol menu khusus HP --}}
                <button type="button" @click="open = !open" class="tombol-abu">Menu</button> {{-- buka tutup menu --}}
            </div> {{-- akhir tombol HP --}}
        </div> {{-- akhir baris menu --}}
    </div> {{-- akhir wadah --}}

    <div x-show="open" style="display: none" class="space-y-1 pb-3 sm:hidden"> {{-- daftar menu HP, muncul kalau open true --}}
        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link> {{-- menu dashboard --}}
        <x-responsive-nav-link :href="route('siswa.index')" :active="request()->routeIs('siswa.*')">Data Siswa</x-responsive-nav-link> {{-- menu siswa --}}
        <x-responsive-nav-link :href="route('obat.index')" :active="request()->routeIs('obat.*')">Data Obat</x-responsive-nav-link> {{-- menu obat --}}
        <x-responsive-nav-link :href="route('kunjungan.index')" :active="request()->routeIs('kunjungan.*')">Kunjungan</x-responsive-nav-link> {{-- menu kunjungan --}}
        <x-responsive-nav-link :href="route('profile.edit')">Profil</x-responsive-nav-link> {{-- menu profil --}}
        <form method="POST" action="{{ route('logout') }}" class="px-4 pt-2"> {{-- form logout --}}
            @csrf {{-- token keamanan form --}}
            <button type="submit" class="tombol-abu w-full">Logout</button> {{-- tombol keluar --}}
        </form> {{-- akhir form logout --}}
    </div> {{-- akhir menu HP --}}
</nav> {{-- akhir menu --}}
