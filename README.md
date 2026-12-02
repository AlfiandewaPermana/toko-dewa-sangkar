# TOKO DEWA SANGKAR
### Company Profile dan Backend Administrator Berbasis Laravel

**Project Rekayasa Web – Universitas Pamulang**  
**Tugas Project Sebelum UAS**

---

## Identitas Mahasiswa

| Keterangan | Informasi |
|---|---|
| Nama | Alfian Dewa Permana |
| NIM | 251011700203 |
| Kelas | CS03SIFE002 |
| Program Studi | Sistem Informasi |
| Fakultas | Ilmu Komputer |
| Universitas | Universitas Pamulang |
| Mata Kuliah | Rekayasa Web |
| Judul Project | Toko Dewa Sangkar – Company Profile dan Backend Administrator Berbasis Laravel |

## Link Project

| Keterangan | Link |
|---|---|
| Repository GitHub | https://github.com/AlfiandewaPermana/toko-dewa-sangkar |
| Website Online | https://toko-dewa-sangkar.wasmer.app |
| Login Administrator | https://toko-dewa-sangkar.wasmer.app/admin/login |

## Deskripsi Project

Toko Dewa Sangkar merupakan aplikasi website Company Profile
yang dikembangkan untuk memperkenalkan usaha penjualan sangkar
burung kepada masyarakat dan para pecinta burung.

Website ini dilengkapi dengan halaman administrator (backend)
sehingga pengelola toko dapat mengatur informasi usaha,
kategori produk, katalog sangkar burung, artikel, dan galeri
melalui dashboard administrator.

Project ini dikembangkan menggunakan framework Laravel dengan
sistem autentikasi administrator secara manual, pengelolaan
database MySQL, validasi form, upload gambar, serta pembuatan
laporan produk dalam format PDF.

Website juga telah berhasil di-deploy secara online menggunakan
Wasmer melalui repository GitHub dan menggunakan S3 Cloud Storage
untuk penyimpanan gambar.

---

## Fitur Website

### 1. Halaman Publik

- Home / Beranda.
- Tentang Kami.
- Katalog Produk Sangkar.
- Detail Produk.
- Artikel dan Informasi.
- Detail Artikel.
- Galeri Toko.
- Halaman Kontak.
- Tombol komunikasi melalui WhatsApp.

### 2. Backend Administrator

- Login dan Logout Administrator secara manual.
- Dashboard dengan ringkasan jumlah data.
- CRUD Profil Toko.
- CRUD Kategori Produk.
- CRUD Produk Sangkar.
- CRUD Artikel dan Berita.
- CRUD Galeri.
- Upload, penggantian, dan penghapusan gambar.
- Laporan Produk dalam format PDF.

### 3. Keamanan dan Validasi

- Autentikasi menggunakan Laravel Session.
- Password disimpan menggunakan Hash.
- Middleware untuk melindungi halaman administrator.
- Perlindungan form menggunakan CSRF Token.
- Validasi input menggunakan Laravel Validation.
- Pembatasan format dan ukuran file gambar.
- Konfirmasi sebelum penghapusan data.
- Kredensial database dan S3 disimpan melalui Environment Variables.

### 4. Penyimpanan Gambar

- Penyimpanan lokal untuk lingkungan development.
- Penyimpanan S3 Cloud Storage untuk lingkungan hosting Wasmer.
- Upload gambar pada menu Profil Toko, Produk, Artikel, dan Galeri.
- Pengelolaan gambar menggunakan Laravel Filesystem.
- Penyimpanan cloud yang tidak bergantung pada filesystem
  sementara aplikasi saat deployment.

---

## Kesesuaian dengan Ketentuan Tugas

| No. | Ketentuan Tugas | Implementasi |
|---|---|---|
| 1 | Authentication Manual | Login dan Logout menggunakan Laravel Session |
| 2 | Password Hash | Menggunakan Laravel Hash |
| 3 | Middleware | AdminMiddleware |
| 4 | CRUD Profil Perusahaan | CRUD Profil Toko |
| 5 | CRUD Produk atau Layanan | CRUD Produk Sangkar |
| 6 | CRUD Artikel atau Berita | CRUD Artikel |
| 7 | CRUD Galeri | CRUD Galeri Toko |
| 8 | Report PDF | Laporan Produk menggunakan DomPDF |
| 9 | Dashboard Admin | Ringkasan jumlah data dan menu pengelolaan |
| 10 | Validasi Form | Laravel Validation |
| 11 | Upload File atau Gambar | Profil, Produk, Artikel, dan Galeri |
| 12 | Deployment Online (Bonus) | Wasmer melalui GitHub |

