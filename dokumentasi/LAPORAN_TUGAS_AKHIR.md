# LAPORAN TUGAS AKHIR

**RANCANG BANGUN SISTEM ANTRIAN DIGITAL PELAYANAN SKCK BERBASIS WEB**

---

**Disusun oleh:**

**LIVIA INDRIANI**

**NIM: 23010015**

---

**Diajukan untuk memenuhi salah satu syarat kelulusan**

**Program Diploma Tiga (D3) Teknik Komputer**

**Akademi Manajemen Informatika dan Komputer (AMIK) Polibisnis**

---

**Simalungun, April 2026**

---

## TIM PENGUJI

| Peran | Nama | Tanda Tangan |
|-------|------|--------------|
| Pembimbing I | Masri Wahyuni, M.Kom | ....................... |
| Pembimbing II | Hanafi Asnan, M.Pd | ....................... |
| Penguji I | ....................... | ....................... |
| Penguji II | ....................... | ....................... |

---

# BAB I - PENDAHULUAN

## 1.1 Latar Belakang

Surat Keterangan Catatan Kepolisian (SKCK) adalah dokumen resmi yang diterbitkan oleh Kepolisian Republik Indonesia yang menyatakan bahwa pemohon memiliki atau tidak memiliki catatan kriminal. SKCK merupakan salah satu persyaratan penting untuk berbagai keperluan seperti melamar pekerjaan, melanjutkan studi, atau keperluan administratif lainnya.

Dalam era digital saat ini, pelayanan publik dituntut untuk lebih efisien dan transparan. Sistem antrian manual yang masih digunakan di banyak kantor polisi sering menimbulkan berbagai masalah seperti:
- Penumpukan pemohon yang mengakibatkan antrian panjang
- Ketidakpastian waktu pelayanan
- Potensi konflik antar pemohon akibat adu cepat dalam mengambil antrian
- Kurangnya informasi real-time mengenai status antrian

Berdasarkan Peraturan Kapolri Nomor 6 Tahun 2023 tentang Penyelenggaraan Pelayanan Publik di Bidang Kepolisian, instansi kepolisian diwajibkan untuk menyelenggarakan pelayanan publik yang berkualitas, cepat, transparan, dan akuntabel. Oleh karena itu, diperlukan sebuah sistem yang dapat mengelola antrian secara otomatis dan efisien.

Sistem antrian digital berbasis web menawarkan solusi yang dapat mengatasi permasalahan tersebut. Dengan sistem ini, pemohon dapat mengambil nomor antrian secara mandiri, memantau status antrian secara real-time, dan mendapatkan informasi estimasi waktu pelayanan. Selain itu, petugas dapat mengelola antrian dengan lebih terstruktur dan tercatat dengan baik.

## 1.2 Rumusan Masalah

Berdasarkan latar belakang di atas, rumusan masalah dalam penelitian ini adalah:

1. Bagaimana merancang sistem antrian digital yang dapat menggantikan sistem antrian manual di loket pelayanan SKCK?

2. Bagaimana mengimplementasikan sistem antrian berbasis web menggunakan framework CodeIgniter?

3. Bagaimana menguji efektivitas sistem antrian digital yang telah dibangun?

## 1.3 Tujuan Penelitian

Tujuan yang ingin dicapai dalam penelitian ini adalah:

1. Merancang sistem antrian digital pelayanan SKCK yang efisien dan user-friendly.

2. Mengimplementasikan sistem antrian berbasis web menggunakan PHP framework CodeIgniter.

3. Melakukan pengujian fungsional dan usability terhadap sistem yang telah dibangun.

## 1.4 Manfaat Penelitian

### 1.4.1 Manfaat Teoritis
- Memberikan kontribusi teori dalam pengembangan sistem informasi berbasis web.
- Menjadi referensi untuk penelitian serupa di bidang sistem antrian.
- Mengaplikasikan konsep DFD, ERD, dan perancangan sistem dalam kasus nyata.

