# LAMPIRAN

## Lampiran A: Kode Sumber Lengkap

### A.1 Database Schema (SQL)

File: `d:\xampp\htdocs\antrian-skck\database_schema.sql`

```sql
-- Database: antrian_skck
-- Generated: 2024

-- Table: pengguna
CREATE TABLE pengguna (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    level ENUM('admin', 'petugas') DEFAULT 'petugas',
    loket INT(2) DEFAULT NULL,
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: antrian
CREATE TABLE antrian (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_antrian VARCHAR(10) NOT NULL,
    nik VARCHAR(16) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    telepon VARCHAR(15) DEFAULT NULL,
    keperluan ENUM('Baru', 'Perpanjang', 'Penggantian') DEFAULT 'Baru',
    status ENUM('menunggu', 'dipanggil', 'selesai', 'batal') DEFAULT 'menunggu',
    loket INT(2) DEFAULT NULL,
    tanggal DATE NOT NULL,
    waktu_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    waktu_panggil DATETIME DEFAULT NULL,
    waktu_selesai DATETIME DEFAULT NULL,
    petugas_id INT(11) UNSIGNED DEFAULT NULL,
    INDEX idx_tanggal (tanggal),
    INDEX idx_no_antrian (no_antrian),
    FOREIGN KEY (petugas_id) REFERENCES pengguna(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: pengaturan
CREATE TABLE pengaturan (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_instansi VARCHAR(100) DEFAULT 'Polres',
    alamat_instansi TEXT DEFAULT NULL,
    jumlah_loket INT(2) DEFAULT 3,
    jam_buka TIME DEFAULT '08:00:00',
    jam_tutup TIME DEFAULT '15:00:00',
    prefix_antrian VARCHAR(5) DEFAULT 'A',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table: riwayat_panggilan
CREATE TABLE riwayat_panggilan (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    antrian_id INT(11) UNSIGNED NOT NULL,
    no_antrian VARCHAR(10) NOT NULL,
    loket INT(2) NOT NULL,
    petugas_id INT(11) UNSIGNED NOT NULL,
    waktu_panggil TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (antrian_id) REFERENCES antrian(id) ON DELETE CASCADE,
    FOREIGN KEY (petugas_id) REFERENCES pengguna(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default Data
INSERT INTO pengaturan (nama_instansi, alamat_instansi) 
VALUES ('Polres Sekitarnya', 'Jl. Contoh No. 123, Kota');

INSERT INTO pengguna (username, password, nama_lengkap, level, loket) 
VALUES 
('admin', MD5('admin123'), 'Administrator', 'admin', NULL),
('petugas1', MD5('petugas123'), 'Petugas Loket 1', 'petugas', 1),
('petugas2', MD5('petugas123'), 'Petugas Loket 2', 'petugas', 2);
```

### A.2 Config Database (CodeIgniter)

File: `d:\xampp\htdocs\antrian-skck\application\config\database.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_group = 'default';
$query_builder = TRUE;

$db['default'] = array(
    'dsn'   => '',
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'antrian_skck',
    'dbdriver' => 'mysqli',
    'dbprefix' => '',
    'pconnect' => FALSE,
    'db_debug' => (ENVIRONMENT !== 'production'),
    'cache_on' => FALSE,
    'cachedir' => '',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);
```

### A.3 Autoload Configuration

File: `d:\xampp\htdocs\antrian-skck\application\config\autoload.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$autoload['packages'] = array();
$autoload['libraries'] = array('database', 'session', 'form_validation');
$autoload['drivers'] = array();
$autoload['helper'] = array('url', 'form', 'date');
$autoload['config'] = array();
$autoload['language'] = array();
$autoload['model'] = array();
```

### A.4 Routes Configuration

File: `d:\xampp\htdocs\antrian-skck\application\config\routes.php`

