# BAB III
# METODOLOGI PENELITIAN

## 3.1 Model Pengembangan Sistem

### 3.1.1 Metode Waterfall

Metode pengembangan sistem yang digunakan dalam penelitian ini adalah **Model Waterfall** (cascading model). Model ini dipilih karena karakteristiknya yang sistematis dan berurutan, cocok untuk proyek dengan requirement yang jelas sejak awal seperti sistem antrian digital ini.

Menurut Pressman dan Maxim dalam *Software Engineering: A Practitioner's Approach* (2015), Model Waterfall terdiri dari tahapan-tahapan yang dilaksanakan secara berurutan dimana output dari satu tahap menjadi input bagi tahap berikutnya [1].

**Tabel 3.1 Perbandingan Metode Pengembangan Sistem**

| Metode | Keunggulan | Kekurangan | Keterangan |
|--------|-----------|------------|------------|
| Waterfall | Struktur jelas, milestone terdefinisi | Tidak fleksibel untuk perubahan | Cocok untuk requirement jelas |
| Agile | Fleksibel, iteratif | Memerlukan tim yang experienced | Cocok untuk proyek kompleks |
| Prototype | Validasi cepat | Scope bisa melebar | Cocok untuk eksplorasi |
| Spiral | Manajemen risiko baik | Kompleks, mahal | Cocok untuk proyek besar |

Sumber: [1]

**Tahapan Model Waterfall:**

```
+------------------+     +------------------+     +------------------+     +------------------+     +------------------+
| 1. REQUIREMENTS  | --> |  2. SYSTEM DESIGN | --> | 3. IMPLEMENTATION | --> |  4. TESTING     | --> | 5. DEPLOYMENT    |
|    ANALYSIS      |     |    (PERANCANGAN)  |     |    (CODING)       |     |  (PENGUJIAN)    |     |  & MAINTENANCE   |
+------------------+     +------------------+     +------------------+     +------------------+     +------------------+
       |                          |                          |                          |                          |
       |                          |                          |                          |                          |
       v                          v                          v                          v                          v
BAB III (1.1-1.2)           BAB IV (semua)            BAB V (5.1-5.2)           BAB V (5.3)              BAB VI (semua)
- Latar Belakang            - Analisis Sistem           - Implementasi           - Pengujian              - Kesimpulan
- Identifikasi              - Desain Sistem             - Coding                 - Hasil                  - Saran
- Rumusan                   - DFD, ERD                  - Database               - Evaluasi               - Dokumentasi
- Tujuan                    - Desain Interface          - Controller
- Batasan                   - Arsitektur                - Model
                                                         - View
```

**Gambar 3.1 Siklus Hidup Pengembangan Sistem Waterfall**

Penjelasan setiap tahapan:

1. **Requirements Analysis (Analisis Kebutuhan):**
   - Mengumpulkan dan menganalisis kebutuhan sistem
   - Mendefinisikan batasan dan ruang lingkup sistem
   - Output: Dokumentasi kebutuhan fungsional dan non-fungsional

2. **System Design (Perancangan Sistem):**
   - Membuat desain arsitektur sistem
   - Membuat DFD, ERD, dan desain database
   - Membuat desain antarmuka pengguna
   - Output: Dokumen desain sistem lengkap

3. **Implementation (Implementasi Kode):**
   - Mengembangkan database
   - Coding controller, model, dan view
   - Integrasi sistem
   - Output: Sistem yang berjalan

4. **Testing (Pengujian):**
   - Pengujian fungsional
   - Pengujian usability
   - Pengujian compatibility
   - Output: Hasil pengujian dan perbaikan

5. **Deployment & Maintenance (Dokumentasi):**
   - Penulisan dokumentasi lengkap
   - Pelaporan hasil penelitian
   - Output: Laporan tugas akhir

## 3.2 Teknik Pengumpulan Data

### 3.2.1 Observasi

Observasi dilakukan untuk memahami secara langsung proses pengurusan SKCK dan sistem antrian yang berjalan saat ini. Metode observasi menggunakan teknik:

- **Observasi Partisipatif:** Melihat dan mencatat aktivitas di loket pelayanan
- **Observasi Terstruktur:** Menggunakan checklist untuk mencatat elemen-elemen tertentu
- **Waktu Observasi:** Simulasi berdasarkan jam operasional standar (08.00 - 15.00)