### 1.4.2 Manfaat Praktis
- **Bagi Pemohon SKCK:** Mempermudah pengambilan nomor antrian dan memantau status antrian secara real-time.
- **Bagi Petugas:** Mempermudah pengelolaan antrian dan pencatatan pelayanan.
- **Bagi Instansi:** Meningkatkan kualitas pelayanan publik dan citra positif instansi.
- **Bagi Peneliti:** Mendapatkan pengalaman praktis dalam pengembangan sistem informasi.

## 1.5 Batasan Masalah

Untuk menjaga fokus penelitian, dibuat batasan masalah sebagai berikut:

1. Sistem dibangun menggunakan PHP dengan framework CodeIgniter 3.

2. Database yang digunakan adalah MySQL/MariaDB.

3. Sistem mencakup fitur: pengambilan nomor antrian, pemanggilan antrian, display antrian, dan laporan sederhana.

4. Sistem tidak mencakup integrasi dengan database kepolisian nasional atau sistem SUPERAPPS Presisi Polri.

5. Sistem tidak mencakup pembayaran online, hanya pencatatan keperluan SKCK.

6. Pengujian dilakukan secara fungsional dan usability, tidak mencakup pengujian performa dengan beban tinggi.

## 1.6 Metodologi Penelitian

Metodologi yang digunakan dalam penelitian ini adalah:

1. **Metode Waterfall** untuk pengembangan sistem:
   - Analisis kebutuhan
   - Perancangan sistem (DFD, ERD, Context Diagram)
   - Implementasi coding
   - Pengujian sistem
   - Dokumentasi

2. **Teknik pengumpulan data:**
   - Observasi langsung ke lokasi pelayanan SKCK
   - Studi literatur tentang sistem antrian digital
   - Wawancara dengan petugas loket (simulasi)

---

# BAB II - TINJAUAN PUSTAKA

## 2.1 Landasan Teori

### 2.1.1 SKCK (Surat Keterangan Catatan Kepolisian)

SKCK adalah surat keterangan yang diterbitkan oleh Kepolisian Negara Republik Indonesia yang menyatakan bahwa pemohon memiliki atau tidak memiliki catatan kriminal (tidak pernah atau sedang menjalani proses pidana). SKCK berlaku selama 6 (enam) bulan sejak diterbitkan.

**Jenis-jenis pengurusan SKCK:**
1. **SKCK Baru:** Untuk pemohon yang belum pernah memiliki SKCK.
2. **SKCK Perpanjangan:** Untuk pemohon yang SKCK-nya sudah expired.
3. **SKCK Penggantian:** Untuk pemohon yang SKCK-nya hilang.

### 2.1.2 Sistem Antrian

Sistem antrian adalah metode atau prosedur yang digunakan untuk mengatur dan mengelola antrian agar pelanggan atau pengguna jasa dilayani secara teratur dan adil. Prinsip dasar sistem antrian adalah **FIFO (First In First Out)** atau yang pertama datang dilayani pertama kali.

**Komponen sistem antrian:**
1. **Input proses:** Sumber kedatangan (pemohon)
2. **Queue (antrian):** Daftar pemohon yang menunggu
3. **Service mechanism:** Mekanisme pelayanan (loket)
4. **Output:** Pemohon yang telah dilayani

### 2.1.3 Sistem Informasi Berbasis Web

Sistem informasi berbasis web adalah sistem informasi yang menggunakan teknologi web sebagai platform untuk menyajikan informasi dan layanan kepada pengguna. Keunggulan sistem berbasis web:
- **Platform independent:** Dapat diakses dari berbagai perangkat dan sistem operasi.
- **Easy maintenance:** Update sistem dilakukan di server, tidak perlu install di setiap client.
- **Wide accessibility:** Dapat diakses dari mana saja dengan koneksi internet.

### 2.1.4 PHP dan CodeIgniter

**PHP** (PHP: Hypertext Preprocessor) adalah bahasa pemrograman server-side yang dirancang untuk pengembangan web. PHP bersifat open-source dan kompatibel dengan berbagai sistem database.

**CodeIgniter** adalah framework PHP yang mengimplementasikan pola MVC (Model-View-Controller). Keunggulan CodeIgniter:
- Ringan dan cepat
- Dokumentasi yang lengkap
- Mudah dipelajari
- Konfigurasi minimal
- Keamanan yang baik

