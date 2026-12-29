# ⚽ FutsalHub Arena — Sistem Reservasi Lapangan Futsal Online

**Arsitektur:** Laravel 13 (PHP 8.3+), Laravel Sanctum, MySQL InnoDB, Vite 6, Blade Templates, Vanilla JavaScript (ES Modules), dan Pure CSS.

## 📌 Deskripsi Project

**FutsalHub Arena** adalah aplikasi berbasis web untuk mengelola pemesanan lapangan futsal secara online pada satu lokasi venue (*Single-Venue*).

Pelanggan dapat melihat ketersediaan jadwal kedua lapangan secara langsung, mendaftar atau masuk ke akun pelanggan, mengunci slot jam main selama 5 menit untuk mencegah pemesanan ganda, melakukan pembayaran penuh secara online melalui **QRIS**, mengunduh **E-Tiket Digital (PDF & QR Code)**, serta memantau riwayat booking pribadi di halaman profil.

Aplikasi memiliki dua lapangan dengan jenis permukaan dan tarif berbeda:

| Lapangan | Jenis Permukaan | Sesi Siang (08:00 - 15:00 WIB) | Sesi Malam / Peak (15:00 - 24:00 WIB) |
|---|---|---:|---:|
| Lapangan 1 | Vinyl Indoor | Rp120.000 / jam | Rp160.000 / jam |
| Lapangan 2 | Rumput Sintetis | Rp130.000 / jam | Rp170.000 / jam |

- **Jam Operasional:** 08.00–24.00 WIB (16 slot per lapangan per hari, durasi 1 jam/slot).
- **Jam Peak (Sesi Malam):** Mulai pukul 15.00–24.00 WIB.
- **Skema Pembayaran:** Lunas 100% secara online via QRIS (tanpa DP dan tanpa sisa tagihan di lokasi).

---

## 🏛️ Fitur Utama Sistem

### 1. Halaman Utama & Booking Pelanggan (`/`)
- Menampilkan informasi venue, fasilitas arena, katalog 2 jenis lapangan, serta alur reservasi 5 langkah interaktif (*1 Pilih Lapangan → 2 Pilih Tanggal → 3 Pilih Jam → 4 Pembayaran → 5 Kode Tiket*).
- Kalender 7 hari ke depan lengkap dengan indikator sisa slot tersedia.
- 16 slot waktu per hari terbagi menjadi **Sesi Siang (08:00 - 15:00)** dan **Sesi Malam (15:00 - 24:00)**.
- Mewajibkan pelanggan login terlebih dahulu saat hendak mengunci slot jam main.
- Mengunci slot terpilih selama **5 menit (300 detik)** dengan countdown timer real-time dan mekanisme *pessimistic database locking*.
- Modal pembayaran **Lunas via QRIS** yang menghasilkan QR Code secara dinamis.
- Mendukung tema **Terang (Light)** dan **Gelap (Dark)** serta tata letak responsif (*mobile-first*).

### 2. Halaman Login & Pendaftaran Pelanggan (`/login`)
- Registrasi akun pelanggan menggunakan Nama Lengkap/Tim, Nomor WhatsApp aktif (normalisasi otomatis awalan `62` ke `0`), dan Password minimal 6 karakter.
- Login menggunakan Nomor WhatsApp dan Password berbasis token **Laravel Sanctum**.
- Dilengkapi tombol ikon mata untuk melihat/menyembunyikan password.

### 3. Halaman Profil & Riwayat Booking Saya (`/profil`)
- Terproteksi token autentikasi Sanctum sehingga pelanggan hanya melihat data profil dan riwayat reservasi miliknya sendiri.
- Menampilkan daftar seluruh booking pelanggan dengan status **Lunas** (atau *Dibatalkan*), detail lapangan, tanggal, jam bermain, nominal bayar QRIS, serta tautan langsung ke E-Tiket.

### 4. Halaman E-Tiket Digital (`/tiket`)
- Menampilkan QR Code unik berisi kode booking (`FUT-YYYYMMDD-HH-XXXX`).
- Menampilkan detail pemesan, lapangan, jadwal bermain, nominal pembayaran QRIS, dan status pembayaran **Lunas**.
- Menyediakan fitur **Unduh PDF** (`html2pdf.js`), tombol **Kembali ke Beranda**, serta tombol ikon panah di pojok kiri atas untuk kembali ke halaman riwayat profil.

---

## 🔐 Mekanisme Sistem

- **Customer Auth (Sanctum):** Token Bearer disimpan setelah login/registrasi untuk melindungi aksi kunci slot, konfirmasi pembayaran, dan riwayat pribadi.
- **Atomic Slot Locking (TTL 300 Detik):** Menggunakan `DB::transaction` dan `lockForUpdate()` di MySQL InnoDB agar dua pelanggan tidak bisa mengunci atau memesan slot yang sama secara bersamaan.
- **Server-Side Calculation:** Penentuan tarif Siang vs Malam (mulai 15:00) dan nominal pembayaran penuh 100% dihitung di sisi server (`App\Services\BookingEngineService`).
- **Audit Trail:** Setiap transaksi tercatat pada tabel `payment_transactions` dan log aktivitas pada tabel `system_logs`.

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.3+ & Laravel 13 | Backend framework, REST API (`/api/*`), Eloquent ORM, Migrations & Seeders |
| Laravel Sanctum 4 | Autentikasi API pelanggan berbasis Bearer token |
| MySQL InnoDB | Database relasional & *pessimistic row locking* |
| Blade Templates & Pure CSS | Antarmuka halaman web, tema Gelap/Terang, dan tata letak responsif |
| Vite 6 & Vanilla JS (ES Modules) | Asset bundler & logika interaktif frontend (`resources/js/*`) |
| `qrcode.min.js` & `html2pdf.js` | Generasi QR Code QRIS/E-Tiket dan ekspor tiket ke PDF |

