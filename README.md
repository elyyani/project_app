# ⚽ FutsalHub Arena — Sistem Pemesanan dan POS Kasir Lapangan Futsal

**Arsitektur:** PHP Native 8+, MySQL InnoDB, Vanilla JavaScript, dan Pure CSS.

## 📌 Deskripsi Project

**FutsalHub Arena** merupakan aplikasi berbasis web untuk mengelola pemesanan lapangan futsal dan transaksi kasir pada satu lokasi venue (*Single-Venue*).

Sistem ini menyediakan layanan pemesanan lapangan secara online, pengelolaan reservasi langsung (*Walk-In*), pembayaran uang muka (DP), pelunasan transaksi, serta validasi tiket pelanggan.

Aplikasi memiliki dua lapangan dengan jenis lantai dan tarif yang berbeda:

| Lapangan | Jenis Lantai | Reguler | Peak |
|---|---|---:|---:|
| Lapangan 1 | Vinyl Indoor | Rp120.000 | Rp160.000 |
| Lapangan 2 | Rumput Sintetis | Rp130.000 | Rp170.000 |

**Jam operasional:** 08.00–24.00 WIB.

**Jam Peak:** 16.00–24.00 WIB.

## 🏛️ Fitur Utama Sistem

### 1. Halaman Booking Pelanggan (`index.php`)
- Menampilkan jadwal ketersediaan dua lapangan futsal.
- Menyediakan 16 slot waktu dengan durasi satu jam.
- Mengunci slot yang dipilih selama 5 menit.
- Menampilkan countdown waktu penguncian slot.
- Simulasi pembayaran DP sebesar 50%.
- Mencegah pemesanan ganda menggunakan mekanisme database locking.
- Menyediakan fitur simulasi pengujian Race Condition.

### 2. Halaman Kasir (`kasir.php`)
- Menampilkan statistik total booking dan penerimaan transaksi.
- Menampilkan penerimaan DP online, pelunasan kasir, dan total kas masuk.
- Memvalidasi kode booking pelanggan.
- Memproses pelunasan pembayaran melalui tunai atau QRIS.
- Mengubah status transaksi menjadi lunas dan melakukan check-in.
- Mencatat reservasi pelanggan Walk-In.
- Menyediakan pilihan pembayaran langsung lunas atau DP 50%.
- Menampilkan jadwal pemesanan lapangan secara real-time.

### 3. Halaman E-Tiket (`tiket.php`)
- Menampilkan bukti reservasi digital pelanggan.
- Menghasilkan QR Code untuk identifikasi tiket.
- Menampilkan informasi lapangan, jadwal, dan kode booking.
- Menampilkan nominal DP dan sisa pembayaran.
- Menyediakan fitur cetak tiket melalui browser.
- Menyediakan akses menuju halaman kasir untuk proses validasi.

## 🔐 Mekanisme Sistem

- **Slot Locking:** Mengunci slot sementara selama 300 detik.
- **Payment Simulation:** Mensimulasikan pembayaran DP online sebesar 50%.
- **Database Transaction:** Menggunakan transaksi database untuk menjaga konsistensi data.
- **Pessimistic Locking:** Menggunakan mekanisme penguncian baris database untuk mencegah dua pelanggan memperoleh slot yang sama.
- **POS Transaction:** Mengelola pembayaran DP, pelunasan, dan reservasi Walk-In.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP Native 8+ | Backend aplikasi |
| MySQL InnoDB | Database |
| PDO | Koneksi database |
| HTML5 | Struktur halaman |
| Pure CSS | Tampilan antarmuka |
| Vanilla JavaScript | Interaksi pengguna |
| QR Code | Identifikasi tiket digital |

## 🚀 Cara Menjalankan Aplikasi

### 1. Persiapan
Pastikan sudah menginstal:
- PHP 8 atau lebih baru.
- MySQL melalui XAMPP atau Laragon.
- Web browser.

### 2. Menjalankan MySQL
Aktifkan Apache (jika menggunakan XAMPP) dan MySQL melalui XAMPP Control Panel.

### 3. Inisialisasi Database

Buka terminal pada direktori project:

```bash
cd E:\Download\project_booking
php setup.php
```

Alternatifnya, buka:

```text
http://localhost/project_booking/setup.php
```

### 4. Menjalankan Web Server

```bash
php -S localhost:8080
```

### 5. Mengakses Aplikasi

| Halaman | URL |
|---|---|
| Booking Pelanggan | http://localhost:8080/index.php |
| Dashboard Kasir | http://localhost:8080/kasir.php |
| E-Tiket | http://localhost:8080/tiket.php |

## 🧪 Skenario Pengujian

1. **Pengujian Slot Locking:** Memastikan slot yang dipilih terkunci selama lima menit dan tidak dapat dipilih pelanggan lain.
2. **Pengujian Race Condition:** Memastikan hanya satu permintaan yang berhasil mendapatkan slot ketika dua pengguna melakukan pemesanan secara bersamaan.
3. **Pengujian Pembayaran DP:** Memastikan pembayaran uang muka sebesar 50% tercatat dengan benar.
4. **Pengujian E-Tiket:** Memastikan kode booking dan QR Code berhasil ditampilkan.
5. **Pengujian Pelunasan:** Memastikan kasir dapat memproses sisa pembayaran dan memperbarui status booking.
6. **Pengujian Walk-In:** Memastikan kasir dapat mencatat pemesanan langsung dan jadwal lapangan diperbarui.

## 📁 Struktur Folder Project

```text
project_booking/
├── config.php
├── Database.php
├── setup.php
├── api.php
├── index.php
├── kasir.php
├── tiket.php
├── css/
│   └── style.css
├── js/
│   ├── booking.js
│   ├── kasir.js
│   ├── tiket.js
│   ├── store.js
│   └── qrcode.min.js
├── PRD_FutsalHub_Arena.docx
└── PRD_FutsalHub_Arena.md
```

## 🎯 Tujuan Pengembangan

FutsalHub Arena dikembangkan untuk membantu pengelolaan pemesanan dan transaksi lapangan futsal secara terintegrasi, mengurangi risiko pemesanan ganda, mempermudah pencatatan pembayaran, serta meningkatkan efisiensi pelayanan pelanggan dan operasional kasir.
