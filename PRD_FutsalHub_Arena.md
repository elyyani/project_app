# Product Requirements Document (PRD) — Versi 2.1
# FutsalHub Arena — Sistem Reservasi Mandiri, Portal Riwayat & POS Kasir (Single-Venue)

---

## Informasi Dokumen

| Properti | Nilai |
|---|---|
| **Judul Dokumen** | Product Requirements Document (PRD) — FutsalHub Arena Platform |
| **Versi Dokumen** | **2.1 (Definitif — Sinkron UI Architectural Sports Club & Pemisahan Mode Kasir)** |
| **Tanggal Terbit** | 2026-12-15 |
| **Status Dokumen** | Disetujui (Approved for Production, Deployment & Evaluation) |
| **Pemilik Produk (Product Owner)** | Lead Technical PM & Systems Architect |
| **Target Pembaca** | Dosen Penguji, Frontend/Backend Developer, Staf Kasir Meja Depan, dan Owner Venue |

### Riwayat Perubahan Dokumen (Revision History)

| Versi | Tanggal | Penulis | Deskripsi Perubahan |
|---|---|---|---|
| **v1.0** | 2026-11-24 | Tim Product & Architecture | Rilis awal PRD: Venue tunggal FutsalHub Arena (Lapangan 1 Vinyl & Lapangan 2 Rumput Sintetis); 16 slot harian (08:00 - 24:00); Kunci slot 5 menit (TTL 300s); Pembayaran DP 50% + Pelunasan Kasir; 3 halaman dasar (`index.php`, `kasir.php`, `tiket.php`). |
| **v2.0** | 2026-11-25 | Tim Product & Architecture | Penambahan portal riwayat (`riwayat.php`) dengan pencarian live dan 3 dropdown filter rapi, restrukturisasi alur 5 langkah, dynamic single-active step indicator, serta sistem tema Gelap/Terang. |
| **v2.1** | 2026-12-15 | Tim Product & Architecture | **Penyelarasan Penuh dengan Implementasi Terkini:**<br>1. **Pembaruan Sistem Desain (`css/style.css` & `index.php`):** Mengadopsi tema *Architectural Sports Club* (`Plus Jakarta Sans`) dengan dual theme *Chalk Stone (Light)* & *Carbon Track (Dark)* beraksen hijau turnamen, serta layout *Split Hero* dengan *Venue Specs Strip*.<br>2. **Pemisahan Mode Kasir (`kasir.php`, `api.php`, `BookingEngine.php`):** Tab switcher antara **Reservasi Online** dan **Reservasi Walk-In**. Pencarian kode, tabel jadwal, dan statistik terisolasi ketat berdasarkan sumber (`ONLINE` vs `WALKIN`).<br>3. **Alur Walk-In Tanpa DP & Modal Cash/QRIS Otomatis:** Menghapus opsi DP 50%, dropdown metode di form, serta kartu cari detail pada mode Walk-In; tombol aksi menjadi **`Pesan Sekarang`** yang membuka modal pembayaran lunas 100% dengan pilihan **Cash (Tunai)** atau **QR (QRIS)** yang merender QR Code otomatis.<br>4. **Sinkronisasi Tampilan Walk-In (`tiket.php` & `riwayat.php`):** Membedakan label rincian finansial untuk reservasi Walk-In (*Lunas 100%, Tanpa DP*) vs Online (*DP 50% + Sisa Kasir*). |

---

## Daftar Isi

