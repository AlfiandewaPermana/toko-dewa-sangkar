# TOKO DEWA SANGKAR
### Company Profile dan Backend Administrator Berbasis Laravel

**Project Rekayasa Web – Universitas Pamulang**

## Identitas Mahasiswa

| Keterangan | Informasi |
|---|---|
| Nama | Alfian Dewa Permana |
| NIM | 251011700203 |
| Kelas | CS03SIFE002 |
| Program Studi | Sistem Informasi |
| Judul Project | Toko Dewa Sangkar – Company Profile dan Backend Administrator Berbasis Laravel |

## Deskripsi Project

Toko Dewa Sangkar merupakan aplikasi website Company Profile yang dikembangkan untuk memperkenalkan usaha penjualan sangkar burung kepada masyarakat dan para pecinta burung.

Website ini dilengkapi dengan halaman administrator (backend) sehingga pengelola toko dapat mengatur informasi usaha, kategori produk, katalog sangkar burung, artikel, dan galeri melalui dashboard admin.

Project ini dikembangkan menggunakan framework Laravel dengan sistem autentikasi administrator secara manual.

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
- Pengelolaan Profil Toko.
- CRUD Kategori Produk.
- CRUD Produk Sangkar.
- CRUD Artikel dan Berita.
- CRUD Galeri.
- Upload dan pengelolaan gambar.
- Laporan Produk dalam format PDF.

### 3. Keamanan dan Validasi
- Autentikasi menggunakan Laravel Session.
- Password disimpan menggunakan Hash.
- Middleware untuk melindungi halaman administrator.
- Validasi input menggunakan Laravel Validation.
- Pembatasan format dan ukuran file gambar yang diunggah.

## Teknologi yang Digunakan

- **Framework:** Laravel 13.44.1
- **Bahasa Pemrograman:** PHP
- **Database:** MySQL
- **Frontend:** Blade Template, HTML, CSS, Bootstrap 5
- **PDF Generator:** DomPDF
- **Development Tools:** Visual Studio Code, Laragon, HeidiSQL

## Struktur Database

Database yang digunakan dalam project ini bernama:

`db_toko_dewa_sangkar`

Beberapa tabel utama:
- users
- profiles
- categories
- products
- articles
- galleries

Project juga menggunakan tabel pendukung bawaan Laravel untuk kebutuhan session, cache, migration, dan job.

## Instalasi Project

### 1. Clone Repository

```bash
git clone https://github.com/AlfiandewaPermana/toko-dewa-sangkar.git
```

Masuk ke folder project:

```bash
cd toko-dewa-sangkar
```

### 2. Install Dependency

```bash
composer install
```

### 3. Konfigurasi Environment

Salin file `.env.example` menjadi `.env`, kemudian sesuaikan konfigurasi database MySQL.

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
```

### 4. Buat Database

Buat database `db_toko_dewa_sangkar` melalui MySQL atau HeidiSQL.

Untuk menggunakan database dari hasil project, impor file SQL yang disediakan secara terpisah.

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Siapkan Storage Gambar

```bash
php artisan storage:link
```

### 7. Jalankan Aplikasi

```bash
php artisan serve
```

Buka website melalui browser:

`http://127.0.0.1:8000`

## Akses Website

| Halaman | URL |
|---|---|
| Website Publik | http://127.0.0.1:8000 |
| Administrator Login | http://127.0.0.1:8000/admin/login |
| Dashboard Admin | http://127.0.0.1:8000/admin/dashboard |

Akun administrator untuk demonstrasi diberikan secara terpisah dan tidak dicantumkan dalam repository publik.

## Database

File database SQL disediakan secara terpisah sebagai bagian dari kelengkapan pengumpulan project.

Nama file:

`db_toko_dewa_sangkar.sql`

## Penyimpanan File

File upload aplikasi disimpan pada persistent volume Wasmer
di lokasi `/app/storage/app/public`.


## Tujuan Pengembangan

Project ini dibuat sebagai implementasi pembelajaran Rekayasa Web, khususnya pengembangan backend Company Profile menggunakan Laravel, pengelolaan database MySQL, autentikasi manual, CRUD, upload gambar, validasi form, dan pembuatan laporan PDF.

---

**Dikembangkan oleh Alfian Dewa Permana**

Universitas Pamulang – Program Studi Sistem Informasi

*Project Rekayasa Web*