Project ini tidak menggunakan Laravel Breeze, Laravel UI,
Jetstream, Fortify, atau package autentikasi lainnya.

---

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Framework | Laravel 13.44.1 |
| Bahasa Pemrograman | PHP 8.3 |
| Database | MySQL |
| Frontend | Blade Template, HTML, CSS, Bootstrap 5 |
| Asset Build Tool | Vite |
| PDF Generator | DomPDF |
| Cloud Storage | Wasmer S3 |
| Filesystem Adapter | Flysystem AWS S3 |
| Hosting | Wasmer |
| Version Control | Git dan GitHub |
| Code Editor | Visual Studio Code |
| Local Development | Laragon |
| Database Management | HeidiSQL |

---

## Struktur Database

Database yang digunakan dalam project ini bernama:

`db_toko_dewa_sangkar`

### Tabel Utama

| Tabel | Fungsi |
|---|---|
| users | Menyimpan data akun administrator |
| profiles | Menyimpan informasi profil toko |
| categories | Menyimpan kategori produk |
| products | Menyimpan data produk sangkar |
| articles | Menyimpan artikel dan berita |
| galleries | Menyimpan data galeri toko |

Project juga menggunakan tabel pendukung bawaan Laravel
untuk kebutuhan session, cache, migration, dan job.

---

## Struktur Project

```text
toko-dewa-sangkar/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
├── routes/
│   └── web.php
├── storage/
│   └── app/
│       └── public/
├── .env.example
├── .gitignore
├── Anybuild
├── artisan
├── composer.json
├── composer.lock
├── package.json
└── README.md
```

---

## Persyaratan Instalasi

Pastikan perangkat telah memiliki:

- PHP 8.3 atau versi yang kompatibel.
- Composer.
- MySQL.
- Node.js 24 dan NPM.
- Git.
- Laragon atau web server yang kompatibel.

## Instalasi Project

### 1. Clone Repository

```bash
git clone https://github.com/AlfiandewaPermana/toko-dewa-sangkar.git
```

Masuk ke direktori project:

```bash
cd toko-dewa-sangkar
```