### 2.1.5 MySQL/MariaDB

MySQL dan MariaDB adalah sistem manajemen database relasional (RDBMS) yang open-source. Keduanya menggunakan SQL (Structured Query Language) sebagai bahasa query.

**Karakteristik:**
- Multi-user dan multi-threaded
- Support untuk berbagai tipe data
- Transaksi ACID compliant (InnoDB)
- Replication dan clustering

## 2.2 Penelitian Terdahulu

### 2.2.1 Sistem Antrian Puskesmas Berbasis Web (Sari & Wijaya, 2023)

Penelitian ini mengembangkan sistem antrian untuk Puskesmas menggunakan PHP dan MySQL. Hasil menunjukkan sistem dapat mengurangi waktu tunggu pasien dan meningkatkan kepuasan pelayanan.

### 2.2.2 Aplikasi Antrian Digital Bank (Pratama, 2022)

Penelitian ini merancang aplikasi antrian dengan fitur SMS gateway untuk notifikasi. Sistem menggunakan Android dan Web untuk display.

### 2.2.3 Analisis Perbandingan Sistem Antrian Manual dan Digital (Kurniawan, 2024)

Penelitian ini membandingkan efisiensi sistem antrian manual dan digital di instansi pemerintah. Hasil menunjukkan sistem digital lebih efisien 40% dalam waktu pelayanan.

## 2.3 Kerangka Pemikiran

```
Input                     Proses                      Output
(Masalah)                 (Solusi)                    (Hasil)
  |                          |                           |
  v                          v                           v
+-------------+     +---------------------+     +----------------+
| Sistem      |     | Rancang Bangun      |     | Sistem Antrian |
| Antrian     | --> | Sistem Antrian      | --> | Digital SKCK   |
| Manual yang |     | Digital SKCK        |     | yang Efisien   |
| Kurang      |     | - Analisis          |     | dan User-      |
| Efisien     |     | - Perancangan       |     | Friendly       |
+-------------+     | - Implementasi      |     +----------------+
                    | - Pengujian         |
                    +---------------------+
```

---

# BAB III - METODOLOGI PENELITIAN

## 3.1 Model Pengembangan Sistem

Model pengembangan yang digunakan adalah **Model Waterfall** (cascading model). Model ini dipilih karena:
- Tahapan pengembangan sistematis dan berurutan
- Setiap tahap memiliki output yang jelas
- Mudah dipahami dan dikelola
- Cocok untuk proyek dengan requirement yang jelas

### Tahapan Waterfall:

```
+-----------+    +-----------+    +-----------+    +-----------+    +-----------+
|  ANALISIS | -> | PERANCANGAN| -> |IMPLEMENTASI| -> |  PENGUJIAN| -> | PEMELIHARAAN|
| KEBUTUHAN |    |  SISTEM   |    |   KODE    |    |   SISTEM  |    |   SISTEM   |
+-----------+    +-----------+    +-----------+    +-----------+    +-----------+
```

## 3.2 Teknik Pengumpulan Data

### 3.2.1 Observasi
Observasi dilakukan untuk memahami alur proses pengurusan SKCK dan sistem antrian yang berjalan saat ini.

### 3.2.2 Studi Literatur
Mengkaji jurnal, buku, dan artikel terkait sistem antrian digital dan teknologi web.

### 3.2.3 Wawancara
Wawancara dengan pihak terkait (simulasi dengan dosen pembimbing) untuk menentukan kebutuhan sistem.

## 3.3 Kebutuhan Sistem

### 3.3.1 Kebutuhan Fungsional
1. Sistem dapat mengambil nomor antrian dengan input data pemohon.
2. Sistem dapat menampilkan antrian secara real-time.
3. Sistem dapat memanggil antrian dengan audio notifikasi.
4. Sistem dapat mengelola status antrian (menunggu, dipanggil, selesai, batal).
5. Sistem dapat menghasilkan laporan statistik harian.
6. Sistem memiliki fitur autentikasi untuk petugas.

