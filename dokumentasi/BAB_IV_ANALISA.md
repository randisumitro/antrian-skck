# BAB IV
# ANALISA DAN PERANCANGAN

## 4.1 Analisis Sistem Berjalan

### 4.1.1 Sistem Antrian Manual yang Ada

Sistem antrian manual di loket pelayanan SKCK umumnya mengikuti alur:
1. Pemohon datang ke loket pelayanan
2. Mengambil nomor antrian kertas dari mesin/pegawai
3. Menunggu di ruang tunggu
4. Petugas memanggil nomor secara manual
5. Pemohon mendekati loket untuk proses SKCK

Kelemahan sistem manual: tidak ada pencatatan digital, waktu tunggu tidak terprediksi, potensi konflik antar pemohon, dan sulitnya pembuatan laporan.

### 4.1.2 Permasalahan Sistem Manual

Berdasarkan analisis, identifikasi masalah sistem manual:
- **PM-01:** Antrian panjang saat jam sibuk
- **PM-02:** Pemohon tidak tahu estimasi waktu tunggu
- **PM-03:** Petugas kesulitan mengatur prioritas
- **PM-04:** Tidak ada data untuk evaluasi kinerja
- **PM-05:** Potensi kehilangan nomor antrian fisik

## 4.2 Analisis Sistem Usulan

### 4.2.1 Kebutuhan Sistem Usulan

Sistem usulan harus memenuhi kebutuhan:
1. Input data pemohon dengan validasi NIK
2. Generate nomor antrian otomatis
3. Display real-time dengan auto-refresh
4. Notifikasi suara saat pemanggilan
5. Manajemen status antrian (menunggu, dipanggil, selesai, batal)
6. Laporan statistik otomatis
7. Autentikasi petugas

### 4.2.2 Fitur-fitur Sistem Usulan

**Fitur Pemohon:**
- Ambil nomor antrian online/kiosk
- Cek status antrian via web/QR Code
- Cetak nomor antrian dengan QR Code

**Fitur Petugas:**
- Login dengan username/password
- Dashboard monitoring antrian
- Tombol panggil antrian dengan suara
- Update status antrian
- Lihat riwayat pelayanan

**Fitur Admin:**
- Manajemen pengguna (CRUD)
- Pengaturan sistem (instansi, loket, jam operasional)
- Laporan dan export Excel
- Statistik dashboard

## 4.3 Desain Sistem Informasi

### 4.3.1 Desain Context Diagram

Context Diagram menggambarkan interaksi sistem dengan entitas eksternal:
- **Pemohon:** Input data, terima nomor antrian
- **Petugas:** Login, panggil antrian, update status
- **Display TV:** Output visual nomor antrian
- **Database MySQL:** Penyimpanan data

### 4.3.2 Desain DFD Level 1

Proses utama sistem:
1. **1.0 Pendaftaran Antrian:** Validasi input data pemohon
2. **2.0 Penomoran Antrian:** Generate nomor unik (Format: A + DDMM + Urut)
3. **3.0 Pemanggilan Antrian:** Update status, trigger notifikasi
4. **4.0 Display Informasi:** Format tampilan monitor
5. **5.0 Laporan Statistik:** Agregasi data harian

### 4.3.3 Desain DFD Level 2

**Proses 1.0 (Pendaftaran) diuraikan:**
- 1.1 Validasi Input: Cek format NIK 16 digit, validasi field required
- 1.2 Cek Duplikasi: Verifikasi NIK belum ambil antrian hari ini
- 1.3 Simpan Data: Insert ke database jika valid

**Proses 3.0 (Pemanggilan) diuraikan:**
- 3.1 Validasi Login: Cek username/password
- 3.2 Update Status: Ubah status jadi "dipanggil", assign loket
- 3.3 Trigger Notifikasi: Update display + play audio

### 4.3.4 Desain ERD

