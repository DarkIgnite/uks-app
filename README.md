# Sistem Informasi UKS

Aplikasi web untuk mengelola data siswa, obat, dan kunjungan siswa ke Unit Kesehatan Sekolah (UKS).
Dibuat dengan **Laravel 12**, **MySQL**, **Laravel Breeze**, dan **Tailwind CSS** untuk Pra Asesmen PKL PPLG 2026/2027.

## Fitur

| Fitur | Keterangan |
|---|---|
| CRUD Siswa | Tambah, tampil, ubah, hapus, dan riwayat kunjungan per siswa |
| CRUD Obat | Obat dan perlengkapan P3K dengan stok, tanggal kadaluarsa, dan foto |
| CRUD Kunjungan | Mencatat siapa, keluhan, obat, jumlah, dan tanggal kunjungan |
| Kadaluarsa | Obat yang sudah kadaluarsa tidak bisa diberikan |
| Stok otomatis | Stok berkurang saat obat diberikan dan kembali saat data dihapus |
| Login & Logout | Memakai Laravel Breeze |
| Role | `admin` (akses penuh) dan `user` (petugas) |
| Dashboard | Total data, obat terbanyak diberikan, stok menipis, hampir kadaluarsa, kunjungan terbaru |
| Pencarian & Filter | Siswa (nama/no HP, kelas, jurusan), obat (nama, kategori), kunjungan (nama/keluhan, tanggal) |
| Export | Laporan kunjungan ke PDF dan Excel, mengikuti filter |

## Hak Akses

| Halaman | Admin | User |
|---|:---:|:---:|
| Dashboard, lihat siswa/obat/kunjungan | ✅ | ✅ |
| Tambah kunjungan, export PDF/Excel | ✅ | ✅ |
| Tambah, ubah, hapus siswa dan obat | ✅ | ❌ |
| Ubah dan hapus kunjungan | ✅ | ❌ |

## Struktur Database

```mermaid
erDiagram
    SISWA ||--o{ KUNJUNGAN : "melakukan"
    OBAT ||--o{ KUNJUNGAN : "diberikan pada"
    SISWA {
        bigint id PK
        string nama
        string kelas
        string jurusan
        enum jenis_kelamin
        string no_hp
    }
    OBAT {
        bigint id PK
        string nama_obat
        string kategori
        int jumlah_stok
        string satuan
        date tanggal_kadaluarsa
        string foto
    }
    KUNJUNGAN {
        bigint id PK
        bigint siswa_id FK
        bigint obat_id FK
        date tanggal_kunjungan
        text keluhan
        int jumlah_obat
    }
```

Nama database: `uks_pplg`. Setiap tabel juga punya `created_at` dan `updated_at`. Kolom `foto` ditambahkan untuk fitur upload foto obat, dan tabel `users` bawaan Laravel ditambah kolom `role`.

## Cara Menjalankan

Kebutuhan: PHP 8.2 atau lebih baru (extension `gd` dan `zip` aktif), Composer, Node.js, MySQL (contoh: Laragon).

```bash
git clone https://github.com/DarkIgnite/uks-app.git
cd uks-app
composer install
copy .env.example .env
php artisan key:generate
```

Buat database `uks_pplg`, sesuaikan `DB_USERNAME` dan `DB_PASSWORD` di `.env`, lalu:

```bash
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Buka http://127.0.0.1:8000

## Akun Contoh

| Role | Email | Password |
|---|---|---|
| Admin | admin@uks.test | password |
| User | petugas@uks.test | password |

> Akun ini hanya untuk percobaan. Ganti password sebelum aplikasi dipakai online.

## Struktur Folder Penting

```
app/Models                  Siswa, Obat, Kunjungan (Eloquent ORM)
app/Http/Controllers        Dashboard, Siswa, Obat, Kunjungan
app/Http/Middleware         AdminMiddleware (cek role)
app/Exports                 KunjunganExport (Excel)
database/migrations         Struktur tabel
database/seeders            Data contoh
resources/views             Tampilan Blade
routes/web.php              Daftar alamat URL
```

## Deploy ke Vercel

Vercel menjalankan aplikasi ini sebagai container dari file `Dockerfile.vercel`. Database memakai layanan MySQL-compatible terpisah (contoh: TiDB Cloud Starter).

1. Buat database `uks_pplg` di layanan database.
2. Jalankan `php artisan migrate --seed --force` dari komputer lokal dengan variabel `DB_*` dan `MYSQL_ATTR_SSL_CA` mengarah ke database online (password jangan di-commit).
3. Import repository ini di Vercel, lalu isi Environment Variables: `APP_KEY`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
4. Klik Deploy, login, lalu ganti password akun contoh.

Catatan: penyimpanan container tidak permanen, jadi foto obat yang diupload di versi online bisa hilang setelah server tidur atau deploy ulang.

## Panduan Deploy Hosting Biasa

Contoh untuk hosting yang mendukung PHP 8.2+ dan MySQL.

1. Di komputer sendiri jalankan `npm run build`, lalu `composer install --no-dev --optimize-autoloader`.
2. Upload project ke hosting. Arahkan *document root* domain ke folder `public`.
3. Buat database di hosting, lalu isi `.env`:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-kamu
   DB_HOST=...
   DB_DATABASE=...
   DB_USERNAME=...
   DB_PASSWORD=...
   ```
4. Jalankan `php artisan key:generate` (sekali saja), `php artisan migrate --seed --force`, dan `php artisan storage:link`.
5. Login, lalu langsung ganti password kedua akun contoh.

Kalau hosting tidak menyediakan terminal, import database dari file `.sql` hasil export phpMyAdmin lokal.