```php
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Antrian Routes
$route['antrian'] = 'antrian/index';
$route['antrian/ambil'] = 'antrian/ambil';
$route['antrian/proses_ambil'] = 'antrian/proses_ambil';
$route['antrian/cetak/(:num)'] = 'antrian/cetak/$1';
$route['antrian/cek_status'] = 'antrian/cek_status';
$route['antrian/get_status'] = 'antrian/get_status';
$route['antrian/display'] = 'antrian/display';
$route['antrian/api_display'] = 'antrian/api_display';

// Petugas Routes
$route['petugas/login'] = 'petugas/login';
$route['petugas/proses_login'] = 'petugas/proses_login';
$route['petugas/dashboard'] = 'petugas/dashboard';
$route['petugas/panggil/(:num)'] = 'petugas/panggil/$1';
$route['petugas/selesai/(:num)'] = 'petugas/selesai/$1';
$route['petugas/batal/(:num)'] = 'petugas/batal/$1';
$route['petugas/logout'] = 'petugas/logout';
```

## Lampiran B: Kuesioner SUS (System Usability Scale)

### B.1 Instrumen Kuesioner

**PETUNJUK PENGISIAN:**
Jawablah pertanyaan berikut dengan memberikan skor 1-5:
- **1** = Sangat Tidak Setuju
- **2** = Tidak Setuju
- **3** = Netral
- **4** = Setuju
- **5** = Sangat Setuju

| No | Pertanyaan | 1 | 2 | 3 | 4 | 5 |
|----|-----------|---|---|---|---|---|
| 1 | Saya berpikir akan menggunakan sistem ini lagi | ☐ | ☐ | ☐ | ☐ | ☐ |
| 2 | Saya merasa sistem ini rumit untuk digunakan | ☐ | ☐ | ☐ | ☐ | ☐ |
| 3 | Saya berpikir sistem ini mudah digunakan | ☐ | ☐ | ☐ | ☐ | ☐ |
| 4 | Saya membutuhkan bantuan teknis untuk menggunakan sistem ini | ☐ | ☐ | ☐ | ☐ | ☐ |
| 5 | Saya merasa fitur-fitur sistem ini terintegrasi dengan baik | ☐ | ☐ | ☐ | ☐ | ☐ |
| 6 | Saya berpikir ada terlalu banyak inkonsistensi dalam sistem ini | ☐ | ☐ | ☐ | ☐ | ☐ |
| 7 | Saya berpikir kebanyakan orang akan belajar menggunakan sistem ini dengan cepat | ☐ | ☐ | ☐ | ☐ | ☐ |
| 8 | Saya merasa sistem ini membingungkan | ☐ | ☐ | ☐ | ☐ | ☐ |
| 9 | Saya merasa sangat percaya diri menggunakan sistem ini | ☐ | ☐ | ☐ | ☐ | ☐ |
| 10 | Saya perlu belajar banyak hal sebelum dapat menggunakan sistem ini | ☐ | ☐ | ☐ | ☐ | ☐ |

**Informasi Responden:**
- Nama: _______________________
- Instansi: ___________________
- Tanggal: ___________________

### B.2 Cara Perhitungan SUS Score

**Rumus:**
```
SUS Score = (Σ Skor) × 2.5
```

**Keterangan:**
- Pertanyaan ganjil (positif): Skor asli - 1
- Pertanyaan genap (negatif): 5 - Skor asli
- Total semua pertanyaan kemudian dikalikan 2.5

**Interpretasi Skor:**
- **0-25:** Sangat buruk (Tidak dapat diterima)
- **26-50:** Buruk (Di bawah rata-rata)
- **51-68:** Cukup (Rata-rata, perlu perbaikan)
- **69-80:** Baik (Di atas rata-rata)
- **81-100:** Sangat baik (Excellent)

**Threshold acceptable usability: ≥ 68**

## Lampiran C: Daftar Screenshot Sistem

### C.1 Daftar Gambar yang Perlu Ditambahkan

