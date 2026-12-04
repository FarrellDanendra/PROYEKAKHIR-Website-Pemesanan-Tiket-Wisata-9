# mlaku.io — Website Pemesanan Tiket Wisata

**Project Akhir UAS Praktikum Pemrograman Berbasis Web Lanjut (PBWL)**  
**Tema:** Website Pemesanan Tiket Wisata  
**Repository:** `PROYEKAKHIR-Website-Pemesanan-Tiket-Wisata-9` (Kelompok 9)

---

## 1. Deskripsi Aplikasi

**mlaku.io** adalah aplikasi web pemesanan tiket destinasi wisata berbasis **Laravel** yang mendukung pengelolaan destinasi wisata, pemesanan dan pembayaran tiket secara daring, penerbitan e-ticket/invoice PDF beserta QR Code, verifikasi check-in di loket, manajemen promo, pengajuan refund, serta mekanisme pengajuan wisatawan untuk menjadi pengelola wisata.

Aplikasi ini menerapkan sistem autentikasi, otorisasi berbasis role menggunakan **Spatie Laravel Permission** (4 role), operasi CRUD penuh, integrasi antarmuka responsif, serta REST API v1 berbasis **Laravel Sanctum**.

### Teknologi yang Digunakan
- **Backend:** PHP `^8.3`, Laravel Framework `^13.17`
- **Autentikasi & Otorisasi:** Laravel Breeze `^2.4`, Spatie Laravel Permission `^8.5`, Laravel Sanctum `^4.5`
- **Dokumen & Tiket:** `barryvdh/laravel-dompdf` (Invoice/E-Ticket PDF), `chillerlan/php-qrcode` (QR Code tiket)
- **Frontend:** Blade Template, Tailwind CSS `^3.1.0`, Alpine.js `^3.4.2`, Vite `^8.0.0`, CSS kustom (`travela.css`, `admin-rubick.css`, `auth.css`)
- **Database:** SQLite / MySQL / PostgreSQL (mendukung konfigurasi Supabase & deployment Vercel melalui `vercel.json` dan `api/index.php`)

### Pembagian Role & Hak Akses (Spatie Permission)

| Role | Permission | Tanggung Jawab Utama |
| :--- | :--- | :--- |
| **Admin** | `kelola pengguna`, `kelola kategori`, `kelola wisata`, `verifikasi pemesanan`, `lihat laporan`, `pesan tiket` | Mengelola pengguna (ubah role & blokir/buka blokir), memverifikasi pengajuan pengelola, mengelola kategori wisata, mengelola promo tiket & subscriber, serta melihat ringkasan dan laporan. |
| **Pengelola** | `kelola kategori`, `kelola wisata`, `verifikasi pemesanan`, `lihat laporan` | Mengelola destinasi wisata miliknya (CRUD, kuota, harga, jadwal tutup/jam operasional), memverifikasi pembayaran dan pengajuan refund dari wisatawan, serta memantau laporan. |
| **Petugas** | `konfirmasi tiket` | Melakukan verifikasi/check-in kode tiket pengunjung di loket (`paid` menjadi `sudah_digunakan`) dan melihat riwayat check-in. |
| **Wisatawan** | `pesan tiket` | Menjelajahi katalog wisata, memesan & membayar tiket, mengunduh invoice/e-ticket PDF, mengajukan refund, memberi testimoni, serta mengajukan diri menjadi Pengelola Wisata. |

### Fitur Utama
- **Autentikasi & Profil:** Login, Registrasi (dengan validasi sisi klien dan server), Lupa/Reset Kata Sandi, serta Pengaturan Profil (`/profile`).
- **Katalog Wisata Publik (`/wisata` & `/wisata/{wisata}`):** Pencarian destinasi, filter kategori, informasi harga, kuota, jam operasional, dan ulasan/testimoni pengunjung.
- **Pemesanan & Pembayaran Tiket (`/pemesanan/pembayaran`):** Checkout pemesanan, penggunaan kode promo, unggah bukti pembayaran, dan status transaksi otomatis (termasuk kedaluwarsa otomatis).
- **E-Ticket & Invoice PDF (`/pemesanan/{pemesanan}/invoice`):** Pembuatan dokumen PDF lengkap dengan kode tiket dan QR Code.
- **Pengajuan Refund & Verifikasi:** Wisatawan dapat mengajukan refund untuk tiket yang memenuhi syarat; Pengelola dapat menyetujui atau menolak pengajuan.
- **Check-in Loket Petugas (`/petugas/checkin`):** Input kode tiket oleh Petugas untuk mengubah status tiket menjadi `sudah_digunakan` disertai notifikasi ke wisatawan.
- **Pengajuan Menjadi Pengelola Wisata (`/ajukan-pengelola`):** Wisatawan dapat mendaftar sebagai pengelola dengan mengunggah dokumen KTP dan izin usaha untuk diverifikasi Admin.
- **Notifikasi & Promo Newsletter:** Notifikasi status tiket/pengajuan untuk pengguna serta manajemen promo tiket dan subscriber newsletter (`/subscribe`) oleh Admin.
- **REST API v1 (`/api/v1`):** Endpoint publik dan terproteksi Bearer Token Sanctum (`/api/v1/login`, `/api/v1/wisata`, `/api/v1/kategori-wisata`, `/api/v1/pemesanan`) serta halaman uji coba klien API (`/klien-api`).

