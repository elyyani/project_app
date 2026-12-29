# Product Requirements Document (PRD) — Versi 3.0
# FutsalHub Arena — Platform Reservasi Lapangan Futsal Online (Laravel + Sanctum + QRIS Lunas)

---

## Informasi Dokumen

| Properti | Nilai |
|---|---|
| **Judul Dokumen** | Product Requirements Document (PRD) — FutsalHub Arena Platform |
| **Versi Dokumen** | **3.0 (Sinkron Arsitektur Laravel 13, Autentikasi Pelanggan Sanctum & Pembayaran Lunas QRIS)** |
| **Tanggal Pembaruan** | 2026-12-29 |
| **Status Dokumen** | Aktif & Sinkron dengan Implementasi Produksi |
| **Target Pembaca** | Dosen Penguji, Frontend/Backend Developer, Pengelola Venue, dan Penguji QA |

### Riwayat Perubahan Dokumen (Revision History)

| Versi | Tanggal | Penulis | Deskripsi Perubahan |
|---|---|---|---|
| **v1.0** | 2026-11-24 | Tim Product & Architecture | Rilis awal PRD (PHP Native): Venue tunggal FutsalHub Arena; 16 slot harian (08:00 - 24:00); Kunci slot 5 menit; Skema DP 50% + Pelunasan Kasir (`index.php`, `kasir.php`, `tiket.php`). |
| **v2.0** | 2026-11-25 | Tim Product & Architecture | Penambahan portal riwayat publik (`riwayat.php`), alur 5 langkah dinamis, serta tema Gelap/Terang. |
| **v2.1** | 2026-12-15 | Tim Product & Architecture | Pemisahan tab mode Online vs Walk-In di `kasir.php` dan desain *Architectural Sports Club*. |
| **v3.0** | 2026-12-29 | Tim Product & Architecture | **Migrasi & Penyelarasan Penuh ke Arsitektur Terkini:**<br>1. **Migrasi Framework ke Laravel 13 + Vite 6:** Menggantikan file PHP native (`index.php`, `api.php`, `setup.php`, `BookingEngine.php`) dengan arsitektur MVC Laravel (`routes/web.php`, `routes/api.php`, Controller API, Eloquent Models, Migration/Seeder, `BookingEngineService`, dan asset bundler Vite).<br>2. **Autentikasi Pelanggan Wajib Login (`/login` + Laravel Sanctum):** Menggantikan *guest booking* dan halaman riwayat publik (`riwayat.php`) dengan sistem registrasi/login pelanggan berbasis Nomor WhatsApp + Password dan token Bearer Sanctum agar data reservasi terjaga privasinya.<br>3. **Halaman Profil & Riwayat Pribadi (`/profil`):** Setiap pelanggan hanya dapat melihat riwayat booking miliknya sendiri melalui endpoint terproteksi `GET /api/my-bookings`.<br>4. **Pembayaran Penuh 100% Online via QRIS & Penghapusan Modul Kasir (`kasir.php`):** Mengubah skema DP 50% + pelunasan kasir menjadi pembayaran langsung lunas 100% via QRIS (`payment_percentage = 1.00`, `FULL_ONLINE`, status `SETTLED`), serta menghapus modul kasir POS dan walk-in.<br>5. **Pembaruan UI Alur Pemesanan & E-Tiket (`/`, `/tiket`):** Label langkah menjadi `1 Pilih Lapangan`, `2 Pilih Tanggal`, `3 Pilih Jam`, `4 Pembayaran`, `5 Kode Tiket`; modal QRIS menampilkan *Total Pembayaran*; E-Tiket dilengkapi tombol unduh PDF (`html2pdf.js`) dan tombol panah kembali di pojok kiri atas. |

---

## Daftar Isi