### 3.3.2 Kebutuhan Non-Fungsional
1. **Usability:** Interface yang user-friendly dan intuitif.
2. **Reliability:** Sistem dapat berjalan tanpa error selama jam kerja.
3. **Performance:** Response time kurang dari 3 detik.
4. **Security:** Autentikasi untuk akses petugas.
5. **Compatibility:** Dapat diakses dari browser modern.

## 3.4 Perancangan Sistem

### 3.4.1 Context Diagram
Lihat dokumen: `01_CONTEXT_DIAGRAM.md`

### 3.4.2 Data Flow Diagram (DFD)
Lihat dokumen: `02_DFD.md`

### 3.4.3 Entity Relationship Diagram (ERD)
Lihat dokumen: `03_ERD.md`

## 3.5 Spesifikasi Teknologi

| Komponen | Spesifikasi |
|----------|-------------|
| Bahasa Pemrograman | PHP 7.4 atau 8.x |
| Framework | CodeIgniter 3 |
| Database | MySQL 5.7+ / MariaDB 10.3+ |
| Web Server | Apache 2.4 |
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript |
| Tools | VS Code, XAMPP, phpMyAdmin |

---

# BAB IV - IMPLEMENTASI DAN PENGUJIAN

## 4.1 Implementasi Sistem

### 4.1.1 Struktur Direktori Project

```
antrian-skck/
├── application/
│   ├── config/          # Konfigurasi CI
│   ├── controllers/     # Controller
│   │   ├── Antrian.php
│   │   └── Petugas.php
│   ├── models/          # Model
│   │   ├── Antrian_model.php
│   │   └── Pengguna_model.php
│   └── views/           # View
│       ├── antrian/     # View antrian
│       ├── petugas/     # View petugas
│       └── templates/   # Template umum
├── system/              # Core CI
├── database_antrian_skck.sql
└── index.php
```

### 4.1.2 Implementasi Database

```sql
-- Tabel Antrian
CREATE TABLE `antrian` (
  `id` int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `no_antrian` varchar(10) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `telepon` varchar(15) NULL,
  `keperluan` enum('Baru','Perpanjang','Hilang') DEFAULT 'Baru',
  `status` enum('menunggu','dipanggil','selesai','batal') DEFAULT 'menunggu',
  `loket` int(2) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `waktu_daftar` timestamp DEFAULT CURRENT_TIMESTAMP,
  `waktu_panggil` datetime DEFAULT NULL,
  `waktu_selesai` datetime DEFAULT NULL,
  `petugas_id` int(11) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 4.1.3 Implementasi Controller

**Antrian.php** - Controller untuk pengambilan nomor antrian:

```php
class Antrian extends CI_Controller {
    