---

## 2. Link Hosting & Repository

- **Repository GitHub:** [https://github.com/FarrellDanendra/PROYEKAKHIR-Website-Pemesanan-Tiket-Wisata-9](https://github.com/FarrellDanendra/PROYEKAKHIR-Website-Pemesanan-Tiket-Wisata-9)
- **Link Hosting (Production):** [`https://tiket-pemesanan-wisata.vercel.app`](https://tiket-pemesanan-wisata.vercel.app/wisata)

---

## 3. Petunjuk Instalasi

### Prasyarat
Pastikan perangkat telah terpasang:
- **PHP** >= 8.3 (dengan ekstensi umum Laravel seperti `pdo`, `gd`, `mbstring`, `openssl`, `fileinfo`)
- **Composer**
- **Node.js** & **NPM**
- **Database** (SQLite, MySQL, atau PostgreSQL)

### Langkah Instalasi Lokal

1. **Clone repository**
   ```bash
   git clone https://github.com/FarrellDanendra/PROYEKAKHIR-Website-Pemesanan-Tiket-Wisata-9.git
   cd PROYEKAKHIR-Website-Pemesanan-Tiket-Wisata-9
   ```

2. **Install dependensi PHP dan JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file environment**
   Salin file `.env.example` menjadi `.env`, lalu buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi `DB_CONNECTION` (dan kredensial `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` jika memakai MySQL/PostgreSQL) di dalam `.env`. Jika memakai SQLite, pastikan file `database/database.sqlite` tersedia.

4. **Jalankan migrasi dan seeder database**
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan membuat seluruh tabel serta menjalankan `RoleSeeder`, `UserSeeder`, `WisataSeeder`, dan `PemesananSeeder`.

5. **Buat symbolic link storage**
   ```bash
   php artisan storage:link
   ```

6. **Build aset frontend**
   ```bash
   npm run build
   ```

7. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser di `http://localhost:8000`.

*(Opsional: Untuk instalasi cepat awal sesuai skrip di `composer.json`, tersedia perintah `composer run setup`.)*

### Akun Demo (Hasil Seeder)
Seluruh akun bawaan dari `UserSeeder` menggunakan kata sandi: **`password`**

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `password` |
| **Pengelola 1** | `pengelola1@gmail.com` | `password` |
| **Pengelola 2** | `pengelola2@gmail.com` | `password` |
| **Petugas** | `petugas@gmail.com` | `password` |
| **Wisatawan 1** | `wisatawan1@gmail.com` | `password` |
| **Wisatawan 2** | `wisatawan2@gmail.com` | `password` |

---

## 4. Alur Penggunaan

### A. Alur Wisatawan (Pengunjung)
1. **Jelajahi Destinasi:** Buka halaman utama (`/wisata`) untuk melihat daftar destinasi wisata, mencari berdasarkan kata kunci/kategori, serta melihat detail destinasi (`/wisata/{wisata}`).
2. **Registrasi / Login:** Daftar akun baru melalui `/register` (email `@gmail.com`, nomor telepon `08...`/`62...`, alamat, dan password minimal 8 karakter) atau masuk melalui `/login`.
3. **Pemesanan & Pembayaran:** Pilih destinasi, tanggal kunjungan, dan jumlah tiket untuk menuju halaman checkout (`/pemesanan/pembayaran`). Masukkan kode promo jika tersedia, pilih metode pembayaran, dan unggah bukti pembayaran.
4. **Pantau Pesanan & E-Ticket:** Buka Dashboard Wisatawan (`/wisatawan/dashboard`) untuk memantau status pesanan. Tiket yang sudah disetujui (`paid`) dapat dilihat detailnya dan diunduh sebagai Invoice/E-Ticket PDF (`/pemesanan/{pemesanan}/invoice`).
5. **Refund & Testimoni:** Wisatawan dapat mengajukan pengembalian dana melalui form refund (`/pemesanan/{pemesanan}/refund`) atau menuliskan ulasan pada halaman detail wisata.
6. **Pengajuan Jadi Pengelola:** Wisatawan dapat mendaftar menjadi pengelola wisata melalui `/ajukan-pengelola` dengan mengunggah KTP dan dokumen izin usaha.

### B. Alur Pengelola Wisata
1. **Login sebagai Pengelola** (`pengelola1@gmail.com`), lalu masuk ke Dashboard Pengelola (`/pengelola/dashboard`).
2. **Kelola Destinasi Wisata:** Buka `/kelola-wisata` untuk menambah (`/wisata/create`), mengubah (`/wisata/{wisata}/edit`), atau menghapus destinasi wisata beserta kuota dan jadwal operasionalnya.
3. **Verifikasi Pembayaran & Refund:** Buka daftar pemesanan (`/pemesanan`) untuk memeriksa bukti bayar wisatawan dan memberikan keputusan verifikasi pembayaran maupun pengajuan refund.
4. **Laporan:** Pantau rekapitulasi data transaksi dan pendapatan pada halaman `/laporan`.

### C. Alur Petugas Loket
1. **Login sebagai Petugas** (`petugas@gmail.com`), otomatis diarahkan ke Dashboard Petugas (`/petugas/dashboard`).
2. **Check-in Tiket:** Buka menu Check-in (`/petugas/checkin`), masukkan **Kode Tiket** milik pengunjung yang datang.
3. **Konfirmasi:** Sistem memvalidasi bahwa tiket berstatus `paid` dan belum pernah digunakan, lalu mengubah status menjadi `sudah_digunakan`, mencatat waktu kunjungan (`used_at`), dan menampilkan detail tiket terkonfirmasi (`/petugas/tiket/{pemesanan}`).

### D. Alur Admin
1. **Login sebagai Admin** (`admin@gmail.com`), masuk ke Dashboard Admin (`/admin/dashboard`).
2. **Kelola Pengguna & Verifikasi Pengelola:** Mengubah role atau memblokir/membuka blokir pengguna di `/admin/users`, serta menyetujui/menolak pengajuan pengelola wisata baru di `/admin/verifikasi-pengelola`.
3. **Kelola Kategori & Promo:** Mengatur kategori destinasi di `/kategori`, serta membuat kode promo tiket dan mengirimkannya ke subscriber newsletter di `/admin/promo`.
4. **Monitoring & Laporan:** Memantau ringkasan manajemen (`/manajemen/ringkasan`) dan laporan keseluruhan (`/laporan`).

---

## 5. Anggota Kelompok

| No | Nama | NIM | Role / Kontribusi |
| :-: | :--- | :--- | :--- |
| 1 | *FARRELL DANENDRA RAFIF BUSTOMI* | *250441100015* | *Mengerjakan setup awal project Laravel 13, struktur database (migration, model, factory, dan seeder), middleware, serta komponen kartu wisata. Mengembangkan fitur jadwal tutup, peta lokasi, metode pembayaran per wisata, promo tiket, newsletter, testimoni, dan notifikasi. Juga mengerjakan redesain tema website, login/register slider, tampilan responsif mobile, serta perbaikan sistem upload gambar dan dokumen agar kompatibel dengan Vercel* |
| 2 | *FITRIYAS* | *250441100146* | *Mengembangkan RESTful API v1 menggunakan Laravel Sanctum beserta halaman klien API (/klien-api) dengan Fetch API. Menyempurnakan alur pembayaran bertahap, fitur refund, laporan rekap, dan penghapusan ulasan. Juga mengerjakan validasi form, desain login/register dengan konsep glassmorphism, perbaikan tampilan dashboard, serta pengujian fitur.* |
| 3 | *RAHMAD WILLYADI RAMADHAN* | *250441100093* | *Memasang sistem login/register menggunakan Laravel Breeze dan pembagian empat role dengan Spatie Permission. Mengembangkan CRUD kategori dan wisata, validasi form, sistem pemesanan tiket, invoice PDF dengan QR Code, check-in petugas loket, serta manajemen dan pemblokiran pengguna oleh admin. Juga mengembangkan pengajuan dan verifikasi pengelola wisata, pengujian sistem, konfigurasi deployment ke Vercel dan Supabase, serta dokumentasi README.md.* |

