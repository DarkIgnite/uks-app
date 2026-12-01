<!DOCTYPE html> {{-- dokumen HTML untuk dijadikan PDF --}}
<html lang="id"> {{-- bahasa Indonesia --}}
<head> {{-- kepala --}}
    <meta charset="utf-8"> {{-- jenis karakter --}}
    <style> {{-- CSS biasa, karena PDF tidak membaca Tailwind --}}
        body { font-family: sans-serif; font-size: 11px; } {{-- huruf --}}
        h2, p { text-align: center; margin: 4px; } {{-- judul di tengah --}}
        table { width: 100%; border-collapse: collapse; margin-top: 12px; } {{-- tabel penuh --}}
        th, td { border: 1px solid #333; padding: 5px; text-align: left; } {{-- garis tabel --}}
        th { background: #e5e7eb; } {{-- warna judul kolom --}}
    </style> {{-- akhir CSS --}}
</head> {{-- akhir kepala --}}
<body> {{-- badan --}}
    <h2>Laporan Kunjungan UKS</h2> {{-- judul laporan --}}
    <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p> {{-- waktu cetak --}}
    @include('kunjungan.tabel') {{-- sisipkan tabel laporan --}}
</body> {{-- akhir badan --}}
</html> {{-- akhir dokumen --}}
