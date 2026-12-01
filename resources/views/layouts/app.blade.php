<!DOCTYPE html> {{-- dokumen HTML5 --}}
<html lang="id"> {{-- bahasa halaman Indonesia --}}
<head> {{-- bagian kepala halaman --}}
    <meta charset="utf-8"> {{-- jenis karakter --}}
    <meta name="viewport" content="width=device-width, initial-scale=1"> {{-- supaya pas di layar HP --}}
    <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- token keamanan Laravel --}}
    <title>{{ config('app.name') }}</title> {{-- judul tab diambil dari APP_NAME --}}
    @vite(['resources/css/app.css', 'resources/js/app.js']) {{-- memuat CSS dan JavaScript --}}
</head> {{-- akhir kepala --}}
<body class="font-sans antialiased"> {{-- badan halaman --}}
    <div class="min-h-screen bg-gray-100"> {{-- latar abu-abu setinggi layar --}}
        @include('layouts.navigation') {{-- menu atas --}}

        @isset($header) {{-- kalau halaman punya judul --}}
            <header class="bg-white shadow"> {{-- kotak judul --}}
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">{{ $header }}</div> {{-- tampilkan judul --}}
            </header> {{-- akhir kotak judul --}}
        @endisset {{-- akhir pengecekan judul --}}

        <main class="halaman"> {{-- isi utama --}}
            @if (session('success')) {{-- kalau ada pesan berhasil --}}
                <div class="rounded-md bg-green-100 p-4 text-green-800">{{ session('success') }}</div> {{-- kotak hijau --}}
            @endif {{-- akhir pesan berhasil --}}

            @if (session('error')) {{-- kalau ada pesan gagal --}}
                <div class="rounded-md bg-red-100 p-4 text-red-800">{{ session('error') }}</div> {{-- kotak merah --}}
            @endif {{-- akhir pesan gagal --}}

            {{ $slot }} {{-- isi dari masing-masing halaman --}}
        </main> {{-- akhir isi utama --}}
    </div> {{-- akhir latar --}}
</body> {{-- akhir badan --}}
</html> {{-- akhir dokumen --}}
