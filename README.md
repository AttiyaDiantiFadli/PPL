# Web Monitoring Skripsi

Sistem informasi monitoring skripsi berbasis Laravel untuk mengelola data mahasiswa, dosen, jadwal sidang, bimbingan, progres skripsi, dan rekapitulasi.

**Tugas:** Proyek Pengenalan Lapangan Persekolahan (PPL) — Universitas Bengkulu

## Fitur

- **Landing page** — halaman publik aplikasi
- **Login multi-role** — mahasiswa, dosen, admin (satu form login, redirect otomatis sesuai role)
- **Mahasiswa** — registrasi data diri & data skripsi, ajukan bimbingan, lihat progres skripsi, profil
- **Dosen** — daftar bimbingan, beri hasil & komentar bimbingan, profil
- **Admin** — CRUD data mahasiswa, dosen, skripsi, bimbingan, jadwal sidang, akun pengguna, rekapitulasi

## Kebutuhan Sistem

| Komponen | Versi |
|---|---|
| PHP | **8.1 atau lebih baru** (diuji di PHP 8.3) |
| Composer | 2.x |
| Database | SQLite (default, tanpa setup) **atau** MySQL 8 |
| Node.js / NPM | *opsional* — hanya jika ingin build ulang aset Vite |

Ekstensi PHP yang dibutuhkan: `pdo_sqlite` (atau `pdo_mysql`), `gd`, `mbstring`, `openssl`, `fileinfo`, `zip`, `xml`, `ctype`, `curl`, `dom`, `tokenizer`.

> Catatan: tampilan aplikasi memakai aset statis yang sudah tersedia di `public/assets/`, jadi **tidak perlu** menjalankan `npm install` / `npm run dev` untuk menjalankan aplikasi.

## Langkah Instalasi (komputer baru)

### 1. Clone repositori

```bash
git clone https://github.com/AttiyaDiantiFadli/PPL.git
cd PPL
```

### 2. Install dependency PHP

```bash
composer install
```

### 3. Siapkan file environment

```bash
# Linux / macOS
cp .env.example .env

# Windows (PowerShell)
Copy-Item .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Siapkan database

**Opsi A — SQLite (paling mudah, direkomendasikan untuk mencoba)**

Tidak ada yang perlu diubah di `.env` (default `DB_CONNECTION=sqlite`). Buat file database kosong, lalu jalankan migrasi + seeder:

```bash
# Linux / macOS
touch database/database.sqlite

# Windows (PowerShell)
New-Item -ItemType File -Path database/database.sqlite -Force

php artisan migrate --seed
```

**Opsi B — MySQL**

1. Buat database kosong, misalnya:
   ```sql
   CREATE DATABASE `web-monitorskripsi` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Di `.env`, ubah:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=web-monitorskripsi
   DB_USERNAME=root
   DB_PASSWORD=
   ```
3. Jalankan migrasi + seeder:
   ```bash
   php artisan migrate --seed
   ```

### 6. Buat symbolic link storage *(opsional, hanya bila memakai storage link)*

```bash
php artisan storage:link
```

### 7. Jalankan aplikasi

```bash
php artisan serve
```

Buka browser: **http://127.0.0.1:8000**

## Akun Demo (hasil seeder)

Semua akun dibuat oleh `DummyUsersSeeder` saat menjalankan `php artisan migrate --seed`.

| Role | Username | Password |
|---|---|---|
| Admin | `Admin01` | `123456` |
| Dosen | `197104031997021001` | `123456` |
| Dosen | `197403061999032001` | `197403061999032001` |
| Mahasiswa | `C1C021001` | `C1C021001` |
| Mahasiswa | `C1C021002` | `C1C021002` |

> Pola umum: **mahasiswa** memakai NPM sebagai username & password; **dosen** memakai NIP sebagai username & password (kecuali dosen pertama: password `123456`).

## Perintah Artisan yang Berguna

```bash
php artisan migrate:fresh --seed   # reset database + isi ulang data awal
php artisan route:list             # lihat semua route
php artisan config:clear           # bersihkan cache config
php artisan optimize:clear         # bersihkan seluruh cache
```

## Struktur Folder Penting

```
app/
  Http/Controllers/   Controller untuk admin, dosen, mahasiswa
  Http/Middleware/    UserAkses (pembatasan akses per role)
  Livewire/           Komponen Livewire tabel (admin, dosen, mahasiswa)
  Models/             User, Mahasiswa, Dosen, Skripsi, Jadwal, Bimbingan, dll
database/
  migrations/         Skema tabel
  seeders/            Data awal (BabSeeder, DummyUsersSeeder, DosenSeeder)
public/
  assets/             Aset template (CSS/JS/fonts)
  Foto Dosen/         Upload foto dosen
  Foto Mahasiswa/     Upload foto mahasiswa
resources/views/      Blade template (Admin, Dosen, Mahasiswa, Layout)
routes/web.php        Definisi route
```

## Troubleshooting

| Masalah | Solusi |
|---|---|
| `could not find driver` | Aktifkan ekstensi `pdo_sqlite` atau `pdo_mysql` di `php.ini`, lalu restart terminal |
| `No application encryption key has been specified` | Jalankan `php artisan key:generate` |
| `Class "Database\Seeders\..." not found` | Jalankan `composer dump-autoload` lalu ulangi `php artisan migrate --seed` |
| Halaman tampil tanpa CSS | Pastikan folder `public/assets/vendor` ada di project |
| `Failed opening required .../vendor/autoload.php` | Jalankan `composer install` |
| Error koneksi MySQL `Connection refused` | Pastikan MySQL service berjalan, atau pakai opsi SQLite |

## Lisensi

Project ini dibuat untuk keperluan akademik (PPL) — Universitas Bengkulu.