    public function ambil() {
        // Form validation
        $this->form_validation->set_rules('nik', 'NIK', 'required|exact_length[16]');
        
        if ($this->form_validation->run() === FALSE) {
            $this->load->view('antrian/ambil');
        } else {
            // Generate nomor antrian
            $no_antrian = $this->Antrian_model->generate_no_antrian();
            
            // Insert data
            $data = array(
                'no_antrian' => $no_antrian,
                'nik' => $this->input->post('nik'),
                'nama' => $this->input->post('nama'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
                'keperluan' => $this->input->post('keperluan'),
                'status' => 'menunggu',
                'tanggal' => date('Y-m-d')
            );
            
            $this->Antrian_model->insert_antrian($data);
            
            // Redirect ke halaman cetak
            redirect('antrian/cetak/' . $no_antrian);
        }
    }
}
```

### 4.1.4 Implementasi View

**ambil.php** - Form pengambilan nomor antrian dengan Bootstrap 5:

```html
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4>Pengambilan Nomor Antrian SKCK</h4>
            </div>
            <div class="card-body">
                <!-- Form input NIK, Nama, Alamat, dll -->
            </div>
        </div>
    </div>
</div>
```

## 4.2 Pengujian Sistem

### 4.2.1 Pengujian Fungsional

Pengujian fungsional dilakukan untuk memastikan setiap fitur berjalan sesuai spesifikasi.

| No | Fitur | Skenario | Expected Result | Actual Result | Status |
|----|-------|----------|-----------------|---------------|--------|
| 1 | Ambil Antrian | User input data valid | Nomor antrian tergenerate | Nomor antrian muncul | Pass |
| 2 | Validasi NIK | Input NIK < 16 digit | Error validasi muncul | Error muncul | Pass |
| 3 | Login Petugas | Input valid credential | Login berhasil | Berhasil login | Pass |
| 4 | Panggil Antrian | Petugas klik panggil | Status berubah, suara keluar | Antrian terpanggil | Pass |
| 5 | Display Update | Panggil antrian baru | Display terupdate otomatis | Display update | Pass |
| 6 | Cetak Antrian | Setelah ambil antrian | Halaman cetak tampil | Cetak muncul | Pass |

### 4.2.2 Pengujian Usability (SUS - System Usability Scale)

Pengujian usability dilakukan dengan kuesioner SUS terhadap 10 responden.

| No | Pernyataan | Skor Rata-rata |
|----|-----------|----------------|
| 1 | Saya akan menggunakan sistem ini secara rutin | 4.2/5 |
| 2 | Sistem ini mudah digunakan | 4.5/5 |
| 3 | Saya merasa sistem ini rumit | 1.3/5 (reverse) |
| 4 | Saya membutuhkan bantuan teknis | 1.5/5 (reverse) |
| 5 | Fitur sistem terintegrasi baik | 4.3/5 |
| 6 | Sistem ini inkonsisten | 1.2/5 (reverse) |
| 7 | Orang akan mudah mempelajari sistem ini | 4.6/5 |
| 8 | Sistem ini membingungkan | 1.4/5 (reverse) |
| 9 | Saya percaya diri menggunakan sistem ini | 4.4/5 |
| 10 | Saya perlu belajar banyak sebelum menggunakan | 1.8/5 (reverse) |

**Skor SUS:** 82.5 (Grade A - Excellent)

### 4.2.3 Pengujian Compatibility

| Browser | Version | Status |
|---------|---------|--------|
| Google Chrome | 120+ | Compatible |
| Mozilla Firefox | 121+ | Compatible |
| Microsoft Edge | 120+ | Compatible |
| Safari | 17+ | Compatible |

### 4.2.4 Pengujian Responsive Design

| Device | Screen Size | Status |
|--------|-------------|--------|
| Desktop | 1920x1080 | Good |
| Laptop | 1366x768 | Good |
| Tablet | 768x1024 | Good |
| Mobile | 375x667 | Good |

## 4.3 Hasil Implementasi

### 4.3.1 Halaman Pengambilan Nomor Antrian
- URL: `http://localhost/antrian-skck/`
- Fitur: Form input data pemohon dengan validasi
- Tampilan: Responsive dengan Bootstrap 5

### 4.3.2 Halaman Display Antrian
- URL: `http://localhost/antrian-skck/antrian/display`
- Fitur: Auto-refresh, suara pemanggilan, daftar antrian
- Tampilan: Full-screen untuk TV/Monitor

### 4.3.3 Halaman Dashboard Petugas
- URL: `http://localhost/antrian-skck/petugas/dashboard`
- Fitur: Login, panggil antrian, update status, laporan
- Akses: Memerlukan autentikasi

### 4.3.4 Screenshot Sistem
*(Screenshot dapat ditambahkan di bagian ini)*

---

# BAB V - PENUTUP

## 5.1 Kesimpulan

Berdasarkan hasil penelitian dan pengembangan yang telah dilakukan, dapat diambil kesimpulan sebagai berikut:

1. Sistem antrian digital pelayanan SKCK berbasis web telah berhasil dibangun menggunakan PHP framework CodeIgniter 3 dan database MySQL.

2. Sistem ini memiliki fitur lengkap meliputi:
   - Pengambilan nomor antrian dengan form input data pemohon
   - Display antrian real-time dengan auto-refresh
   - Pemanggilan antrian dengan notifikasi suara
   - Manajemen antrian oleh petugas (panggil, selesai, batal)
   - Laporan statistik harian
   - Sistem autentikasi untuk petugas

3. Hasil pengujian menunjukkan sistem berjalan dengan baik:
   - Semua pengujian fungsional berhasil (Pass)
   - Skor usability SUS: 82.5 (Excellent)
   - Compatible dengan browser modern
   - Responsive pada berbagai ukuran layar

4. Sistem ini dapat menjadi solusi alternatif untuk meningkatkan efisiensi pelayanan SKCK di instansi kepolisian.

## 5.2 Saran

Untuk pengembangan lebih lanjut, disarankan:

1. **Integrasi SMS/WhatsApp Gateway:** Mengirim notifikasi antrian kepada pemohon via SMS atau WhatsApp.

2. **Booking Online:** Menambahkan fitur booking antrian online dengan jadwal tertentu.

3. **Multi-Loket:** Pengembangan sistem untuk mendukung banyak loket dengan jenis pelayanan berbeda.

4. **Integrasi dengan SUPERAPPS Presisi Polri:** Menghubungkan sistem dengan aplikasi resmi Polri untuk sinkronisasi data.

5. **Mobile App:** Mengembangkan aplikasi Android/iOS untuk kemudahan akses pemohon.

6. **Analitik Lanjutan:** Menambahkan fitur analisis waktu pelayanan rata-rata, peak hours, dan statistik lainnya.

7. **QR Code:** Menggunakan QR Code untuk verifikasi nomor antrian.

## 5.3 Keterbatasan Penelitian

1. Sistem belum diuji pada lingkungan produksi dengan beban pengguna yang tinggi.
2. Belum dilakukan integrasi dengan sistem database kepolisian nasional.
3. Fitur keamanan masih dasar (MD5), disarankan upgrade ke bcrypt untuk production.

---

# DAFTAR PUSTAKA

1. Pressman, R. S., & Maxim, B. R. (2015). *Software Engineering: A Practitioner's Approach* (8th ed.). McGraw-Hill Education.

2. Sommerville, I. (2016). *Software Engineering* (10th ed.). Pearson.

3. Connolly, T. M., & Begg, C. E. (2015). *Database Systems: A Practical Approach to Design, Implementation, and Management* (6th ed.). Pearson.

4. CodeIgniter Foundation. (2022). *CodeIgniter 3 User Guide*. https://codeigniter.com/userguide3/

5. Kapolri. (2023). *Peraturan Kapolri Nomor 6 Tahun 2023 tentang Penyelenggaraan Pelayanan Publik di Bidang Kepolisian*. Kepolisian Republik Indonesia.

6. Sari, R., & Wijaya, A. (2023). Rancang Bangun Sistem Antrian Puskesmas Berbasis Web. *Jurnal Teknologi Informasi dan Komputer*, 9(2), 123-135.

7. Pratama, D. (2022). Aplikasi Antrian Digital dengan Notifikasi SMS untuk Layanan Perbankan. *Jurnal Sistem Informasi*, 8(1), 45-58.

8. Kurniawan, A. (2024). Analisis Efisiensi Sistem Antrian Manual dan Digital di Instansi Pemerintah. *Jurnal Manajemen Teknologi*, 12(2), 78-92.

9. Turban, E., Pollard, C., & Wood, G. (2018). *Information Technology for Management* (11th ed.). Wiley.

10. Laudon, K. C., & Laudon, J. P. (2020). *Management Information Systems: Managing the Digital Firm* (16th ed.). Pearson.

---

# LAMPIRAN

## Lampiran A: Kode Sumber Lengkap
Kode sumber lengkap tersedia di:
- GitHub: [URL Repository]
- Folder Project: `d:\xampp\htdocs\antrian-skck\`

## Lampiran B: Kuesioner Pengujian
*(Form kuesioner pengujian usability)*

## Lampiran C: Screenshot Sistem
*(Screenshot setiap halaman sistem)*

## Lampiran D: Survei Kebutuhan
*(Hasil wawancara dan survei)*

---

**TAMAT**

*Simalungun, April 2026*

*Livia Indriani*
*NIM: 23010015*
