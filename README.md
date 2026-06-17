# Sistem Antrian Digital Pelayanan SKCK Berbasis Web

**Versi:** 2.0  
**Tanggal Update:** April 2026  

---

## Informasi Proyek

| Atribut | Detail |
|-----------|--------|
| **Mahasiswa** | Livia Indriani |
| **NIM** | 23010015 |
| **Prodi** | Teknik Komputer (D3) |
| **Institusi** | AMIK Polibisnis |
| **Dosen Pembimbing I** | Masri Wahyuni, M.Kom |
| **Dosen Pembimbing II** | Hanafi Asnan, M.Pd |
| **Judul TA** | Rancang Bangun Sistem Antrian Digital Pelayanan SKCK Berbasis Web |

---

## Fitur Sistem

### 1. Modul Frontend (Pemohon)
- **Pengambilan Nomor Antrian** - Form input dengan validasi NIK 16 digit
- **Cetak Nomor Antrian** - Tampilan printable dengan informasi lengkap
- **QR Code Integration** - QR code untuk cek status via HP
- **Display Antrian** - Real-time display dengan auto-refresh dan suara
- **Cek Status Online** - Halaman cek status antrian dengan timeline

### 2. Modul Petugas
- **Dashboard Petugas** - Monitor antrian dengan statistik real-time
- **Pemanggilan Antrian** - Tombol panggil dengan audio notifikasi
- **Manajemen Status** - Update status (menunggu → dipanggil → selesai/batal)
- **Pencarian Antrian** - Fitur search realtime di dashboard
- **Auto Refresh** - Update data otomatis setiap 30 detik

### 3. Modul Admin (Backend Management)
- **Dashboard Admin** - Grafik statistik dengan Chart.js, monitoring real-time
- **Manajemen Pengguna** - CRUD petugas, level akses (admin/petugas)
- **Pengaturan Sistem** - Konfigurasi instansi, loket, jam operasional
- **Laporan & Export** - Filter tanggal, export Excel, grafik efisiensi
- **Multi-level Akses** - Admin dan petugas dengan hak akses berbeda

### 4. API & Integrasi
- **REST API** - Endpoint untuk integrasi mobile
- **JSON Response** - Format data untuk aplikasi eksternal
- **API Documentation** - Built-in API explorer

### 5. Halaman Bantuan
- **Panduan Pemohon** - Tutorial lengkap dengan accordion
- **Panduan Petugas** - Cara menggunakan dashboard dan fitur
- **FAQ** - Pertanyaan umum dengan kategori
- **Video Tutorial** - Embedded video placeholder

---

## Struktur Direktori

```
antrian-skck/
├── application/
│   ├── config/              # Konfigurasi CI3
│   │   ├── config.php       # Base config (language: english)
│   │   ├── database.php     # DB config (MySQL port 3306)
│   │   └── routes.php       # Routes (default: antrian)
│   ├── controllers/
│   │   ├── Antrian.php      # Controller antrian (frontend)
│   │   ├── Petugas.php      # Controller petugas
│   │   ├── Admin.php        # Controller admin (NEW)
│   │   ├── Api.php          # REST API controller (NEW)
│   │   └── Bantuan.php      # Help pages controller (NEW)
│   ├── models/
│   │   ├── Antrian_model.php # Model antrian
│   │   ├── Pengguna_model.php # Model pengguna
│   │   └── Pengaturan_model.php # Model pengaturan (NEW)
│   └── views/
│       ├── antrian/         # Views frontend
│       │   ├── ambil.php
│       │   ├── cetak.php
│       │   ├── cetak_qr.php     # (NEW)
│       │   ├── cek_status.php   # (NEW)
│       │   └── display.php
│       ├── petugas/         # Views petugas
│       │   ├── login.php
│       │   └── dashboard.php
│       ├── admin/           # Views admin (NEW)
│       │   ├── dashboard.php
│       │   ├── pengguna.php
│       │   ├── form_pengguna.php
│       │   ├── form_pengguna_edit.php
│       │   ├── pengaturan.php
│       │   ├── laporan.php
│       │   └── export_excel.php
│       ├── bantuan/         # Views bantuan (NEW)
│       │   ├── index.php
│       │   ├── pemohon.php
│       │   ├── petugas.php
│       │   └── faq.php
│       └── templates/       # Templates umum
│           ├── header.php   # Updated with navbar
│           └── footer.php
├── system/                  # Core CodeIgniter 3
├── dokumentasi/             # Dokumentasi TA
│   ├── 01_CONTEXT_DIAGRAM.md
│   ├── 02_DFD.md
│   ├── 03_ERD.md
│   ├── 04_FITUR_BARU.md
│   └── LAPORAN_TUGAS_AKHIR.md
├── database_antrian_skck.sql  # Struktur database
└── README.md               # File ini
```