### 2. Install Dependency PHP

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`.

Untuk Windows:

```powershell
Copy-Item .env.example .env
```

Untuk Linux atau macOS:

```bash
cp .env.example .env
```

Sesuaikan konfigurasi database lokal:

```env
APP_NAME="Toko Dewa Sangkar"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_toko_dewa_sangkar
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=local
PUBLIC_STORAGE_DRIVER=local
```

Konfigurasi username dan password database dapat disesuaikan
dengan lingkungan masing-masing.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Siapkan Database

Buat database melalui MySQL atau HeidiSQL dengan nama:

`db_toko_dewa_sangkar`

Terdapat dua pilihan untuk menyiapkan database.

#### Pilihan A - Menggunakan Database Project

Impor file berikut melalui HeidiSQL:

`db_toko_dewa_sangkar.sql`

File SQL disediakan secara terpisah dalam berkas
pengumpulan tugas.

Pilihan ini digunakan apabila ingin menjalankan aplikasi
dengan data produk, artikel, galeri, dan profil toko
yang telah tersedia.

#### Pilihan B - Menggunakan Database Baru

Apabila menggunakan database kosong tanpa file SQL,
jalankan perintah:

```bash
php artisan migrate
```

Data profil, produk, artikel, kategori, dan galeri
dapat ditambahkan melalui halaman administrator.

### 6. Siapkan Akun Administrator

Untuk membuat akun administrator lokal, jalankan:

```bash
php artisan db:seed --class=AdminSeeder
```

Seeder akan membuat atau memperbarui akun administrator
dan menampilkan email serta password sementara pada terminal.

Simpan password tersebut untuk digunakan saat login.

Perintah ini hanya digunakan pada lingkungan lokal.
Menjalankan kembali AdminSeeder akan mengganti password
administrator dengan password acak yang baru.

### 7. Install Dependency Frontend

```bash
npm install
npm run build
```

### 8. Siapkan Penyimpanan Gambar

Pastikan direktori berikut tersedia:

```text
storage/app/public/
```

Apabila menggunakan database SQL yang telah berisi data,
salin file gambar yang disediakan bersama source code
ke direktori tersebut dengan struktur:

```text
storage/app/public/
├── articles/
├── galleries/
├── products/
└── profiles/
```

Jalankan perintah:

```bash
php artisan storage:link
```

Apabila symbolic link sudah tersedia dan berfungsi,
perintah tersebut tidak perlu dijalankan kembali.

Aplikasi juga memiliki route untuk menampilkan gambar
langsung melalui Laravel Filesystem.

### 9. Bersihkan Cache

```bash
php artisan optimize:clear
```

### 10. Jalankan Aplikasi

```bash
php artisan serve
```

Buka website melalui browser:

http://127.0.0.1:8000

Apabila menggunakan virtual host Laragon, sesuaikan
APP_URL dengan alamat virtual host yang digunakan.

---

## Akses Aplikasi Lokal

| Halaman | URL |
|---|---|
| Website Publik | http://127.0.0.1:8000 |
| Tentang Kami | http://127.0.0.1:8000/tentang |
| Produk | http://127.0.0.1:8000/produk |
| Artikel | http://127.0.0.1:8000/artikel |
| Galeri | http://127.0.0.1:8000/galeri |
| Kontak | http://127.0.0.1:8000/kontak |
| Login Administrator | http://127.0.0.1:8000/admin/login |
| Dashboard Administrator | http://127.0.0.1:8000/admin/dashboard |
| Report PDF | http://127.0.0.1:8000/admin/reports/products |

Akun administrator untuk website online diberikan secara
terpisah dan tidak dicantumkan dalam repository publik.

---

## Deployment Wasmer

Project ini telah berhasil di-deploy menggunakan Wasmer
melalui repository GitHub pada branch `main`.

Website dapat diakses melalui:

https://toko-dewa-sangkar.wasmer.app

Deployment menggunakan konfigurasi Anybuild dengan
PHP, Composer, NPM, dan Laravel.

Database dan konfigurasi aplikasi dikelola melalui
environment variables pada dashboard Wasmer.

---

## Konfigurasi Penyimpanan File

Project menggunakan dua metode penyimpanan melalui
Laravel Filesystem.

### Local Development

```env
PUBLIC_STORAGE_DRIVER=local
```

File gambar disimpan pada:

```text
storage/app/public/
```

### Production / Wasmer

```env
PUBLIC_STORAGE_DRIVER=s3
```

File gambar disimpan menggunakan S3 Cloud Storage.

Konfigurasi S3 menggunakan environment variables berikut:

```env
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=
AWS_BUCKET=
AWS_ENDPOINT=
AWS_USE_PATH_STYLE_ENDPOINT=true
```

Nilai kredensial S3 diatur secara terpisah melalui
environment variables pada dashboard Wasmer.

Controller tetap menggunakan disk `public` sehingga
mekanisme upload gambar dapat digunakan pada lingkungan
lokal maupun hosting.

Gambar ditampilkan melalui route Laravel dengan format:

```text
/storage/{folder}/{filename}
```

Dengan metode ini, aplikasi tidak bergantung pada
symbolic link atau mount volume pada hosting Wasmer
untuk menampilkan gambar.

---

## Laporan PDF

Aplikasi menyediakan fitur cetak laporan data produk
menggunakan DomPDF.

Informasi yang ditampilkan meliputi:

- Nomor urut.
- Nama produk.
- Kategori produk.
- Harga produk.
- Jumlah stok.
- Status produk.
- Total produk.
- Total stok.
- Tanggal cetak.
- Nama administrator.

Laporan dapat dibuka, diunduh, dan dicetak melalui
halaman administrator.

---

## Keamanan Repository

File berikut tidak disertakan dalam repository publik:

- File `.env` yang berisi konfigurasi rahasia.
- Password database.
- Access Key dan Secret Key S3.
- Password administrator.
- File database SQL pengumpulan.
- File log aplikasi.

File `.env.example` digunakan sebagai contoh konfigurasi.

---

## Kelengkapan Pengumpulan Tugas

Berkas pengumpulan project meliputi:

1. Source code project Laravel.
2. File database `db_toko_dewa_sangkar.sql`.
3. File gambar pendukung project.
4. Video screen recording demonstrasi aplikasi.
5. Link repository GitHub.
6. Link Google Drive video demonstrasi.
7. Link hosting Wasmer.
8. Lembar identitas pengumpulan dalam format Word atau PDF.

---

## Tujuan Pengembangan

Project ini dibuat sebagai implementasi pembelajaran
Rekayasa Web, khususnya pengembangan backend Company Profile
menggunakan Laravel, pengelolaan database MySQL,
autentikasi manual, CRUD, upload gambar, validasi form,
pembuatan laporan PDF, serta deployment aplikasi secara online.

---

**Dikembangkan oleh Alfian Dewa Permana**

**NIM: 251011700203**

Universitas Pamulang  
Fakultas Ilmu Komputer  
Program Studi Sistem Informasi

*Project Rekayasa Web – Tugas Sebelum UAS*