- [1. Executive Summary & Visi Produk](#1-executive-summary--visi-produk)
- [2. Arsitektur Sistem & Peta Komponen](#2-arsitektur-sistem--peta-komponen)
- [3. Persona Pengguna](#3-persona-pengguna)
- [4. Prinsip Desain Produk & UX](#4-prinsip-desain-produk--ux)
- [5. Spesifikasi Fitur & Kriteria Penerimaan](#5-spesifikasi-fitur--kriteria-penerimaan)
  - [5.1 Epik 1: Portal Utama & Alur 5 Langkah Pemesanan (`/`)](#51-epik-1-portal-utama--alur-5-langkah-pemesanan-)
  - [5.2 Epik 2: Autentikasi Pelanggan — Login & Daftar (`/login`)](#52-epik-2-autentikasi-pelanggan--login--daftar-login)
  - [5.3 Epik 3: Profil & Riwayat Booking Pribadi (`/profil`)](#53-epik-3-profil--riwayat-booking-pribadi-profil)
  - [5.4 Epik 4: E-Tiket Digital, QR Code & Ekspor PDF (`/tiket`)](#54-epik-4-e-tiket-digital-qr-code--ekspor-pdf-tiket)
  - [5.5 Epik 5: REST API, Keamanan Token & Concurrency Lock Engine](#55-epik-5-rest-api-keamanan-token--concurrency-lock-engine)
- [6. Skema Basis Data (Migrations)](#6-skema-basis-data-migrations)
- [7. Matriks Status Antarmuka (UI States Matrix)](#7-matriks-status-antarmuka-ui-states-matrix)
- [8. Keamanan, Integritas Konkurensi & Audit Trail](#8-keamanan-integritas-konkurensi--audit-trail)

---

## 1. Executive Summary & Visi Produk

**FutsalHub Arena** adalah aplikasi web reservasi lapangan futsal mandiri (*Single-Venue*) berbasis **Laravel 13**, **MySQL InnoDB**, dan **Vite** yang dirancang untuk mengelola pemesanan online pada dua lapangan utama di **FutsalHub Arena** (*Jl. Ring Road Selatan No. 88, Cabang Utama*):

| Lapangan | Jenis Permukaan | Sesi Siang (08:00 - 15:00 WIB) | Sesi Malam / Peak (15:00 - 24:00 WIB) |
|---|---|---|---|
| **Lapangan 1 (Vinyl Indoor)** | Lantai Interlocking Vinyl Standar Turnamen | Rp 120.000 / jam | Rp 160.000 / jam |
| **Lapangan 2 (Rumput Sintetis)** | Rumput Monofilament 50mm + Rubber Granules | Rp 130.000 / jam | Rp 170.000 / jam |

### Masalah Operasional yang Diselesaikan
1. **Bentrok Jadwal (*Double-Booking*):** Dicegah dengan mekanisme *atomic pessimistic locking* (`SELECT ... FOR UPDATE`) di MySQL InnoDB dan kunci sementara slot selama **300 detik (5 menit)** sebelum pembayaran diselesaikan.
2. **Privasi Data Pemesan:** Pelanggan harus masuk ke akunnya sendiri menggunakan autentikasi token **Laravel Sanctum** sehingga riwayat booking hanya tampil di halaman `/profil` milik masing-masing akun, bukan di halaman riwayat terbuka.
3. **Kepastian Transaksi Tanpa Sisa Tagihan:** Seluruh reservasi online menggunakan skema **pembayaran penuh (100% Lunas) melalui QRIS**, sehingga pelanggan langsung memperoleh E-Tiket berstatus `Lunas` tanpa perlu antre pelunasan di lokasi.

### Visi Produk
> *"Menyediakan platform reservasi futsal online yang aman, bebas bentrok jadwal dengan kunci slot atomik 5 menit, terproteksi akun pelanggan, serta menghadirkan pembayaran QRIS lunas instan dan E-Tiket digital yang siap cetak."*

---

## 2. Arsitektur Sistem & Peta Komponen

### Stack Teknologi
- **Backend Framework:** Laravel 13 (`php ^8.3`, `laravel/framework ^13.17`)
- **Autentikasi API:** Laravel Sanctum (`laravel/sanctum ^4.0`) dengan personal access token (`Bearer`)
- **Database:** MySQL InnoDB (terstruktur melalui Laravel Migrations & Eloquent ORM + `DB::transaction` / `lockForUpdate`)
- **Frontend & Bundler:** Blade Templates (`resources/views/`), ES Modules (`resources/js/`), Pure CSS (`public/css/style.css`), Vite 6 (`vite.config.js`), `qrcode.min.js`, dan `html2pdf.js`

### Peta Halaman Web (`routes/web.php`)
| Rute | View Blade | Script Vite | Fungsi Utama |
|---|---|---|---|
| `GET /` | `resources/views/index.blade.php` | `resources/js/index.js` | Halaman utama: Split Hero, Fasilitas, Katalog Lapangan, Alur Booking 5 Langkah, Modal Checkout & Modal Pembayaran QRIS. |
| `GET /login` | `resources/views/login.blade.php` | `resources/js/login.js` | Halaman tab **Login** dan **Daftar** akun pelanggan dengan toggle lihat/sembunyikan password. |
| `GET /profil` | `resources/views/profil.blade.php` | `resources/js/profil.js` | Halaman profil akun pelanggan dan daftar riwayat booking pribadi (wajib login). |
| `GET /tiket` | `resources/views/tiket.blade.php` | `resources/js/tiket.js` | Halaman E-Tiket resmi lengkap dengan QR Code, rincian booking, status `Lunas`, tombol `Unduh PDF`, dan tombol kembali di pojok kiri atas. |

### Peta Layanan Backend (`app/`)
| Komponen | Lokasi | Peran |
|---|---|---|
| **AuthController** | `app/Http/Controllers/Api/AuthController.php` | Registrasi pelanggan, login, logout (hapus token aktif), dan detail profil `/api/me`. |
| **ScheduleController** | `app/Http/Controllers/Api/ScheduleController.php` | Mengambil daftar lapangan aktif (`/api/courts`), jadwal harian (`/api/schedule`), dan ringkasan sisa slot 7 hari (`/api/days-summary`). |
| **BookingController** | `app/Http/Controllers/Api/BookingController.php` | Kunci slot (`/api/locks/acquire`), lepas kunci (`/api/locks/release`), konfirmasi pembayaran (`/api/bookings/confirm`), riwayat pelanggan (`/api/my-bookings`), dan lookup tiket (`/api/tickets/{code}`). |
| **BookingEngineService** | `app/Services/BookingEngineService.php` | Logika domain inti: normalisasi nomor WA (`62...` $\rightarrow$ `0...`), validasi registrasi/login, pembersihan lock kedaluwarsa, transaksi atomik penguncian slot, kalkulasi tarif Siang/Malam, penerbitan kode `FUT-YYYYMMDD-HH-XXXX`, pencatatan `payment_transactions`, dan `system_logs`. |
| **Konfigurasi Domain** | `config/futsal.php` | Mengatur nama & lokasi venue, jam operasional (`08:00–24:00`), batas jam malam/peak (`15:00`), TTL lock (`300` detik), dan persentase bayar (`1.00` / 100%). |

---

## 3. Persona Pengguna

### 3.1 Pelanggan / Kapten Tim Futsal
* **Tujuan:**
  - Melihat ketersediaan jadwal kedua lapangan hingga 7 hari ke depan secara real-time.
  - Membuat akun / login cepat menggunakan Nama, Nomor WhatsApp, dan Password.
  - Mengunci slot jam main selama 5 menit, membayar lunas melalui QRIS, mengunduh E-Tiket PDF, dan melihat riwayat booking miliknya kapan saja di halaman Profil.
* **Kebutuhan Privasi:** Riwayat reservasi tidak boleh terbuka untuk dilihat pelanggan lain secara publik.

### 3.2 Pengelola / Admin Venue
* **Tujuan:**
  - Memastikan tarif Sesi Siang (08:00–15:00) dan Sesi Malam (15:00–24:00) terhitung otomatis di sisi server tanpa manipulasi klien.
  - Memastikan setiap reservasi sudah lunas 100% online (`SETTLED`) sebelum E-Tiket terbit dan seluruh peristiwa tercatat di `system_logs` serta `payment_transactions`.

---

## 4. Prinsip Desain Produk & UX

1. **P-01: Authenticated Booking & Privacy-First History:**
   Pengunjung dapat melihat jadwal secara bebas di beranda, namun saat mengklik slot untuk mengunci jam main, sistem mengarahkan ke `/login` apabila belum masuk. Riwayat booking hanya tampil untuk pemilik akun di `/profil`.
2. **P-02: 5-Minute Atomic Concurrency Lock (Kunci Slot 5 Menit):**
   Klik slot tersedia mengunci slot selama 300 detik di database. Pengunjung lain melihat status *Diproses Tamu* beserta hitung mundur real-time.
3. **P-03: Dynamic Single-Active Step Indicator:**
   Navigasi pill 5 langkah di bagian booking (`1 Pilih Lapangan` $\rightarrow$ `2 Pilih Tanggal` $\rightarrow$ `3 Pilih Jam` $\rightarrow$ `4 Pembayaran` $\rightarrow$ `5 Kode Tiket`) menyorot satu langkah aktif yang berubah dinamis mengikuti klik dan scroll pengguna.
4. **P-04: QRIS Full Payment Experience (Tanpa DP):**
   Pembayaran dilakukan langsung lunas 100% secara online melalui modal QRIS yang menampilkan total pembayaran penuh, badge `QRIS`, QR Code, dan tombol `Konfirmasi`.
5. **P-05: Dual Theme Sports Club (*Light & Dark Mode*):**
   Tombol pergantian tema di pojok kanan header menyimpan preferensi ke `localStorage` (`futsal_theme`) dan mendukung tampilan responsif mobile-first termasuk drawer navigasi seluler.

---

## 5. Spesifikasi Fitur & Kriteria Penerimaan

### 5.1 Epik 1: Portal Utama & Alur 5 Langkah Pemesanan (`/`)

Alur pemesanan mandiri ditampilkan dengan indikator langkah:
```
[ 1 Pilih Lapangan ] ──► [ 2 Pilih Tanggal ] ──► [ 3 Pilih Jam ] ──► [ 4 Pembayaran ] ──► [ 5 Kode Tiket ]
```

1. **Bagian Hero, Fasilitas & Katalog Lapangan:**
   - Navigasi atas: `Beranda`, `Fasilitas`, `Lapangan`, `Jadwal & Booking`, toggle tema Light/Dark, serta tombol `Login` (atau nama akun yang sedang login menuju `/profil` + tombol `Keluar`).
   - Seksi `#keunggulan` menampilkan 4 keunggulan utama (Dua Tipe Permukaan, Pencahayaan 800 Lux, Fasilitas Pendukung, Kunci Slot 5 Menit).
   - Seksi `#lapangan` menampilkan kartu spesifikasi Lapangan 1 dan Lapangan 2 beserta tarif Siang & Malam dan tombol langsung memilih lapangan ke area booking.
2. **Langkah 1 — Pilih Lapangan:**
   - Dua kartu interaktif (*Lapangan 1 Vinyl Indoor* & *Lapangan 2 Rumput Sintetis*) yang memicu pemuatan jadwal harian dan ringkasan ketersediaan 7 hari.
3. **Langkah 2 — Pilih Tanggal (7 Hari ke Depan):**
   - Grid 7 hari (dimulai dari *Hari Ini*, *Besok*, dst.) beserta badge jumlah slot tersedia per hari (`16 Slot`, dst.).
4. **Langkah 3 — Pilih Jam Main (`08:00 - 24:00 WIB`):**
   - Slot dibagi menjadi **Sesi Siang (08:00 - 15:00)** dan **Sesi Malam (15:00 - 24:00)**.
   - Status slot: `AVAILABLE` (*Tersedia*), `LOCKED` (*Dikunci Anda* / *Diproses Tamu* + sisa detik), atau `BOOKED` (*Sudah Terisi*).
   - **Validasi Login & Penguncian:**
     ```gherkin
     Scenario: Pelanggan memilih slot tersedia saat belum login
       Given Pengunjung berada di halaman "/" dan belum memiliki token login
       When Pengunjung mengklik salah satu slot berstatus "Tersedia"
       Then sistem menampilkan toast peringatan dan mengarahkan ke "/login?reason=booking&redirect=%2F%23bookingFlowSection"

     Scenario: Pelanggan yang sudah login mengunci slot jam tersedia
       Given Pelanggan sudah login dengan token Sanctum yang valid
       When Pelanggan mengklik slot "19:00 - 20:00" berstatus "Tersedia"
       Then sistem memanggil POST /api/locks/acquire dan mengunci slot selama 300 detik
       And Modal 1 "Kunci & Reservasi Jadwal" terbuka dengan data Nama & WhatsApp terisi otomatis dari akun
       And timer hitung mundur 05:00 berjalan
     ```
5. **Langkah 4 — Modal Pembayaran Lunas via QRIS:**
   - Mengklik `Lanjutkan ke Pembayaran` di Modal 1 membuka Modal 2 `Pembayaran Lunas via QRIS`.
   - Menampilkan `Total Pembayaran` sebesar 100% tarif server, badge `QRIS`, QR Code dinamis (`qrcode.min.js`), dan tombol `Konfirmasi`.
6. **Langkah 5 — Konfirmasi & Redirect E-Tiket:**
   - Mengklik `Konfirmasi` memanggil `POST /api/bookings/confirm`.
   - Setelah sukses, sistem mengarahkan otomatis ke `/tiket?code=FUT-YYYYMMDD-HH-XXXX`.

---

### 5.2 Epik 2: Autentikasi Pelanggan — Login & Daftar (`/login`)

- Menyediakan dua tab: **Login** dan **Daftar**.
- **Tab Login:** Input `Nomor WhatsApp` dan `Password` (dilengkapi tombol ikon mata lihat/sembunyikan sandi), tombol `Login`.
- **Tab Daftar:** Input `Nama Lengkap / Nama Tim` (min. 2 karakter), `Nomor WhatsApp Aktif` (8–15 digit, normalisasi otomatis awalan `62` $\rightarrow$ `0`), `Password` (min. 6 karakter), `Konfirmasi Password` (keduanya dilengkapi toggle lihat sandi), tombol `Daftar`.
- Setelah login atau pendaftaran berhasil, token Sanctum dan data profil disimpan di `localStorage`, lalu pengguna diarahkan kembali ke halaman tujuan (`redirect` query parameter, default `/`).

---

### 5.3 Epik 3: Profil & Riwayat Booking Pribadi (`/profil`)

- Halaman terproteksi di sisi klien & server: jika tidak ada token atau token ditolak (`401`), pengguna diarahkan ke `/login?redirect=%2Fprofil`.
- **Kartu Profil Pelanggan:** Menampilkan inisial avatar, nama akun, nomor WhatsApp, dan tanggal terdaftar.
- **Riwayat Booking Saya:** Mengambil daftar reservasi milik akun tersebut dari `GET /api/my-bookings`:
  - Jika kosong: menampilkan state kosong beserta tombol `Lihat Jadwal & Booking`.
  - Jika ada transaksi: setiap kartu menampilkan kode booking (`FUT-...`), badge status **`Lunas`** (atau `Dibatalkan`), nama lapangan, tanggal, jam (`HH:00 - HH:00 WIB`), nominal + metode bayar `(QRIS)`, dan tombol `Buka E-Tiket`.

---

### 5.4 Epik 4: E-Tiket Digital, QR Code & Ekspor PDF (`/tiket`)

- Memuat detail tiket melalui `GET /api/tickets/{code}`.
- **Navigasi Atas:** Terdapat tombol ikon panah kiri (`#btnTicketBackTop`) di pojok kiri atas halaman di bawah header untuk kembali ke halaman riwayat `/profil` (atau history sebelumnya).
- **Kartu E-Tiket Resmi:**
  - Header `E-TIKET RESERVASI RESMI` beserta nama & alamat venue.
  - QR Code kanvas berisi kode booking (`FUT-...`).
  - Grid detail: *Nama Pemesan / Tim*, *Nomor WhatsApp*, *Tipe Lapangan*, *Jadwal Pertandingan*, *Total Biaya Sewa*, *Pembayaran Online* (`Rp ... (QRIS)`), dan *Status Pembayaran* (`Lunas`).
  - Tombol aksi bawah: **`Unduh PDF`** (menggunakan `html2pdf.js` dengan paksa render mode terang agar hasil PDF rapi) dan **`Kembali ke Beranda`**.
- **Fallback Tiket Tidak Ditemukan:** Menampilkan kotak pencarian manual kode booking (`FUT-...`) dan tombol `Kembali ke Beranda`.

---

### 5.5 Epik 5: REST API, Keamanan Token & Concurrency Lock Engine

Daftar endpoint dalam `routes/api.php` (prefix `/api`):

| Method | Endpoint | Auth | Fungsi |
|---|---|---|---|
| `POST` | `/api/auth/register` | Publik | Registrasi akun pelanggan baru (`customers`) & terbitkan token Sanctum. |
| `POST` | `/api/auth/login` | Publik | Autentikasi nomor WhatsApp + password & terbitkan token Sanctum. |
| `GET` | `/api/courts` | Publik | Mengambil daftar lapangan aktif. |
| `GET` | `/api/schedule` | Publik | Mengambil status 16 slot per `court_id` dan `date` (membersihkan lock kedaluwarsa otomatis). |
| `GET` | `/api/days-summary` | Publik | Mengambil jumlah slot `AVAILABLE` untuk daftar tanggal (`dates=YYYY-MM-DD,...`). |
| `GET` | `/api/tickets/{code}` | Publik | Mengambil detail tiket berdasarkan `booking_code`. |
| `POST` | `/api/auth/logout` | `auth:sanctum` | Menghapus token akses aktif pelanggan. |
| `GET` | `/api/me` | `auth:sanctum` | Mengembalikan data profil pelanggan yang sedang login. |
| `GET` | `/api/my-bookings` | `auth:sanctum` | Mengembalikan profil dan seluruh riwayat booking milik `customer_id` yang login. |
| `POST` | `/api/locks/acquire` | `auth:sanctum` | Mengunci slot 300 detik secara atomik (`DB::transaction` + `lockForUpdate`). Mengembalikan `409 Conflict` jika sudah terisi atau dikunci tamu lain. |
| `POST` | `/api/locks/release` | `auth:sanctum` | Melepas kunci slot jika pemilik token membatalkan checkout. |
| `POST` | `/api/bookings/confirm` | `auth:sanctum` | Memverifikasi lock aktif milik pemesan, menghitung tarif penuh 100%, menyimpan record ke `bookings` (`SETTLED`), `payment_transactions` (`FULL_ONLINE`), menghapus lock, dan mencatat `system_logs`. |

---

## 6. Skema Basis Data (Migrations)

Database MySQL (`futsal_distributed`) terdiri dari tabel-tabel aplikasi berikut (didefinisikan di `database/migrations/`):

1. **`customers`**: `id`, `name`, `phone_number` (unique), `password` (hashed), `created_at`, `updated_at`.
2. **`personal_access_tokens`**: Tabel token akses Laravel Sanctum.
3. **`courts`**: `id`, `name`, `type`, `description`, `off_peak_rate`, `peak_rate`, `is_active`, `created_at`, `updated_at`.
4. **`slot_locks`**: `id`, `court_id` (FK), `booking_date`, `slot_hour`, `locked_by`, `expires_at`, `created_at` dengan unique key `(court_id, booking_date, slot_hour)`.
5. **`bookings`**: `id`, `booking_code` (unique), `customer_id` (nullable FK), `court_id` (FK), `customer_name`, `phone_number`, `booking_date`, `slot_hour`, `total_price`, `paid_amount`, `status` (`SETTLED` | `CANCELLED`), `created_at`, `updated_at` dengan unique key `(court_id, booking_date, slot_hour, status)`.
6. **`payment_transactions`**: `id`, `booking_id` (FK), `transaction_ref` (unique), `payment_type` (`FULL_ONLINE`), `amount`, `payment_method`, `paid_at`.
7. **`system_logs`**: `id`, `node_name`, `event_type`, `reference_code`, `message`, `logged_at`.

---

## 7. Matriks Status Antarmuka (UI States Matrix)

| Halaman | Normal State | Empty / Unauthenticated State | Loading State | Error State |
|---|---|---|---|---|
| **Booking (`/`)** | 16 slot tampil dengan status *Tersedia*, *Dikunci Anda/Diproses Tamu*, atau *Sudah Terisi*. | Seluruh 16 slot tampil *Tersedia*; klik slot saat belum login mengarahkan ke `/login`. | Placeholder *"Memuat jadwal slot lapangan dari server..."* | Toast error saat slot dikunci pihak lain (`409`) atau lock 5 menit habis. |
| **Login & Daftar (`/login`)** | Tab Login / Daftar aktif sesuai interaksi pengguna. | Alert info ketika diarahkan dari klik slot jadwal (`reason=booking`). | Tombol submit nonaktif dengan teks *Memproses...* / *Mendaftar...* | Alert merah di atas tab apabila nomor WA/password salah atau input tidak valid. |
| **Profil (`/profil`)** | Kartu identitas pelanggan dan daftar kartu booking berstatus *Lunas*. | Box *"Belum Ada Riwayat Booking"* + tombol `Lihat Jadwal & Booking`; tanpa token redirect ke `/login`. | Teks *"Memuat..."* dan *"Memuat daftar riwayat booking..."* | Box *"Gagal Memuat Data"* dengan pesan kesalahan API. |
| **E-Tiket (`/tiket`)** | Kartu E-Tiket lengkap dengan QR Code, rincian biaya, status *Lunas*, tombol PDF & Beranda, serta panah kembali di pojok kiri atas. | Box *"Tiket Tidak Ditemukan"* dilengkapi form pencarian manual kode `FUT-...`. | Teks *"Memuat detail e-tiket..."*; saat ekspor PDF tombol berubah menjadi *"Menyiapkan PDF..."*. | Pesan error jika kode tidak ditemukan (`404`) atau koneksi server gagal. |

---

## 8. Keamanan, Integritas Konkurensi & Audit Trail

1. **Integritas Konkurensi Database (ACID):** Penguncian slot dan konfirmasi pembayaran dibungkus dalam `DB::transaction(...)` dengan `lockForUpdate()` serta constraint unik pada `slot_locks` dan `bookings`.
2. **Stale Lock Cleanup:** Lock yang melewati `expires_at` otomatis dibersihkan setiap pemuatan jadwal maupun saat percobaan penguncian slot baru.
3. **Server-Side Pricing & Auth Isolation:** Harga sewa (`off_peak_rate` vs `peak_rate` mulai jam 15:00) dan jumlah pembayaran (`100%`) dihitung penuh di server (`BookingEngineService`). Data `myBookings` disaring ketat berdasarkan `$request->user()->id` dari token Sanctum.
4. **Password Hashing & Audit Log:** Password pelanggan di-hash menggunakan `Hash::make` (`BCRYPT`), dan setiap transaksi pembayaran dicatat ke tabel `payment_transactions` serta `system_logs`.