---

## 🚀 Cara Menjalankan Aplikasi

### 1. Persiapan
Pastikan sudah terinstal di komputer Anda:
- PHP `^8.3` dan Composer
- Node.js & NPM
- MySQL (melalui XAMPP, Laragon, atau MySQL Server)

### 2. Instalasi Dependensi & Konfigurasi `.env`
Buka terminal pada direktori project:

```bash
cd E:\Download\project_booking
composer install
npm install
```

Salin file `.env.example` menjadi `.env` (jika belum ada), lalu atur koneksi database MySQL pada `.env` (contoh `DB_CONNECTION=mysql`, `DB_DATABASE=futsal_distributed`, `DB_USERNAME=root`, `DB_PASSWORD=`) dan buat database tersebut di MySQL.

Generate application key Laravel:

```bash
php artisan key:generate
```

### 3. Migrasi Database & Seeding Data Lapangan
Jalankan migrasi tabel beserta seeder untuk mengisi data awal 2 lapangan (`CourtSeeder`):

```bash
php artisan migrate --seed
```

### 4. Build Asset Frontend & Jalankan Server
Compile aset Vite dan jalankan server pengembangan Laravel:

```bash
npm run build
php artisan serve --host=127.0.0.1 --port=8000
```

*(Opsional saat pengembangan frontend aktif, dapat menjalankan `npm run dev` di terminal terpisah).*

### 5. Mengakses Aplikasi

| Halaman | URL |
|---|---|
| Beranda & Booking Lapangan | `http://127.0.0.1:8000/` |
| Login & Daftar Pelanggan | `http://127.0.0.1:8000/login` |
| Profil & Riwayat Booking | `http://127.0.0.1:8000/profil` |
| E-Tiket Digital | `http://127.0.0.1:8000/tiket?code=KODE_BOOKING` |

---

## 📡 Ringkasan Endpoint API (`/api`)

- **Publik:**
  - `POST /api/auth/register` — Daftar akun pelanggan baru
  - `POST /api/auth/login` — Masuk dan dapatkan token Sanctum
  - `GET /api/courts` — Daftar lapangan aktif
  - `GET /api/schedule?court_id=1&date=YYYY-MM-DD` — Status 16 slot per hari
  - `GET /api/days-summary?court_id=1&dates=...` — Ringkasan sisa slot 7 hari
  - `GET /api/tickets/{code}` — Detail tiket berdasarkan kode booking
- **Wajib Login (`Authorization: Bearer <token>`):**
  - `POST /api/auth/logout` — Keluar & hapus token aktif
  - `GET /api/me` — Data profil pelanggan
  - `GET /api/my-bookings` — Riwayat booking milik pelanggan login
  - `POST /api/locks/acquire` — Kunci slot sementara 5 menit
  - `POST /api/locks/release` — Lepas kunci slot saat batal checkout
  - `POST /api/bookings/confirm` — Konfirmasi pembayaran lunas QRIS & terbitkan E-Tiket

---

## 📁 Struktur Folder Utama Project

```text
project_booking/
├── app/
│   ├── Http/Controllers/Api/
│   │   ├── AuthController.php
│   │   ├── BookingController.php
│   │   └── ScheduleController.php
│   ├── Models/
│   │   ├── Booking.php
│   │   ├── Court.php
│   │   ├── Customer.php
│   │   ├── PaymentTransaction.php
│   │   ├── SlotLock.php
│   │   └── SystemLog.php
│   └── Services/
│       └── BookingEngineService.php
├── config/
│   └── futsal.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── CourtSeeder.php
│       └── DatabaseSeeder.php
├── public/
│   ├── css/style.css
│   └── js/qrcode.min.js
├── resources/
│   ├── js/
│   │   ├── api.js
│   │   ├── index.js
│   │   ├── login.js
│   │   ├── profil.js
│   │   ├── theme.js
│   │   └── tiket.js
│   └── views/
│       ├── index.blade.php
│       ├── login.blade.php
│       ├── profil.blade.php
│       └── tiket.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── PRD_FutsalHub_Arena.md
├── README.md
└── vite.config.js
```

---

## 🎯 Tujuan Pengembangan

FutsalHub Arena dikembangkan untuk menyediakan sistem reservasi lapangan futsal online yang terstruktur, bebas bentrok jadwal melalui mekanisme penguncian atomik, menjaga privasi riwayat pelanggan melalui autentikasi akun, serta mempermudah pembayaran dan penerbitan E-Tiket digital.