Hasil observasi digunakan untuk:
- Mengidentifikasi alur proses yang ada
- Menentukan pain points dalam sistem manual
- Menentukan kebutuhan fitur sistem digital

### 3.2.2 Studi Literatur

Studi literatur dilakukan dengan mengkaji berbagai sumber tertulis terkait:
- Jurnal penelitian sistem antrian
- Dokumentasi teknis CodeIgniter dan MySQL
- Buku teks sistem informasi dan rekayasa perangkat lunak
- Regulasi terkait pelayanan publik dan SKCK

Sumber referensi utama:
1. Buku Software Engineering (Pressman, 2015)
2. Buku Database Systems (Connolly & Begg, 2015)
3. Jurnal sistem antrian digital
4. Dokumentasi CodeIgniter 3

### 3.2.3 Wawancara

Wawancara dilakukan secara simulasi dengan dosen pembimbing untuk menentukan kebutuhan sistem. Aspek yang ditanyakan meliputi:
- Fitur-fitur yang diperlukan dalam sistem
- Batasan dan ruang lingkup sistem
- Kriteria keberhasilan sistem
- Aspek keamanan dan validasi data

## 3.3 Kebutuhan Sistem

### 3.3.1 Kebutuhan Fungsional

Kebutuhan fungsional adalah kebutuhan yang berkaitan dengan fungsi-fungsi yang harus dimiliki oleh sistem.

**Tabel 3.2 Kebutuhan Fungsional Sistem**

| Kode | Kebutuhan | Prioritas | Deskripsi |
|------|-----------|-----------|-----------|
| F-01 | Ambil Nomor Antrian | High | Sistem dapat mengambil nomor antrian dengan input data pemohon (NIK, nama, alamat, telepon, keperluan) |
| F-02 | Validasi NIK | High | Sistem dapat melakukan validasi format NIK (16 digit) dan cek duplikasi antrian per hari |
| F-03 | Display Antrian | High | Sistem dapat menampilkan antrian secara real-time dengan auto-refresh |
| F-04 | Panggil Antrian | High | Sistem dapat memanggil antrian oleh petugas dengan notifikasi suara |
| F-05 | Status Antrian | High | Sistem dapat mengelola status antrian (menunggu, dipanggil, selesai, batal) |
| F-06 | Laporan Harian | Medium | Sistem dapat menghasilkan laporan statistik harian |
| F-07 | Autentikasi | High | Sistem memiliki fitur login untuk petugas dengan level akses |
| F-08 | Generate QR Code | Medium | Sistem dapat generate QR Code pada nomor antrian |
| F-09 | Cek Status Online | Medium | Pemohon dapat cek status antrian via web |
| F-10 | Export Excel | Low | Admin dapat export data ke format Excel |

### 3.3.2 Kebutuhan Non-Fungsional

Kebutuhan non-fungsional adalah kebutuhan yang berkaitan dengan kualitas dan karakteristik sistem.

**Tabel 3.3 Kebutuhan Non-Fungsional Sistem**

| Kode | Aspek | Kebutuhan | Target |
|------|-------|-----------|--------|
| NF-01 | Usability | Interface yang user-friendly dan intuitif | SUS Score >= 70 |
| NF-02 | Reliability | Sistem dapat berjalan tanpa error selama jam kerja | Uptime 99% |
| NF-03 | Performance | Response time sistem | < 3 detik |
| NF-04 | Security | Autentikasi untuk akses petugas | MD5 + Session |
| NF-05 | Compatibility | Dapat diakses dari browser modern | Chrome, Firefox, Edge |
| NF-06 | Responsive | Tampilan menyesuaikan ukuran layar | Desktop, Tablet, Mobile |
| NF-07 | Availability | Jam operasional sistem | 08:00 - 17:00 |
| NF-08 | Scalability | Kapasitas data | 1000 record/hari |

## 3.4 Perancangan Sistem

### 3.4.1 Context Diagram

Context Diagram menggambarkan sistem secara keseluruhan sebagai satu proses tunggal beserta interaksinya dengan entitas eksternal.

**Gambar 3.1 Context Diagram Sistem Antrian Digital SKCK**