- [1. Executive Summary & Visi Produk](#1-executive-summary--visi-produk)
- [2. Posisi Strategis PRD dalam Hirarki Rekayasa](#2-posisi-strategis-prd-dalam-hirarki-rekayasa)
- [3. Persona Pengguna & Empathy Map](#3-persona-pengguna--empathy-map)
- [4. Prinsip Desain Produk & Filosofi UX](#4-prinsip-desain-produk--filosofi-ux)
- [5. Arsitektur Komponen & Peta Layar Aplikasi](#5-arsitektur-komponen--peta-layar-aplikasi)
- [6. Epik Produk & Spesifikasi Fitur Terperinci (Gherkin Acceptance Criteria)](#6-epik-produk--spesifikasi-fitur-terperinci-gherkin-acceptance-criteria)
  - [6.1 Epik 1: Portal Pemesanan Pelanggan & Alur 5 Langkah (index.php)](#61-epik-1-portal-pemesanan-pelanggan--alur-5-langkah-indexphp)
  - [6.2 Epik 2: Portal Pelacakan & Cek Riwayat Booking (riwayat.php)](#62-epik-2-portal-pelacakan--cek-riwayat-booking-riwayatphp)
  - [6.3 Epik 3: Dasbor Kasir & POS Meja Depan (kasir.php)](#63-epik-3-dasbor-kasir--pos-meja-depan-kasirphp)
  - [6.4 Epik 4: E-Tiket Digital & Validasi QR (tiket.php)](#64-epik-4-e-tiket-digital--validasi-qr-tiketphp)
  - [6.5 Epik 5: Backend REST API & Concurrency Lock Engine (api.php & BookingEngine.php)](#65-epik-5-backend-rest-api--concurrency-lock-engine-apiphp--bookingenginephp)
- [7. Matriks Status Tampilan Layar (UI States Matrix)](#7-matriks-status-tampilan-layar-ui-states-matrix)
- [8. Telemetri Produk, Funnel Konversi & North Star Metric](#8-telemetri-produk-funnel-konversi--north-star-metric)
- [9. Kepatuhan Regulasi & Alur Pengalaman Keamanan (Security UX)](#9-kepatuhan-regulasi--alur-pengalaman-keamanan-security-ux)
- [10. Strategi Peluncuran & Kriteria Kesiapan Rilis (Go/No-Go Checklist)](#10-strategi-peluncuran--kriteria-kesiapan-rilis-gono-go-checklist)

---

## 1. Executive Summary & Visi Produk

**FutsalHub Arena Platform** adalah ekosistem reservasi lapangan futsal berbasis web (*Single-Venue*) yang dirancang khusus untuk memodernisasi operasional 2 jenis lapangan utama di venue:
* **Lapangan 1 (Vinyl Indoor Turnamen):** Lantai interlocking polypropylene standar kompetisi nasional (Tarif Reguler Siang: Rp 120.000 / Peak Malam: Rp 160.000).
* **Lapangan 2 (Rumput Sintetis Premium):** Rumput sintetis monofilament 50mm dengan rubber granules peredam benturan (Tarif Reguler Siang: Rp 130.000 / Peak Malam: Rp 170.000).

Sistem ini menuntaskan kendala operasional klasik di lapangan futsal:
1. **Bentrok Jadwal (*Double-Booking*):** Diatasi dengan algoritma penguncian slot terdistribusi 5 menit (*Atomic Pessimistic Lock*).
2. **Penyewa Mangkir (*No-Show*):** Dipangkas hingga $< 1\%$ melalui skema wajib Uang Muka (DP 50%) via QRIS untuk pemesanan online, sementara tamu langsung di lokasi (*Walk-In*) langsung melakukan pelunasan 100% di kasir tanpa DP.
3. **Pencarian Riwayat yang Lambat:** Diatasi dengan portal Cek Booking mandiri (`riwayat.php`) berfitur 3 dropdown filter dan pencarian instan.
4. **Kejelasan Operasional Meja Kasir:** Diatasi dengan pemisahan tab **Reservasi Online** vs **Reservasi Walk-In** di `kasir.php` agar validasi tiket online dan pencatatan tamu walk-in (Cash/QRIS) tidak saling tercampur.

### Visi Produk
> *"Menghadirkan platform reservasi futsal mandiri yang transparan, bebas antrean, dan 100% bebas bentrok jadwal, didukung mekanisme kunci atomik 5 menit, pembayaran QRIS instan, serta terminal kasir POS yang memisahkan alur reservasi online dan walk-in secara presisi."*

---

## 2. Posisi Strategis PRD dalam Hirarki Rekayasa

```
┌─────────────────────────────────────────────────────────────────────────────┐
│  BRD (Business Requirements Document)                                       │
│  "Mengapa sistem ini dibangun?" ──► Efisiensi Venue Futsal, Zero Bentrok    │
└──────────────────────────────────────┬──────────────────────────────────────┘
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│  PRD (Product Requirements Document) [DOKUMEN INI - v2.1]                   │
│  "Apa yang kita bangun & bagaimana pengalaman pengguna (UX) terwujud?"      │
│  ──► Alur 5 Langkah Online, Walk-In Lunas Cash/QRIS, Dropdown Filter, POS   │
└──────────────────────────────────────┬──────────────────────────────────────┘
                                       ▼
┌─────────────────────────────────────────────────────────────────────────────┐
│  System Architecture & Implementation (PHP Native + MySQL InnoDB)           │
│  "Bagaimana sistem direkayasa di balik layar?"                              │
│  ──► BookingEngine, REST API, Concurrency Locks, Dual Theme Sports Club     │
└─────────────────────────────────────────────────────────────────────────────┘
```

---

## 3. Persona Pengguna & Empathy Map

### 3.1 Persona Pelanggan: "Ferry Nugroho (23 Tahun)"
* **Profil:** Mahasiswa tingkat akhir merangkap kapten tim amatir "Spartan FC", rutin mengorganisir jadwal main futsal 2 kali seminggu.
* **Tujuan (Goals):**
  - Memilih tanggal main hingga 7 hari ke depan dan memilih jam malam (19:00 - 21:00) secara mandiri.
  - Mendapat kepastian slot tidak diserobot pengguna lain saat sedang mengisi identitas dan membayar DP 50%.
  - Melacak status pemesanan atau membuka ulang e-tiket tanpa login akun.
* **Titik Frustrasi (Pains):**
  - Tampilan filter yang berantakan atau indikator alur yang macet (*stuck*).
  - Pernah datang ke lokasi namun lapangan dipakai tim lain akibat kelalaian pencatatan manual.

### 3.2 Persona Kasir Frontliner: "Rian Pratama (21 Tahun)"
* **Profil:** Staf meja depan FutsalHub Arena shift sore–malam yang bertugas menyambut tim, memvalidasi e-tiket online, dan melayani tamu walk-in.
* **Tujuan (Goals):**
  - Memvalidasi kode booking online (`FUT-...`) dan menerima pelunasan sisa 50% dalam $< 5$ detik tanpa tercampur data walk-in.
  - Mencatat pelanggan walk-in langsung lunas 100% (tanpa DP) baik secara tunai maupun dengan memunculkan kode QRIS kasir secara instan.
* **Titik Frustrasi (Pains):**
  - Data booking online dan walk-in bercampur dalam satu kotak pencarian atau satu tabel sehingga membingungkan saat rekonsiliasi kas.
  - Proses pencatatan walk-in yang bertele-tele dengan pilihan DP yang tidak diperlukan.

### 3.3 Persona Pemilik Arena: "Pak Hendra Gunawan (46 Tahun)"
* **Profil:** Pemilik tunggal FutsalHub Arena yang memantau utilisasi dan pemasukan kedua lapangannya.
* **Tujuan (Goals):**
  - Tingkat okupansi lapangan tinggi, terutama jam malam (*Peak Hours* 15:00 - 24:00).
  - Pemisahan laporan pemasukan yang jelas antara reservasi online (DP 50% + Pelunasan Kasir) dan reservasi walk-in (Pelunasan Tunai Cash vs QRIS Kasir).

---

## 4. Prinsip Desain Produk & Filosofi UX

1. **P-01: Frictionless Guest Booking (Pemesanan Cepat Tanpa Akun):**
   Pelanggan tidak perlu mendaftar atau login akun. Identitas disederhanakan menjadi Nama Pemesan dan Nomor WhatsApp.
2. **P-02: 5-Minute Atomic Concurrency Lock (Kunci Slot Atomik 5 Menit):**
   Saat pengguna online mengklik slot tersedia, sistem mengunci slot tersebut selama 300 detik. Pengguna lain melihat slot berstatus *Diproses Tamu Lain* dengan hitung mundur server.
3. **P-03: Single-Active Dynamic Step Guidance:**
   Pada indikator alur 5 langkah di `index.php`, hanya 1 langkah yang aktif pada satu waktu dan berpindah otomatis mengikuti posisi interaksi atau scroll pengguna (Langkah 1 $\rightarrow$ 2 $\rightarrow$ 3 $\rightarrow$ 4 $\rightarrow$ 5).
4. **P-04: Dual-Channel Cashier Separation (Online vs Walk-In):**
   Terminal kasir memisahkan alur **Reservasi Online** (validasi kode `FUT-...` & pelunasan sisa 50%) dan **Reservasi Walk-In** (input cepat tombol *Pesan Sekarang* $\rightarrow$ modal lunas 100% Cash atau QRIS tanpa DP).
5. **P-05: Clean Modular Dropdown Filtering (Bebas Clutter):**
   Penyaringan data di portal riwayat menggunakan 3 dropdown terpadu (*Status*, *Lapangan*, *Waktu*) dalam 1 baris grid yang rapi dengan ikon panah tunggal.
6. **P-06: Architectural Sports Club Dual Theme:**
   Mendukung pergantian tema seketika via tombol di pojok kanan atas dengan tipografi `Plus Jakarta Sans`, palet *Chalk Stone (Light)* dan *Carbon Track (Dark)* beraksen hijau turnamen.

---

## 5. Arsitektur Komponen & Peta Layar Aplikasi

| Nama File | Peran Komponen | Deskripsi Singkat |
|---|---|---|
| `index.php` | **Portal Pemesanan Utama** | Halaman depan dengan *Split Hero*, *Venue Specs Strip*, Alur 5 Langkah interaktif, pemilihan 2 jenis lapangan, kalender 7 hari, grid jam slot, modal checkout DP 50% QRIS, dan kode tiket. |
| `riwayat.php` | **Portal Cek Booking & Riwayat** | Halaman pelacakan pemesanan dengan pencarian live, 3 dropdown filter (*Status, Lapangan, Waktu*), kartu riwayat detail (menyesuaikan label Online vs Walk-In), dan tombol reset filter. |
| `kasir.php` | **Terminal Kasir POS Meja Depan** | Terminal operasional dengan pemisah tab **Reservasi Online** vs **Reservasi Walk-In**, validasi & pelunasan booking online, modal pelunasan langsung Cash/QRIS Walk-In, serta statistik per mode. |
| `tiket.php` | **E-Tiket Digital Resmi** | Halaman e-tiket dinamis ber-QR code kanvas, memuat rincian booking, status DP 50% (Online) atau Lunas 100% Tanpa DP (Walk-In), dan ramah cetak browser. |
| `api.php` | **REST API Backend** | Endpoint AJAX untuk jadwal (`fetch_schedule`), kunci slot (`acquire_lock`), lepas kunci (`release_lock`), konfirmasi DP (`confirm_payment`), walk-in (`walkin_booking`), pencarian tiket terfilter (`search_ticket`), dan overview kasir (`get_cashier_data`). |
| `BookingEngine.php` | **Core Domain Logic & Service** | Kelas inti yang mengeksekusi query PDO MySQL, transaksi ACID, manajemen lock 5 menit, kalkulasi tarif lapangan, isolasi source `ONLINE`/`WALKIN`, dan rekapitulasi omzet. |
| `Database.php` | **Database Connection Manager** | Singleton wrapper koneksi PDO MySQL dengan prepared statement asli (`ATTR_EMULATE_PREPARES = false`) dan konfigurasi UTF-8. |
| `config.php` | **Konfigurasi Global Sistem** | Konstanta koneksi database, nama & lokasi venue, jam operasional (08:00–24:00, peak 15:00+), durasi lock (300s), dan persentase DP (50%). |
| `css/style.css` | **Design System & Stylesheet** | Variabel tema *Chalk Stone / Carbon Track*, tipografi `Plus Jakarta Sans`, grid responsif, modal, tab mode kasir, dan dual theme. |

---

## 6. Epik Produk & Spesifikasi Fitur Terperinci

---

### 6.1 Epik 1: Portal Pemesanan Pelanggan & Alur 5 Langkah (`index.php`)

Portal pemesanan menyajikan alur mandiri 5 langkah terpadu yang dipandu oleh navigasi pill interaktif:

```
[ 1. Pilih Lapangan ] ──► [ 2. Pilih Tanggal ] ──► [ 3. Kunci Jam (5 Menit) ] ──► [ 4. Bayar DP 50% ] ──► [ 5. Kode Tiket ]
```

#### Fitur 1.1: Navigasi Indikator Langkah Dinamis
* **Kriteria Penerimaan (Gherkin AC):**
  ```gherkin
  Scenario: Indikator langkah menyorot hanya 1 langkah aktif secara dinamis
    Given Pengguna membuka halaman index.php pada bagian Reservasi Lapangan Mandiri
    Then hanya pill "1 Pilih Lapangan" yang berstatus active
    And pill Langkah 2, 3, 4, 5 berstatus non-aktif
    When Pengguna mengklik salah satu tombol tanggal pada Langkah 2
    Then status active seketika berpindah HANYA ke "2 Pilih Tanggal"
    When Pengguna mengklik atau menggulir ke area slot jam main pada Langkah 3
    Then status active seketika berpindah HANYA ke "3 Kunci Jam (5 Menit)"
    When Pengguna mengklik pill "1 Pilih Lapangan"
    Then layar bergulir ke Langkah 1 dan status active berpindah ke Langkah 1
  ```

#### Fitur 1.2: Langkah 1 — Pemilihan Jenis Lapangan
* Menyajikan 2 kartu lapangan interaktif:
  - **Lapangan 1 (Vinyl Indoor):** Siang Rp 120.000 / Malam Rp 160.000.
  - **Lapangan 2 (Rumput Sintetis):** Siang Rp 130.000 / Malam Rp 170.000.
* Mengklik salah satu kartu akan mengaktifkan border aksen tema, memperbarui banner info lapangan aktif, dan memuat ketersediaan slot secara asinkron.

#### Fitur 1.3: Langkah 2 — Pemilihan Tanggal Main 7 Hari ke Depan
* Grid 7 tombol tanggal horizontal memuat nama hari, tanggal, serta badge jumlah slot tersedia.
* Mengklik tombol tanggal memicu reload slot jam instan tanpa me-refresh halaman.

#### Fitur 1.4: Langkah 3 — Kunci Jam Main (08:00 - 24:00) & Anti Bentrok 5 Menit
* Terbagi dalam 2 sesi: **Sesi Siang (08:00 - 15:00)** dan **Sesi Malam (15:00 - 24:00)**.
* **Format Jam:** Ditampilkan horizontal 1 baris (`08:00 - 09:00`) dengan *tabular-nums* anti-wrap.
* **Penguncian Atomik:**
  ```gherkin
  Scenario: Pengguna mengunci slot jam tersedia
    Given Pengguna memilih tanggal dan jam 19:00 - 20:00 yang berstatus "Tersedia"
    When Pengguna mengklik kartu slot jam tersebut
    Then sistem mengunci slot di database dengan TTL 300 detik (5 menit)
    And membuka Modal Formulir Identitas Pemesan
    And indikator langkah berpindah ke "4 Bayar DP 50%"
    And pengunjung lain seketika melihat slot berstatus "Diproses Tamu Lain"
  ```

#### Fitur 1.5: Langkah 4 — Pembayaran DP 50% via QRIS Instan
* Pengguna mengisi Nama Pemesan dan Nomor WhatsApp aktif.
* Tagihan dihitung otomatis 50% dari total tarif (Total Rp 160.000 $\rightarrow$ DP Rp 80.000, Sisa Kasir Rp 80.000).
* Menampilkan QR Code QRIS dinamis yang siap dipindai dan tombol `Konfirmasi Pembayaran DP 50%`.

#### Fitur 1.6: Langkah 5 — Penerbitan Kode Tiket & Akses Riwayat
* Saat pembayaran DP terkonfirmasi, modal sukses menampilkan kode booking `FUT-YYYYMMDD-HH-XXXX`, rincian jadwal, sisa pelunasan kasir, serta tautan ke E-Tiket (`tiket.php`) dan Riwayat (`riwayat.php`).

---

### 6.2 Epik 2: Portal Pelacakan & Cek Riwayat Booking (`riwayat.php`)

Portal bagi pelanggan untuk memantau status pesanan, mengecek pembayaran, dan membuka ulang e-tiket.

#### Fitur 2.1: Pencarian Cepat & Filter 3 Dropdown Rapi
* Mendukung pencarian *real-time* berdasarkan Kode Booking, Nama Pemesan, atau Nomor WhatsApp.
* 3 dropdown filter sejajar berpanah tunggal:
  1. **Status Reservasi:** `Semua Status`, `DP 50% Aktif`, `Lunas`.
  2. **Jenis Lapangan:** `Semua Lapangan`, `Lapangan 1 - Vinyl`, `Lapangan 2 - Rumput Sintetis`.
  3. **Waktu / Jadwal:** `Semua Jadwal Tanggal`, `Hari Ini`, `Jadwal Mendatang`.
* Dilengkapi counter data tampil *real-time* dan tombol `Reset Filter`.

#### Fitur 2.2: Penyesuaian Label Finansial Online vs Walk-In
* Pesanan `ONLINE` menampilkan baris *Uang Muka DP 50%* dan *Sisa Pelunasan di Kasir*.
* Pesanan `WALKIN` menampilkan baris *Pelunasan Walk-In (100%)* dan status *Lunas (Tanpa DP)*.

---

### 6.3 Epik 3: Dasbor Kasir & POS Meja Depan (`kasir.php`)

Dasbor operasional staf meja depan memisahkan dua alur transaksi melalui tab switcher **Reservasi Online** vs **Reservasi Walk-In**:

#### Fitur 3.1: Pemisahan Mode & Isolasi Pencarian (`ONLINE` vs `WALKIN`)
* **Tab `Reservasi Online`:**
  - Form Walk-In disembunyikan.
  - Menampilkan kartu **Validasi E-Tiket & Pelunasan Online**.
  - Saat kasir memasukkan kode booking dan menekan **Cari**, sistem memfilter `source = 'ONLINE'` — kode booking `WALKIN` (`FUT-WLK-...`) **tidak ditampilkan** dan ditolak dengan pesan informatif.
  - Tabel jadwal dan 4 kartu statistik (*Total Booking Online, Penerimaan DP Online 50%, Pelunasan Kasir, Total Kas Online*) hanya menghitung data `ONLINE`.
  - Tombol aksi **Pelunasan** (`CASH` / `QRIS_KASIR`) melunasi sisa 50% dari status `DP_PAID` menjadi `SETTLED`.

* **Tab `Reservasi Walk-In`:**
  - Kartu cari detail booking dan form validasi Online disembunyikan sepenuhnya (kolom kiri hanya menampilkan form Walk-In bersih).
  - Tabel jadwal dan 4 kartu statistik (*Total Booking Walk-In, Pelunasan Tunai Cash, Pelunasan QRIS Kasir, Total Kas Walk-In*) hanya menampilkan data `WALKIN`.

* **Kriteria Penerimaan (Gherkin AC):**
  ```gherkin
  Scenario: Isolasi pencarian kode booking antara mode Online dan Walk-In
    Given Terdapat booking Online "FUT-20261125-22-1990" dan booking Walk-In "FUT-WLK-20261222-10-1149"
    When Kasir berada di tab "Reservasi Online" dan mencari kode "FUT-WLK-20261222-10-1149"
    Then sistem menolak menampilkan detail booking Walk-In tersebut
    And menampilkan notifikasi bahwa kode tersebut bukan termasuk Reservasi Online
    When Kasir berpindah ke tab "Reservasi Walk-In"
    Then tabel sebelah kanan hanya menampilkan booking Walk-In dan menyembunyikan seluruh booking Online
  ```

#### Fitur 3.2: Pemesanan Walk-In Tanpa DP (Langsung Lunas Cash / QRIS Otomatis)
* **Alur Form Ringkas:**
  - Form hanya berisi: *Pilih Lapangan*, *Pilih Jam*, *Nama Pelanggan / Tim*, dan *Nomor WhatsApp (Opsional)* (tanpa dropdown metode bayar dan tanpa opsi DP 50%).
  - Tombol aksi utama bertuliskan **`Pesan Sekarang`**.
* **Modal Pembayaran Walk-In (Lunas 100%, Tanpa DP):**
  - Mengklik **`Pesan Sekarang`** membuka modal pembayaran Walk-In yang menampilkan total tarif 100% sesuai lapangan & jam yang dipilih, beserta 2 pilihan metode:
    1. **`Cash (Tunai)`**: menampilkan instruksi pembayaran tunai dan tombol `Konfirmasi Lunas Tunai`.
    2. **`QR (QRIS)`**: **secara otomatis merender dan menampilkan QR Code QRIS** (`js/qrcode.min.js`) untuk dipindai pelanggan, beserta tombol `Konfirmasi Pembayaran QRIS`.
  - Setelah dikonfirmasi, backend (`createWalkIn`) menyimpan booking dengan `source = 'WALKIN'`, `status = 'SETTLED'`, `dp_amount = 0`, `remaining_amount = 0`, serta mencatat `WALKIN_FULL` di `payment_transactions`.

* **Kriteria Penerimaan (Gherkin AC):**
  ```gherkin
  Scenario: Pencatatan Walk-In langsung lunas via QRIS otomatis tanpa DP
    Given Kasir berada pada tab "Reservasi Walk-In" di kasir.php
    When Kasir memilih Lapangan 1, Jam 10:00 - 11:00, mengisi nama "Tim QR WalkIn", dan mengklik "Pesan Sekarang"
    Then modal "Pembayaran Walk-In (Lunas 100%)" terbuka menampilkan total Rp 120.000
    When Kasir mengklik pilihan metode "QR (QRIS)"
    Then QR Code QRIS muncul secara otomatis di dalam modal
    When Kasir mengklik "Konfirmasi Pembayaran QRIS"
    Then sistem membuat booking berkode "FUT-WLK-..." berstatus "SETTLED" (dp_amount = 0, remaining_amount = 0)
    And baris Walk-In langsung berstatus "Lunas (100%)" di tabel serta statistik "Pelunasan QRIS Kasir" bertambah Rp 120.000
  ```

---

### 6.4 Epik 4: E-Tiket Digital & Validasi QR (`tiket.php`)

Halaman tiket resmi pasca-pemesanan:
* **QR Code Kanvas Dinamis:** Menghasilkan kode QR visual yang memuat kode booking resmi.
* **Rincian Transparansi Finansial Adaptif:**
  - Untuk `ONLINE`: menampilkan *Total Biaya Sewa*, *Uang Muka (DP 50%)*, dan *Sisa Pelunasan di Kasir* (atau *Rp 0 (Sudah Lunas)*).
  - Untuk `WALKIN`: menampilkan *Total Biaya Sewa*, *Pembayaran Walk-In* beserta metode bayarnya (`CASH`/`QRIS_KASIR`), dan status *Lunas 100% di Kasir (Tanpa DP)*.
* **Ramah Cetak Browser (*Driverless Print*):** Print stylesheet menyembunyikan header/footer web saat dicetak PDF.

---

### 6.5 Epik 5: Backend REST API & Concurrency Lock Engine (`api.php` & `BookingEngine.php`)

Infrastruktur backend yang menjamin keandalan data dan integritas transaksi:
* **`action=fetch_schedule` & `action=days_availability`:** Status 16 slot harian dan ketersediaan 7 hari ke depan.
* **`action=acquire_lock` & `action=release_lock`:** Penguncian atomik 5 menit (TTL 300 detik) dan pelepasannya.
* **`action=confirm_payment`:** Validasi DP 50% online dan penerbitan booking `ONLINE` berstatus `DP_PAID`.
* **`action=search_ticket`:** Mendukung parameter opsional `source=ONLINE|WALKIN` agar pencarian kasir terisolasi sesuai mode aktif.
* **`action=get_cashier_data`:** Mendukung filter `source=ONLINE|WALKIN`, mengembalikan counter `onlineCount`/`walkinCount`, serta rekapitulasi `dpOnline`, `cashierPaid`, `walkinCash`, `walkinQris`, dan `totalOmzet`.
* **`action=walkin_booking`:** Mencatat reservasi `WALKIN` langsung berstatus `SETTLED` (`dp_amount = 0`, `remaining_amount = 0`) dengan metode `CASH` atau `QRIS_KASIR`.
* **`action=settle_cashier`:** Pelunasan sisa 50% booking `DP_PAID` menjadi `SETTLED`.

---

## 7. Matriks Status Tampilan Layar (UI States Matrix)

| Halaman Antarmuka | Ideal State (Normal) | Empty State (Kosong) | Loading State (Memuat) | Error State (Gagal) |
|---|---|---|---|---|
| **Pemesanan (`index.php`)** | 16 slot tampil dengan status Tersedia, Dikunci 5m, atau Terisi. | Seluruh 16 slot berstatus Tersedia. | Placeholder halus saat berganti tanggal/lapangan. | Toast: Slot gagal dikunci karena diambil tamu lain. |
| **Riwayat (`riwayat.php`)** | Kartu booking tampil lengkap sesuai filter 3 dropdown yang dipilih. | Kotak *"Tidak Ada Jadwal yang Cocok"* dengan tombol Reset Filter. | Animasi pemuatan kartu. | Alert gagal memuat riwayat booking. |
| **Kasir POS (`kasir.php`)** | Mode Online menampilkan validasi kode & tabel Online; Mode Walk-In menampilkan form *Pesan Sekarang*, modal Cash/QRIS, & tabel Walk-In. | *"Belum ada pesanan Online/Walk-In tercatat untuk tanggal ini."* | *"Memuat data transaksi dari server..."* | Toast penolakan jika kode tidak ditemukan atau berbeda mode (`ONLINE` vs `WALKIN`). |
| **E-Tiket (`tiket.php`)** | Tiket tampil dengan QR Code dan rincian biaya sesuai sumber (`ONLINE`/`WALKIN`). | Kotak tiket tidak ditemukan dengan form cari manual & tombol kembali. | Rendering QR Code kanvas. | Alert data tiket tidak ditemukan. |

---

## 8. Telemetri Produk, Funnel Konversi & North Star Metric

### 8.1 North Star Metric (NSM)
$$\mathbf{\text{North Star Metric}} = \frac{\text{Total Jam Lapangan Terpakai Efektif (DP Paid / Settled)}}{\text{Total Kapasitas Jam Operasional Tersedia (2 Lapangan} \times 16\text{ Jam = 32 Slot/Hari)}}$$

*Target Utilisasi:* Mencapai tingkat okupansi harian $\ge 70\%$ pada hari kerja (Senin–Jumat) dan $\ge 85\%$ pada akhir pekan (Sabtu–Minggu).

### 8.2 Funnel Konversi 5 Langkah Reservasi Online
1. **Langkah 1 (Akses Web & Pilih Lapangan):** 100% Pengunjung.
2. **Langkah 2 (Pilih Tanggal Main 7 Hari):** Target $\ge 80\%$ pengunjung.
3. **Langkah 3 (Kunci Slot Jam Main 5 Menit):** Target $\ge 65\%$ pengunjung.
4. **Langkah 4 (Bayar DP 50% via QRIS):** Target Konversi Akhir $\ge 50\%$.
5. **Langkah 5 (Kehadiran & Pelunasan Kasir):** Target $\ge 99\%$ (Tingkat No-Show $< 1\%$).

---

## 9. Kepatuhan Regulasi & Alur Pengalaman Keamanan (Security UX)

1. **Integritas Konkurensi Database (ACID):** Penguncian slot, konfirmasi DP online, walk-in lunas, dan pelunasan kasir dibungkus dalam transaksi atomik MySQL InnoDB (`SELECT ... FOR UPDATE`).
2. **Pencegahan Kunci Menggantung (*Stale Lock Prevention*):** Kunci sementara memiliki TTL 300 detik yang dibersihkan otomatis saat pemuatan jadwal.
3. **Keamanan Kalkulasi Finansial:** Tarif lapangan, pembagian DP 50% (Online), dan pelunasan 100% (Walk-In) dihitung di sisi server (*Server-side Calculation*).
4. **Audit Trail Finansial:** Setiap mutasi (`DP_ONLINE`, `SETTLEMENT_CASHIER`, `WALKIN_FULL`) mencatat metode pembayaran, jumlah, dan stempel waktu di `payment_transactions` serta log peristiwa di `system_logs`.

---

## 10. Strategi Peluncuran & Kriteria Kesiapan Rilis (Go/No-Go Checklist)

```
┌─────────────────────────────────────────────────────────────────────────────┐
│                    GO / NO-GO LAUNCH READINESS CHECKLIST                    │
├──────────────────────────────────────────────────────────────┬──────────────┤
│ Kriteria Kelaikan Sistem FutsalHub Arena                     │ Status Wajib │
├──────────────────────────────────────────────────────────────┼──────────────┤
│ 1. Skema 5 Tabel InnoDB termigrasi sempurna tanpa error      │ [ ✔ ] GO     │
│ 2. Uji konkurensi penguncian slot 5 menit (Anti Double-Book) │ [ ✔ ] GO     │
│ 3. Kalkulasi tarif Reguler Siang vs Peak Malam 100% akurat   │ [ ✔ ] GO     │
│ 4. Kunci slot 5 menit otomatis lepas saat waktu habis        │ [ ✔ ] GO     │
│ 5. Indikator langkah dinamis (hanya 1 aktif pada satu waktu) │ [ ✔ ] GO     │
│ 6. Simulasi bayar DP 50% QRIS terbitkan kode tiket resmi     │ [ ✔ ] GO     │
│ 7. Portal riwayat.php miliki 3 dropdown filter panah tunggal │ [ ✔ ] GO     │
│ 8. Kasir memisahkan mode Reservasi Online vs Walk-In         │ [ ✔ ] GO     │
│ 9. Walk-In tanpa DP langsung lunas via modal Cash atau QRIS  │ [ ✔ ] GO     │
│ 10. E-Tiket tiket.php hasilkan QR Code & rincian adaptif     │ [ ✔ ] GO     │
│ 11. Dual Theme (Chalk Stone / Carbon Track) berjalan mulus   │ [ ✔ ] GO     │
└──────────────────────────────────────────────────────────────┴──────────────┘
```

---

*Dokumen Product Requirements Document (PRD) v2.1 ini berlaku resmi sebagai spesifikasi definitif sistem FutsalHub Arena dan menjadi acuan utama implementasi teknis serta evaluasi pengujian.*