---

## Teknologi yang Digunakan

### Backend
- **PHP 7.4+** - Bahasa pemrograman
- **CodeIgniter 3** - PHP Framework
- **MySQL/MariaDB** - Database

### Frontend
- **Bootstrap 5** - CSS Framework
- **Font Awesome 6** - Icons
- **Chart.js** - Grafik statistik
- **QRCode.js** - QR Code generator

### Tools
- **XAMPP** - Web server stack
- **phpMyAdmin** - Database management
- **VS Code** - Code editor

---

## Instalasi & Setup

### 1. Persyaratan
- XAMPP (Apache + MySQL)
- PHP 7.4 atau lebih tinggi
- Web browser modern (Chrome, Firefox, Edge)

### 2. Instalasi

```bash
# 1. Clone/copy project ke htdocs
cd C:\xampp\htdocs
copy project ke folder antrian-skck

# 2. Import database
- Buka phpMyAdmin (http://localhost/phpmyadmin)
- Buat database: antrian_skck
- Import file: database_antrian_skck.sql

# 3. Konfigurasi (jika diperlukan)
- Edit application/config/config.php
- Edit application/config/database.php
```

### 3. Akses Aplikasi

| Halaman | URL |
|---------|-----|
| Home (Ambil Antrian) | http://localhost/antrian-skck/ |
| Display TV | http://localhost/antrian-skck/antrian/display |
| Cek Status | http://localhost/antrian-skck/antrian/cek_status |
| Login Petugas | http://localhost/antrian-skck/petugas/login |
| Dashboard Petugas | http://localhost/antrian-skck/petugas/dashboard |
| Dashboard Admin | http://localhost/antrian-skck/admin/dashboard |
| API Endpoint | http://localhost/antrian-skck/api/ |
| Bantuan | http://localhost/antrian-skck/bantuan |

### 4. Login Default

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Petugas Loket 1 | petugas1 | petugas123 |
| Petugas Loket 2 | petugas2 | petugas123 |
| Petugas Loket 3 | petugas3 | petugas123 |

---

## API Documentation

### Endpoint List

| Endpoint | Method | Deskripsi |
|----------|--------|-----------|
| `/api/` | GET | Info API |
| `/api/info` | GET | Informasi sistem |
| `/api/antrian/now` | GET | Data antrian saat ini |
| `/api/antrian/status/{no}` | GET | Cek status antrian |
| `/api/antrian/ambil` | POST | Ambil nomor baru |
| `/api/statistik/harian` | GET | Statistik harian |

### Contoh Request

```bash
# GET Info
curl http://localhost/antrian-skck/api/info

# POST Ambil Antrian
curl -X POST \
  -d "nik=1234567890123456&nama=Ahmad&alamat=Jl+Mawar&keperluan=Baru" \
  http://localhost/antrian-skck/api/antrian/ambil
```

---

## Troubleshooting

### Error: Database Connection Refused
- Pastikan XAMPP MySQL running
- Cek port 3306 tidak dipakai aplikasi lain
- Cek konfigurasi di `application/config/database.php`

### Error: Language file not found
- Sudah diperbaiki: ubah language dari 'indonesian' ke 'english'
- File: `application/config/config.php` line 79

### Error: Too Many Redirects
- Sudah diperbaiki di Petugas.php constructor
- Ditambahkan exception untuk method login/logout

### Error: validation_errors() undefined
- Sudah diperbaiki: load helper form di constructor Antrian.php

---

## Pengembangan Selanjutnya

Fitur yang dapat ditambahkan:
- [ ] SMS/WhatsApp Gateway notification
- [ ] Aplikasi Android/iOS native
- [ ] Booking online dengan jadwal
- [ ] Thermal printer integration
- [ ] CCTV snapshot saat panggilan
- [ ] Integrasi dengan SUPERAPPS Presisi Polri

---

## Lisensi

Proyek ini dibuat untuk keperluan akademik (Tugas Akhir).  
Dapat digunakan untuk referensi pembelajaran.

---

## Kontak

**Mahasiswa:** Livia Indriani (NIM: 23010015)  
**Prodi:** Teknik Komputer - AMIK Polibisnis  
**Email:** [email_anda@example.com]  
**Tahun:** 2026

---

*Dokumentasi ini terakhir diupdate: April 2026*