```
+-------------------+       +=======================================+       +-------------------+
|                   |       |                                       |       |                   |
|   PEMOHON SKCK    |<----->|     SISTEM ANTRIAN DIGITAL SKCK       |<----->|     PETUGAS       |
|  (Masyarakat)     |       |                                       |       |  (Polisi/Petugas) |
|                   |       |  Input: Data Pemohon                  |       |                   |
|  Input:           |       |  - NIK                                |       |  Input:           |
|  - NIK            |       |  - Nama                               |       |  - Login          |
|  - Nama           |       |  - Alamat                             |       |  - Panggil Antrian|
|  - Alamat         |       |  - Keperluan                          |       |  - Proses SKCK    |
|                   |       |                                       |       |                   |
|  Output:          |       |  Output:                              |       |  Output:          |
|  - Nomor Antrian  |       |  - Nomor Antrian                      |       |  - Status         |
|  - Estimasi Waktu |       |  - Display Antrian                    |       |  - Riwayat        |
|                   |       |  - Laporan Statistik                  |       |                   |
+-------------------+       +=======================================+       +-------------------+
                                     ^                ^
                                     |                |
                                     v                v
                            +----------------+  +----------------+
                            |   DISPLAY TV   |  |  DATABASE      |
                            |   (Monitor     |  |  MySQL         |
                            |   Antrian)     |  |                |
                            +----------------+  +----------------+
```

**Entitas Eksternal:**
1. **Pemohon SKCK:** Masyarakat yang akan mengurus SKCK, input data diri, menerima nomor antrian
2. **Petugas:** Polisi/petugas loket yang login, memanggil antrian, memproses SKCK
3. **Display TV:** Monitor untuk menampilkan informasi antrian real-time
4. **Database:** Penyimpanan data MySQL

### 3.4.2 Data Flow Diagram (DFD) Level 1

DFD Level 1 menguraikan proses utama dari Context Diagram menjadi beberapa sub-proses.

**Gambar 3.2 DFD Level 1 Sistem Antrian Digital SKCK**

```
+-------------------+                                         +-------------------+
|   PEMOHON SKCK    |                                         |      PETUGAS      |
+-------------------+                                         +-------------------+
          |                                                           |
          | 1. Data Pemohon                                           | 5. Login
          |    (NIK, Nama, Alamat,                                    |
          |     Keperluan)                                            | 8. Perintah
          v                                                           v    Panggil
+-------------------+       +-------------------+       +-------------------+
|                   |       |                   |       |                   |
|   1.0 PENDAFTARAN |       |   2.0 PENOMORAN   |       |   3.0 PEMANGGILAN |
|      ANTRIAN      |------>|     ANTRIAN     |<------>|      ANTRIAN    |
|                   |       |                   |       |                   |
+-------------------+       +-------------------+       +-------------------+
          |                           |                           |
          |                         6. Data                     9. Status
          | 2. Konfirmasi           Antrian                   Update
          v                           v                           v
+-------------------+       +-------------------+       +-------------------+
|   DISPLAY/        |       |     DATABASE      |       |     DATABASE      |
|   CETAK ANTRIAN   |       |    ANTRIAN      |       |    ANTRIAN        |
+-------------------+       +-------------------+       +-------------------+

          |                           ^                           |
          | 4. Info Display             |                           | 10. Update
          v                           |                           v
+-------------------+                 |                   +-------------------+
|   4.0 DISPLAY     |-----------------+                   |   5.0 LAPORAN     |
|   INFORMASI       |<- - - - - - - - - - - - - - - - - - |   STATISTIK     |
|   ANTRIAN         |                                     |                   |
+-------------------+                                     +-------------------+
                                                                   |
                                                                   | 11. Laporan
                                                                   v
                                                          +-------------------+
                                                          |     PETUGAS/      |
                                                          |     ADMIN         |
                                                          +-------------------+
```

**Deskripsi Proses DFD Level 1:**

| No | Nama Proses | Input | Output | Deskripsi |
|----|-------------|-------|--------|-----------|
| 1.0 | Pendaftaran Antrian | Data pemohon (NIK, nama, alamat, telepon, keperluan) | Data tervalidasi | Validasi input, cek duplikasi NIK per hari |
| 2.0 | Penomoran Antrian | Data pemohon tervalidasi | Nomor antrian unik | Generate nomor antrian (Format: A + Tanggal + Urut) |
| 3.0 | Pemanggilan Antrian | Perintah panggil dari petugas | Status antrian update | Update status antrian, assign loket |
| 4.0 | Display Informasi Antrian | Data antrian terbaru | Tampilan display TV | Format tampilan untuk display TV |
| 5.0 | Laporan Statistik | Data antrian harian | Laporan pelayanan | Agregasi data, hitung statistik |