**Entitas:**
1. **pengguna:** Data petugas dan admin (id, username, password, nama_lengkap, level, loket, status)
2. **antrian:** Data antrian harian (id, no_antrian, nik, nama, alamat, telepon, keperluan, status, loket, tanggal, waktu timestamps)
3. **pengaturan:** Konfigurasi sistem (id, nama_instansi, alamat_instansi, jumlah_loket, jam_operasional, prefix_antrian)
4. **riwayat_panggilan:** Log pemanggilan (id, antrian_id, no_antrian, loket, petugas_id, waktu_panggil)

**Relasi:**
- pengguna (1) ---- (M) antrian
- antrian (1) ---- (M) riwayat_panggilan
- pengguna (1) ---- (M) riwayat_panggilan

## 4.4 Desain Basis Data

### 4.4.1 Struktur Tabel Antrian

**Tabel 4.1 Struktur Tabel Antrian**

| Field | Type | Constraint | Deskripsi |
|-------|------|------------|-----------|
| id | INT UNSIGNED | PK, AI | ID unik |
| no_antrian | VARCHAR(10) | NOT NULL | Nomor antrian |
| nik | VARCHAR(16) | NOT NULL | NIK pemohon |
| nama | VARCHAR(100) | NOT NULL | Nama pemohon |
| alamat | TEXT | NOT NULL | Alamat lengkap |
| telepon | VARCHAR(15) | NULL | No HP |
| keperluan | ENUM | DEFAULT 'Baru' | Baru/Perpanjang/Hilang |
| status | ENUM | DEFAULT 'menunggu' | menunggu/dipanggil/selesai/batal |
| loket | INT | NULL | Nomor loket |
| tanggal | DATE | NOT NULL | Tanggal antrian |
| waktu_daftar | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu daftar |
| waktu_panggil | DATETIME | NULL | Waktu dipanggil |
| waktu_selesai | DATETIME | NULL | Waktu selesai |
| petugas_id | INT UNSIGNED | FK | ID petugas |

### 4.4.2 Struktur Tabel Pengguna

**Tabel 4.2 Struktur Tabel Pengguna**

| Field | Type | Constraint | Deskripsi |
|-------|------|------------|-----------|
| id | INT UNSIGNED | PK, AI | ID unik |
| username | VARCHAR(50) | UNIQUE | Username login |
| password | VARCHAR(255) | NOT NULL | Password (MD5) |
| nama_lengkap | VARCHAR(100) | NOT NULL | Nama petugas |
| level | ENUM | DEFAULT 'petugas' | admin/petugas |
| loket | INT | NULL | Nomor loket |
| status | ENUM | DEFAULT 'aktif' | aktif/nonaktif |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu buat |
| updated_at | TIMESTAMP | ON UPDATE | Waktu update |

### 4.4.3 Struktur Tabel Pengaturan

**Tabel 4.3 Struktur Tabel Pengaturan**

| Field | Type | Constraint | Deskripsi |
|-------|------|------------|-----------|
| id | INT UNSIGNED | PK, AI | ID unik |
| nama_instansi | VARCHAR(100) | DEFAULT 'Polres' | Nama instansi |
| alamat_instansi | TEXT | NULL | Alamat lengkap |
| jumlah_loket | INT | DEFAULT 3 | Jumlah loket |
| jam_buka | TIME | DEFAULT '08:00' | Jam buka |
| jam_tutup | TIME | DEFAULT '15:00' | Jam tutup |
| prefix_antrian | VARCHAR(5) | DEFAULT 'A' | Prefix nomor |
| updated_at | TIMESTAMP | ON UPDATE CURRENT_TIMESTAMP | Update terakhir |

### 4.4.4 Struktur Tabel Riwayat Panggilan

**Tabel 4.4 Struktur Tabel Riwayat Panggilan**

| Field | Type | Constraint | Deskripsi |
|-------|------|------------|-----------|
| id | INT UNSIGNED | PK, AI | ID unik |
| antrian_id | INT UNSIGNED | FK | Referensi antrian |
| no_antrian | VARCHAR(10) | NOT NULL | Nomor antrian |
| loket | INT | NOT NULL | Nomor loket |
| petugas_id | INT UNSIGNED | FK | ID petugas |
| waktu_panggil | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu panggil |

## 4.5 Desain Antarmuka (Interface)