| No | Nama Gambar | Deskripsi | Halaman |
|----|-------------|-----------|---------|
| 1 | halaman_utama.png | Screenshot halaman landing page | BAB 4.5.1 |
| 2 | form_ambil_antrian.png | Screenshot form pengambilan nomor | BAB 4.5.2 |
| 3 | halaman_cetak.png | Screenshot halaman cetak nomor | BAB 4.5.2 |
| 4 | display_tv.png | Screenshot mode display untuk TV | BAB 4.5.3 |
| 5 | dashboard_petugas.png | Screenshot dashboard petugas | BAB 4.5.4 |
| 6 | login_petugas.png | Screenshot halaman login | BAB 4.5.5 |
| 7 | cek_status.png | Screenshot halaman cek status | BAB 4.5.2 |
| 8 | database_schema.png | Screenshot struktur database phpMyAdmin | BAB 5.2.1 |

**Catatan:** Screenshot diambil dalam resolusi 1920x1080 dengan browser Chrome. Simpan screenshot di folder `d:\xampp\htdocs\antrian-skck\dokumentasi\screenshots\`

## Lampiran D: Panduan Instalasi Sistem

### D.1 Persyaratan Sistem

**Hardware:**
- Processor: Intel Core i3 atau AMD Ryzen 3 (minimal)
- RAM: 4 GB (minimal), 8 GB (disarankan)
- Storage: 10 GB ruang kosong
- Network: Koneksi internet (untuk CDN resources)

**Software:**
- Windows 10/11 atau Linux (Ubuntu 20.04+)
- XAMPP/WAMP/MAMP dengan PHP 7.4+ atau 8.x
- MySQL 5.7+ atau MariaDB 10.3+
- Web Browser modern (Chrome, Firefox, Edge)

### D.2 Langkah Instalasi

**Langkah 1: Install XAMPP**
1. Download XAMPP dari https://www.apachefriends.org/
2. Install dengan komponen: Apache, MySQL, PHP, phpMyAdmin
3. Jalankan Apache dan MySQL dari XAMPP Control Panel

**Langkah 2: Setup Database**
1. Buka browser, akses http://localhost/phpmyadmin
2. Buat database baru: `antrian_skck`
3. Import file `database_schema.sql`
4. Verifikasi tabel terbuat dengan benar

**Langkah 3: Install Aplikasi**
1. Copy folder `antrian-skck` ke `d:\xampp\htdocs\`
2. Akses aplikasi di http://localhost/antrian-skck/
3. Verifikasi tidak ada error

**Langkah 4: Konfigurasi**
1. Sesuaikan pengaturan database di `application/config/database.php`
2. Ubah pengaturan instansi di tabel `pengaturan`
3. Buat akun petugas sesuai kebutuhan

**Langkah 5: Testing**
1. Buka http://localhost/antrian-skck/
2. Test ambil nomor antrian
3. Test login petugas (default: admin/admin123)
4. Test fungsi panggil antrian
5. Verifikasi display berjalan

### D.3 Troubleshooting Umum

**Problem: "Unable to connect to database"**
- Solusi: Periksa konfigurasi database.php, pastikan MySQL berjalan

**Problem: "404 Page Not Found"**
- Solusi: Aktifkan mod_rewrite Apache, cek .htaccess

**Problem: Base URL salah**
- Solusi: Ubah $config['base_url'] di application/config/config.php

## Lampiran E: Fitur dan Fungsionalitas Sistem

### E.1 Fitur Utama (Core Features)

| Fitur | Status | Keterangan |
|-------|--------|------------|
| Ambil Nomor Antrian | ✅ Implemented | Form input data pemohon |
| Validasi NIK | ✅ Implemented | 16 digit numeric validation |
| Cek Duplikasi | ✅ Implemented | Cek NIK per hari |
| Generate Nomor | ✅ Implemented | Format: A + DDMM + Urut |
| Cetak Nomor | ✅ Implemented | Halaman cetak dengan QR Code |
| Display Antrian | ✅ Implemented | Auto-refresh 3 detik |
| Panggil Antrian | ✅ Implemented | Dengan notifikasi suara |
| Manajemen Status | ✅ Implemented | menunggu/dipanggil/selesai/batal |
| Login Petugas | ✅ Implemented | MD5 password hashing |
| Dashboard Petugas | ✅ Implemented | Statistik & manajemen |
| Laporan Harian | ✅ Implemented | Statistik otomatis |
| Responsive Design | ✅ Implemented | Bootstrap 5 |

### E.2 Fitur Tambahan (Additional Features)

| Fitur | Status | Prioritas |
|-------|--------|-----------|
| Multi-Loket | ⚠️ Partial | High (Next) |
| SMS Notification | ❌ Not Implemented | Medium |
| Mobile App | ❌ Not Implemented | Low |
| Online Booking | ❌ Not Implemented | Low |
| API Integration | ⚠️ Partial | Medium |
| Export Excel | ✅ Implemented | - |
| QR Code Scanner | ❌ Not Implemented | Medium |

## Lampiran F: Glosarium Istilah

| Istilah | Definisi |
|---------|----------|
| Antrian | Urutan pemohon yang menunggu untuk dilayani |
| SKCK | Surat Keterangan Catatan Kepolisian |
| MVC | Model-View-Controller, arsitektur perangkat lunak |
| DFD | Data Flow Diagram, diagram aliran data |
| ERD | Entity Relationship Diagram, diagram hubungan entitas |
| FIFO | First In First Out, prinsip antrian |
| API | Application Programming Interface |
| QR Code | Quick Response Code, barcode 2 dimensi |
| SUS | System Usability Scale, metode pengukuran usability |
| NIK | Nomor Induk Kependudukan, 16 digit |
| CDN | Content Delivery Network |
| CSRF | Cross-Site Request Forgery, jenis serangan web |
| XSS | Cross-Site Scripting, jenis serangan web |
| CSS | Cascading Style Sheets |
| JS | JavaScript |
| SQL | Structured Query Language |
| AJAX | Asynchronous JavaScript and XML |
| JSON | JavaScript Object Notation |

## Lampiran G: Checklist Dokumentasi Laporan

### G.1 Halaman Depan dan Administrasi
- [x] Cover/Sampul Depan
- [x] Halaman Persetujuan (Pembimbing 1 & 2)
- [x] Halaman Pengesahan (Kaprodi, Pembimbing)
- [x] Surat Pernyataan Orisinalitas
- [x] Halaman Motto dan Persembahan
- [x] Kata Pengantar (B. Indonesia)

### G.2 Daftar dan Abstrak
- [x] Abstrak (Bahasa Indonesia)
- [x] Abstract (Bahasa Inggris)
- [x] Daftar Isi
- [x] Daftar Gambar
- [x] Daftar Tabel
- [x] Daftar Lampiran

### G.3 Isi Laporan
- [x] BAB I Pendahuluan
- [x] BAB II Tinjuauan Pustaka
- [x] BAB III Metodologi
- [x] BAB IV Analisa dan Perancangan
- [x] BAB V Implementasi dan Pengujian
- [x] BAB VI Kesimpulan dan Saran
- [x] Daftar Pustaka (IEEE Format)

### G.4 Lampiran
- [x] Lampiran A: Kode Sumber
- [x] Lampiran B: Kuesioner SUS
- [x] Lampiran C: Screenshot
- [x] Lampiran D: Panduan Instalasi
- [x] Lampiran E: Fitur Sistem
- [x] Lampiran F: Glosarium
- [x] Lampiran G: Checklist Dokumentasi

---

**Catatan Akhir:**
Semua lampiran ini disusun sebagai pendukung laporan tugas akhir. Dokumentasi kode lengkap dapat ditemukan di struktur folder aplikasi. Screenshot sistem disimpan di folder `dokumentasi/screenshots/`.