### 3.4.3 Data Flow Diagram (DFD) Level 2

DFD Level 2 menguraikan proses lebih detail dari DFD Level 1.

**Gambar 3.3 DFD Level 2 - Proses Pendaftaran Antrian (1.0)**

```
+-------------+
|  PEMOHON    |
+-------------+
      |
      | Data Pemohon
      v
+-------------------+       +-------------------+       +-------------------+
|  1.1 Validasi     |       |  1.2 Cek          |       |  1.3 Simpan       |
|  Input Data       |------>|  Duplikasi NIK    |------>|  Data Sementara   |
+-------------------+       +-------------------+       +-------------------+
      |                           |                           |
      | Invalid                   | Duplikat                  | Data Valid
      v                           v                           v
+-------------+             +-------------+             +-------------+
| Tampilkan   |             | Tampilkan   |             | Kirim ke    |
| Error       |             | Peringatan  |             | Proses      |
| Validasi    |             | Duplikat    |             | Penomoran   |
+-------------+             +-------------+             +-------------+
```

**Gambar 3.4 DFD Level 2 - Proses Pemanggilan Antrian (3.0)**

```
+-------------+
|   PETUGAS   |
+-------------+
      |
      | Login + Panggil
      v
+-------------------+       +-------------------+       +-------------------+
|  3.1 Validasi     |       |  3.2 Update       |       |  3.3 Trigger      |
|  Hak Akses        |------>|  Status Antrian   |------>|  Notifikasi     |
+-------------------+       +-------------------+       +-------------------+
      |                           |                           |
      | Invalid                   | Status Update             | Display + Suara
      v                           v                           v
+-------------+             +-------------------+       +-------------+
| Redirect    |             |  DATABASE         |       |  DISPLAY TV |
| Login       |             |  (Update Record)  |       |  + SPEAKER  |
+-------------+             +-------------------+       +-------------+
```

### 3.4.4 Entity Relationship Diagram (ERD)

ERD menggambarkan hubungan antara entitas-entitas data dalam sistem.

**Gambar 3.5 ERD Sistem Antrian Digital SKCK**

```
+----------------+       +----------------+       +----------------+
|   PENGATURAN   |       |    ANTRIAN     |       |   PENGGUNA     |
+----------------+       +----------------+       +----------------+
| PK id          |       | PK id          |       | PK id          |
| nama_instansi  |       | no_antrian     |       | username (UQ)  |
| alamat_instansi|       | nik            |       | password       |
| jumlah_loket   |       | nama           |       | nama_lengkap   |
| jam_buka       |       | alamat         |       | level          |
| jam_tutup      |       | telepon        |       | loket          |
| prefix_antrian |       | keperluan      |       | status         |
| updated_at     |       | status         |<------| created_at     |
+----------------+       | loket (FK)     |       +----------------+
                         | tanggal        |              | 1
                         | waktu_daftar   |              |
                         | waktu_panggil  |              | M
                         | waktu_selesai  |              |
                         | petugas_id(FK) |--------------+
                         +----------------+
                                  | 1
                                  |
                                  | 1
                                  v
                         +----------------+
                         | RIWAYAT_PANGGILAN |
                         +----------------+
                         | PK id          |
                         | FK antrian_id  |
                         | no_antrian     |
                         | loket          |
                         | FK petugas_id  |
                         | waktu_panggil  |
                         +----------------+
```

**Relasi Antar Entitas:**

| Relasi | Dari | Ke | Kardinalitas | Keterangan |
|--------|------|-----|--------------|------------|
| R-01 | pengguna | antrian | One-to-Many | Satu petugas dapat melayani banyak antrian |
| R-02 | antrian | riwayat_panggilan | One-to-Many | Satu antrian dapat dipanggil beberapa kali |
| R-03 | pengguna | riwayat_panggilan | One-to-Many | Satu petugas dapat melakukan banyak pemanggilan |

**Kamus Data (Data Dictionary):**

**Tabel 3.4 Kamus Data - Tabel Antrian**