### 4.5.1 Desain Halaman Utama (Landing Page)

Komponen:
- Header: Logo instansi, nama aplikasi
- Hero Section: Judul, deskripsi singkat
- Tombol Utama: "Ambil Nomor Antrian" (besar, berwarna)
- Tombol Sekunder: "Cek Status Antrian", "Login Petugas"
- Footer: Alamat, jam operasional

**Gambar 4.1 Desain Halaman Utama**
[Tempat Screenshot/Wireframe Halaman Utama]

### 4.5.2 Desain Halaman Ambil Antrian

Komponen:
- Card dengan border biru
- Form input: NIK (16 digit), Nama, Alamat (textarea), Telepon, Keperluan (dropdown)
- Validasi real-time dengan JavaScript
- Tombol "Ambil Nomor Antrian"
- Alert untuk error validasi

**Gambar 4.2 Desain Halaman Ambil Antrian**
[Tempat Screenshot/Wireframe Form Ambil Antrian]

### 4.5.3 Desain Halaman Display Antrian

Komponen (Full Screen):
- Header: Logo, nama instansi, tanggal, jam real-time
- Section Utama: Nomor antrian yang sedang dipanggil (besar, highlight)
- Sidebar: Daftar antrian menunggu (5-10 nomor)
- Footer: Running text informasi
- Auto-refresh setiap 3 detik

**Gambar 4.3 Desain Halaman Display Antrian**
[Tempat Screenshot/Wireframe Display Antrian]

### 4.5.4 Desain Halaman Dashboard Petugas

Komponen:
- Sidebar: Menu navigasi
- Header: Nama petugas, logout
- Card Statistik: Total antrian, menunggu, dipanggil, selesai
- Tabel Antrian: List dengan tombol action (panggil, selesai, batal)
- Tombol "Panggil Berikutnya"
- Audio player untuk notifikasi suara

**Gambar 4.4 Desain Halaman Dashboard Petugas**
[Tempat Screenshot/Wireframe Dashboard Petugas]

### 4.5.5 Desain Halaman Login Petugas

Komponen:
- Card centered dengan shadow
- Logo aplikasi di atas
- Input: Username, Password
- Tombol "Login" full width
- Alert untuk login gagal
- Link "Kembali ke Halaman Utama"

**Gambar 4.5 Desain Halaman Login Petugas**
[Tempat Screenshot/Wireframe Login]

## 4.6 Desain Arsitektur Sistem

### 4.6.1 Arsitektur Client-Server

Sistem menggunakan arsitektur client-server dengan 3 layer:
1. **Presentation Layer (Client):** Browser dengan HTML, CSS, JS
2. **Application Layer (Server):** Apache + PHP + CodeIgniter
3. **Data Layer (Database):** MySQL/MariaDB

**Gambar 4.6 Arsitektur Client-Server**
```
[CLIENT] --HTTP Request--> [SERVER] --SQL Query--> [DATABASE]
Browser                      Apache/PHP/MySQL       MySQL
HTML/CSS/JS                  CodeIgniter
```

### 4.6.2 Arsitektur MVC (Model-View-Controller)

**Gambar 4.7 Arsitektur MVC CodeIgniter**
```
Request --> [CONTROLLER] --> [MODEL] --> [DATABASE]
              |                |
              v                v
           [VIEW] <-------- Data
              |
              v
          Response (HTML)
```

**Alur MVC:**
1. User request ke URL (Routing)
2. Controller menerima request
3. Controller panggil Model untuk data
4. Model query database, return data
5. Controller load View dengan data
6. View render HTML, dikirim ke browser

**Struktur Folder MVC:**
```
application/
├── controllers/
│   ├── Antrian.php    (C untuk antrian)
│   ├── Petugas.php    (C untuk petugas)
│   └── Admin.php      (C untuk admin)
├── models/
│   ├── Antrian_model.php
│   ├── Pengguna_model.php
│   └── Pengaturan_model.php
└── views/
    ├── antrian/       (V antrian)
    ├── petugas/       (V petugas)
    └── admin/         (V admin)
```