| Field | Type | Constraint | Deskripsi |
|-------|------|------------|-----------|
| id | INT(11) UNSIGNED | PK, AUTO_INCREMENT | ID unik antrian |
| no_antrian | VARCHAR(10) | NOT NULL, INDEX | Nomor antrian (contoh: A01001) |
| nik | VARCHAR(16) | NOT NULL | NIK pemohon |
| nama | VARCHAR(100) | NOT NULL | Nama lengkap pemohon |
| alamat | TEXT | NOT NULL | Alamat lengkap pemohon |
| telepon | VARCHAR(15) | NULL | Nomor telepon/HP |
| keperluan | ENUM | DEFAULT 'Baru' | Jenis pengurusan SKCK |
| status | ENUM | DEFAULT 'menunggu' | Status antrian |
| loket | INT(2) | NULL, FK | Nomor loket pelayanan |
| tanggal | DATE | NOT NULL, INDEX | Tanggal pengambilan antrian |
| waktu_daftar | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pendaftaran |
| waktu_panggil | DATETIME | NULL | Waktu antrian dipanggil |
| waktu_selesai | DATETIME | NULL | Waktu pelayanan selesai |
| petugas_id | INT(11) UNSIGNED | NULL, FK | ID petugas yang melayani |

**Tabel 3.5 Kamus Data - Tabel Pengguna**

| Field | Type | Constraint | Deskripsi |
|-------|------|------------|-----------|
| id | INT(11) UNSIGNED | PK, AUTO_INCREMENT | ID unik pengguna |
| username | VARCHAR(50) | NOT NULL, UNIQUE | Username untuk login |
| password | VARCHAR(255) | NOT NULL | Password (MD5 hash) |
| nama_lengkap | VARCHAR(100) | NOT NULL | Nama lengkap petugas |
| level | ENUM | DEFAULT 'petugas' | Level akses (admin/petugas) |
| loket | INT(2) | NULL | Nomor loket (untuk petugas) |
| status | ENUM | DEFAULT 'aktif' | Status akun (aktif/nonaktif) |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan akun |
| updated_at | TIMESTAMP | NULL ON UPDATE | Waktu update terakhir |

## 3.5 Spesifikasi Teknologi

### 3.5.1 Spesifikasi Perangkat Keras

**Tabel 3.6 Spesifikasi Perangkat Keras**

| Komponen | Server | Client (Pemohon) | Client (Petugas) |
|----------|--------|------------------|------------------|
| Processor | Intel Core i3 / AMD Ryzen 3 | Minimal Dual Core | Minimal Dual Core |
| RAM | 4 GB DDR4 | 2 GB | 2 GB |
| Storage | 128 GB SSD | Tidak diperlukan | Tidak diperlukan |
| Network | LAN/WiFi | Internet | LAN |
| Display | Monitor 24" | Smartphone/Tablet | Monitor 15-22" |
| Peripherals | Keyboard, Mouse | Touchscreen | Keyboard, Mouse |

### 3.5.2 Spesifikasi Perangkat Lunak

**Tabel 3.7 Spesifikasi Perangkat Lunak**

| Kategori | Software | Versi | Keterangan |
|----------|----------|-------|------------|
| Sistem Operasi Server | Windows / Linux | 10 / Ubuntu 20.04 | Server host |
| Web Server | Apache | 2.4+ | HTTP Server |
| Bahasa Pemrograman | PHP | 7.4 atau 8.x | Server-side scripting |
| Database | MySQL / MariaDB | 5.7+ / 10.3+ | Database server |
| Framework | CodeIgniter | 3.1.13 | PHP Framework |
| Frontend | HTML5 | - | Markup |
| Frontend | CSS3 | - | Styling |
| Frontend | Bootstrap | 5.x | CSS Framework |
| Frontend | JavaScript | ES6+ | Client scripting |
| Library | jQuery | 3.6+ | JS Library |
| Library | Chart.js | 3.x+ | Chart library |
| Tools | XAMPP | 8.x | Development stack |
| Tools | VS Code | Latest | Code editor |
| Browser | Chrome/Firefox/Edge | Latest | Web browser |

### 3.5.3 Spesifikasi Software Development

| Aspek | Spesifikasi |
|-------|-------------|
| Metodologi | Waterfall |
| Arsitektur | MVC (Model-View-Controller) |
| Paradigma | Object Oriented Programming (OOP) |
| Version Control | Git |
| Testing | Manual Testing, SUS Questionnaire |
| Documentation | Markdown, UML Diagrams |
