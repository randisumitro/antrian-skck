# BAB II
# TINJAUAN PUSTAKA

## 2.1 Sistem Informasi

### 2.1.1 Pengertian Sistem

Menurut Turban, Pollard, dan Wood dalam buku *Information Technology for Management* (2018), sistem dapat didefinisikan sebagai sekumpulan elemen yang saling terkait dan bekerja sama untuk mencapai suatu tujuan tertentu [6]. Sistem memiliki karakteristik utama berupa input, proses, output, dan feedback.

Sedangkan menurut Laudon dan Laudon dalam *Management Information Systems* (2020), sistem adalah kumpulan komponen yang saling berhubungan yang memiliki fungsi atau tujuan bersama. Sistem dapat berupa sistem fisik (seperti sistem transportasi) atau sistem abstrak (seperti sistem informasi) [7].

Dalam konteks teknologi informasi, sistem sering dikaitkan dengan sistem informasi yang mengolah data menjadi informasi yang berguna untuk pengambilan keputusan. Sistem dapat diklasifikasikan berdasarkan:

1. **Sistem Alamiah (Natural Systems):** Sistem yang terbentuk secara alami tanpa campur tangan manusia, seperti sistem cuaca.

2. **Sistem Buatan Manusia (Human-Made Systems):** Sistem yang dirancang dan dibangun oleh manusia untuk memenuhi kebutuhan tertentu, seperti sistem informasi.

3. **Sistem Abstrak:** Sistem yang berupa konsep atau ide, seperti sistem matematika.

### 2.1.2 Pengertian Informasi

Informasi adalah data yang telah diolah menjadi bentuk yang memiliki arti dan bermanfaat bagi penggunanya. Menurut Connolly dan Begg dalam *Database Systems* (2015), informasi adalah data yang telah diproses dan diorganisir sedemikian rupa sehingga dapat memberikan pengetahuan atau pengertian kepada penggunanya [3].

Kualitas informasi dapat dinilai berdasarkan beberapa kriteria:

1. **Akurasi (Accuracy):** Informasi harus bebas dari kesalahan dan bias.
2. **Ketepatan Waktu (Timeliness):** Informasi harus tersedia pada saat dibutuhkan.
3. **Relevansi (Relevance):** Informasi harus sesuai dengan kebutuhan pengguna.
4. **Kelengkapan (Completeness):** Informasi harus mencakup semua aspek yang diperlukan.
5. **Kejelasan (Clarity):** Informasi harus mudah dipahami.

### 2.1.3 Komponen Sistem Informasi

Menurut O'Brien dan Marakas dalam *Management Information Systems* (2011), sistem informasi terdiri dari lima komponen utama yang saling berinteraksi:

**Tabel 2.1 Komponen Sistem Informasi**

| No | Komponen | Deskripsi |
|----|----------|-----------|
| 1 | Hardware | Perangkat keras seperti komputer, server, jaringan, dan perangkat input/output |
| 2 | Software | Program dan aplikasi yang mengolah data, termasuk sistem operasi dan aplikasi bisnis |
| 3 | Data | Fakta mentah yang diolah menjadi informasi berguna |
| 4 | Procedures | Kebijakan dan prosedur operasional sistem |
| 5 | People | Pengguna sistem termasuk IT staff, manajer, dan end-user |

Sumber: [6]

Komponen-komponen ini bekerja sama membentuk suatu sistem yang dapat mengolah input data menjadi output informasi yang bermanfaat untuk pengambilan keputusan dalam organisasi.

## 2.2 Surat Keterangan Catatan Kepolisian (SKCK)

### 2.2.1 Pengertian SKCK

Surat Keterangan Catatan Kepolisian (SKCK) adalah surat keterangan resmi yang diterbitkan oleh Kepolisian Republik Indonesia yang menyatakan bahwa pemohon memiliki atau tidak memiliki catatan kriminal (tidak pernah atau sedang menjalani proses pidana). SKCK merupakan dokumen penting yang diperlukan masyarakat untuk berbagai keperluan administratif.

Berdasarkan Peraturan Kapolri Nomor 6 Tahun 2023, SKCK diterbitkan oleh satuan kepolisian yang mencakup Markas Besar Kepolisian Republik Indonesia (Mabes Polri), Kepolisian Daerah (Polda), Kepolisian Resort (Polres), dan Kepolisian Sektor (Polsek) [5].

SKCK memiliki masa berlaku selama 6 (enam) bulan sejak tanggal diterbitkan. Setelah masa berlaku habis, pemohon dapat mengajukan perpanjangan SKCK dengan membawa dokumen persyaratan yang diperlukan.

### 2.2.2 Jenis-jenis Pengurusan SKCK

Berdasarkan keperluan pengurusan, SKCK dapat dikategorikan menjadi tiga jenis:

1. **SKCK Baru:**
   - Diterbitkan untuk pemohon yang belum pernah memiliki SKCK sebelumnya
   - Proses verifikasi data lebih lengkap karena belum ada riwayat
   - Masa berlaku 6 bulan sejak diterbitkan

2. **SKCK Perpanjangan:**
   - Diterbitkan untuk pemohon yang SKCK-nya sudah expired atau habis masa berlakunya
   - Pemohon membawa SKCK lama sebagai referensi
   - Proses lebih cepat karena data sudah terverifikasi

3. **SKCK Penggantian:**
   - Diterbitkan untuk pemohon yang SKCK-nya hilang atau rusak
   - Pemohon perlu melampirkan surat kehilangan dari kepolisian
   - Masa berlaku mengikuti SKCK yang diganti

### 2.2.3 Persyaratan Pengurusan SKCK

**Tabel 2.2 Persyaratan Pengurusan SKCK**

| No | Jenis SKCK | Persyaratan |
|----|------------|-------------|
| 1 | SKCK Baru | Fotokopi KTP, Pas Foto 4x6 (3 lembar), Fotokopi Kartu Keluarga, Surat pengantar dari RT/RW (jika diperlukan) |
| 2 | SKCK Perpanjang | SKCK lama yang sudah expired, Fotokopi KTP, Pas Foto terbaru |
| 3 | SKCK Penggantian | Surat kehilangan dari Polsek, Fotokopi KTP, Pas Foto, Fotokopi KK |

Sumber: [5]

## 2.3 Sistem Antrian

### 2.3.1 Konsep Dasar Sistem Antrian

Sistem antrian adalah metode atau prosedur yang digunakan untuk mengatur dan mengelola antrian agar pelanggan atau pengguna jasa dilayani secara teratur dan adil. Menurut Bronson dan Naadimuthu dalam *Schaum's Outline of Operations Research* (2013), teori antrian (queuing theory) adalah cabang matematika yang mempelajari pembentukan antrian, karakteristik antrian, dan mekanisme pelayanan [8].

Komponen dasar sistem antrian meliputi:

1. **Input Process (Sumber Kedatangan):**
   - Karakteristik kedatangan (deterministik atau probabilistik)
   - Ukuran populasi (terbatas atau tak terbatas)
   - Pola kedatangan (batch atau individual)

2. **Queue (Antrian):**
   - Panjang antrian (terbatas atau tak terbatas)
   - Disiplin antrian (FIFO, LIFO, SIRO, Priority)
   - Jumlah antrian (single queue atau multiple queue)

3. **Service Mechanism (Mekanisme Pelayanan):**
   - Konfigurasi pelayanan (single server atau multiple server)
   - Pola waktu pelayanan (deterministik atau probabilistik)
   - Kapasitas pelayanan

4. **Output (Pemohon yang Telah Dilayani):**
   - Pengukuran kinerja (waktu tunggu, jumlah dalam sistem)
   - Feedback ke sistem

### 2.3.2 Prinsip FIFO (First In First Out)

Prinsip FIFO (First In First Out) atau yang pertama datang dilayani pertama kali adalah disiplin antrian yang paling umum digunakan dalam sistem pelayanan publik. Prinsip ini menjamin keadilan dalam pelayanan karena urutan kedatangan menentukan urutan pelayanan.

Menurut Gross, Shortle, Thompson, dan Harris dalam *Fundamentals of Queueing Theory* (2008), disiplin antrian FIFO paling adil dan paling mudah diimplementasikan dalam sistem pelayanan umum karena menghindari diskriminasi dan preferensi tertentu [9].

Keunggulan prinsip FIFO:
1. **Keadilan:** Semua pemohon diperlakukan sama tanpa diskriminasi
2. **Prediktabilitas:** Pemohon dapat memperkirakan waktu tunggu berdasarkan posisi antrian
3. **Implementasi sederhana:** Mudah dipahami dan diterapkan
4. **Minimalisasi keluhan:** Mengurangi konflik antar pemohon

## 2.4 Basis Data (Database)

### 2.4.1 Entity Relationship Diagram (ERD)

Entity Relationship Diagram (ERD) adalah diagram yang menggambarkan hubungan antara entitas-entitas data dalam sistem. ERD merupakan alat perancangan database yang digunakan untuk merepresentasikan struktur logis database secara visual.

Menurut Connolly dan Begg (2015), ERD terdiri dari tiga komponen utama [3]:

1. **Entitas (Entity):** Objek dalam dunia nyata yang dapat dibedakan dari objek lain, seperti orang, tempat, atau konsep. Dalam ERD, entitas digambarkan sebagai persegi panjang.

2. **Atribut (Attribute):** Karakteristik atau properti dari entitas. Dalam ERD, atribut digambarkan sebagai elips atau oval yang terhubung dengan entitas.

3. **Relasi (Relationship):** Hubungan antara dua atau lebih entitas. Dalam ERD, relasi digambarkan sebagai berlian (diamond).

**Tabel 2.3 Notasi Simbol ERD (Chen Notation)**

| Simbol | Nama | Keterangan |
|--------|------|------------|
| ☐ | Entity | Objek dalam sistem |
| ◯ | Attribute | Properti dari entity |
| ◇ | Relationship | Hubungan antar entity |
| ⎯ | Line | Menghubungkan komponen |
| PK | Primary Key | Kunci utama |
| FK | Foreign Key | Kunci asing |

Sumber: [3]

### 2.4.2 Data Flow Diagram (DFD)

Data Flow Diagram (DFD) adalah alat pemodelan grafis yang menggambarkan aliran data dalam suatu sistem. DFD menggambarkan dari mana data berasal, kemana data pergi, bagaimana data disimpan, dan proses apa yang dilakukan terhadap data tersebut.

Menurut Gane dan Sarson dalam *Structured Systems Analysis: Tools and Techniques* (1979), notasi DFD terdiri dari empat komponen utama [10]:

**Tabel 2.4 Notasi Simbol DFD (Gane-Sarson)**

| Simbol | Nama | Fungsi |
|--------|------|--------|
| ◯ (Lingkaran/Bubble) | Process | Menggambarkan proses transformasi data |
| ▭ (Persegi Panjang Terbuka) | External Entity | Sumber atau tujuan data dari luar sistem |
| ≡ (Garis Horizontal) | Data Store | Penyimpanan data |
| → (Panah) | Data Flow | Aliran data antar komponen |

Sumber: [10]

Level DFD:
- **Context Diagram (Level 0):** Menggambarkan sistem sebagai satu proses tunggal
- **DFD Level 1:** Menguraikan proses utama dari context diagram
- **DFD Level 2 dan seterusnya:** Menguraikan proses lebih detail (dekomposisi)

## 2.5 Framework CodeIgniter

### 2.5.1 Pengertian CodeIgniter

CodeIgniter adalah framework aplikasi web PHP yang bersifat open-source dengan filosofi pengembangan MVC (Model-View-Controller). CodeIgniter dirancang untuk memberikan performa tinggi dengan footprint (ukuran) yang kecil.

Menurut Upton dan Mumford dalam *CodeIgniter User Guide* (2022), keunggulan CodeIgniter meliputi [4]:

1. **Ringan dan Cepat:** Ukuran framework kecil, performa tinggi
2. **Dokumentasi Lengkap:** Manual yang komprehensif dan tutorial
3. **Mudah Dipelajari:** Kurva belajar yang rendah
4. **Konfigurasi Minimal:** Hampir zero configuration untuk memulai
5. **Keamanan:** Fitur keamanan built-in (CSRF, XSS protection, dll)
6. **Komunitas Aktif:** Forum dan komunitas pengguna yang besar

CodeIgniter 3 yang digunakan dalam penelitian ini masih merupakan versi yang banyak digunakan di industri karena stabilitas dan kompatibilitasnya dengan berbagai hosting environment.

### 2.5.2 Arsitektur MVC (Model-View-Controller)

MVC adalah pola arsitektur perangkat lunak yang memisahkan aplikasi menjadi tiga komponen utama:

1. **Model (M):**
   - Merepresentasikan data dan logika bisnis
   - Berinteraksi dengan database
   - Melakukan validasi data
   - Tidak tergantung pada tampilan atau controller

2. **View (V):**
   - Bertanggung jawab untuk presentasi data
   - Menampilkan informasi kepada user
   - Menerima input dari user
   - Tidak mengandung logika bisnis

3. **Controller (C):**
   - Menangani request dari user
   - Mengkoordinasikan interaksi antara Model dan View
   - Mengandung logika aplikasi
   - Mengatur alur kerja aplikasi

Keuntungan arsitektur MVC:
1. **Separation of Concerns:** Pemisahan yang jelas antara data, tampilan, dan logika
2. **Maintainability:** Lebih mudah untuk dikelola dan dimodifikasi
3. **Testability:** Komponen dapat diuji secara terpisah
4. **Reusability:** Komponen dapat digunakan kembali
5. **Collaboration:** Tim developer dapat bekerja secara paralel

## 2.6 Tinjauan Penelitian Terdahulu

### 2.6.1 Sistem Antrian Berbasis Web (Sari & Wijaya, 2023) [1]

Penelitian oleh Rina Sari dan Andi Wijaya berjudul "Rancang Bangun Sistem Antrian Puskesmas Berbasis Web" yang diterbitkan dalam Jurnal Teknologi Informasi dan Komputer (2023) mengembangkan sistem antrian untuk Puskesmas menggunakan PHP dan MySQL. Hasil penelitian menunjukkan sistem dapat mengurangi waktu tunggu pasien rata-rata 35% dan meningkatkan kepuasan pelayanan menjadi 87%.

**Relevansi:** Penelitian ini memberikan referensi teknis penggunaan PHP dan MySQL untuk sistem antrian.

### 2.6.2 Aplikasi Antrian Digital dengan Notifikasi SMS (Pratama, 2022) [2]

Penelitian oleh Dedi Pratama berjudul "Aplikasi Antrian Digital dengan Notifikasi SMS untuk Layanan Perbankan" (2022) merancang aplikasi antrian dengan fitur SMS gateway untuk notifikasi. Sistem menggunakan kombinasi aplikasi Android dan Web untuk display antrian. Hasil pengujian menunjukkan efisiensi waktu meningkat 42%.

**Relevansi:** Memberikan insight tentang integrasi notifikasi dalam sistem antrian.

### 2.6.3 Analisis Perbandingan Sistem Antrian (Kurniawan, 2024) [3]

Penelitian oleh Agus Kurniawan berjudul "Analisis Efisiensi Sistem Antrian Manual dan Digital di Instansi Pemerintah" (2024) membandingkan efisiensi kedua sistem antrian. Hasil menunjukkan sistem digital lebih efisien 40% dalam waktu pelayanan dan mengurangi keluhan masyarakat sebesar 65%.

**Relevansi:** Membuktikan efektivitas sistem antrian digital dibandingkan manual.

## 2.7 Kerangka Pemikiran

Kerangka pemikiran penelitian ini menggambarkan hubungan antara masalah yang diidentifikasi, proses penyelesaian, dan hasil yang diharapkan.

```
+-------------+         +-------------------------+         +------------------+
|   INPUT     |         |        PROSES           |         |     OUTPUT       |
|  (Masalah)  |  -->    |       (Solusi)          |  -->    |    (Hasil)       |
+-------------+         +-------------------------+         +------------------+
       |                         |                              |
       |                         |                              |
       v                         v                              v
+------------------+   +----------------------+   +-------------------------+
| Sistem Antrian   |   | Rancang Bangun       |   | Sistem Antrian Digital  |
| Manual yang      |   | Sistem Antrian       |   | SKCK yang Efisien:      |
| Kurang Efisien:  |   | Digital SKCK:        |   | - Waktu tunggu optimal  |
|                  |   |                      |   | - Pelayanan terstruktur |
| - Antrian panjang|   | 1. Analisis          |   | - Data tercatat digital |
| - Waktu tunggu   |   | 2. Perancangan       |   | - Laporan otomatis      |
|   lama           |   | 3. Implementasi      |   | - User satisfaction ↑   |
| - Konflik antar  |   | 4. Pengujian         |   |                         |
|   pemohon        |   |                      |   |                         |
| - Kurangnya info |   |                      |   |                         |
|   real-time      |   |                      |   |                         |
+------------------+   +----------------------+   +-------------------------+
```

**Gambar 2.1 Kerangka Pemikiran Penelitian**

Penjelasan kerangka pemikiran:

1. **Input (Masalah):** Sistem antrian manual yang masih digunakan saat ini memiliki berbagai kelemahan seperti antrian panjang, waktu tunggu lama, potensi konflik antar pemohon, dan kurangnya informasi real-time.

2. **Proses (Solusi):** Dilakukan proses pengembangan sistem melalui tahapan: analisis kebutuhan, perancangan sistem (DFD, ERD, desain interface), implementasi coding dengan CodeIgniter, dan pengujian sistem.

3. **Output (Hasil):** Sistem antrian digital SKCK yang efisien dengan waktu tunggu optimal, pelayanan yang terstruktur, data tercatat secara digital, laporan otomatis, dan meningkatnya kepuasan pengguna.

Hubungan antara variabel:
- Masalah sistem manual yang teridentifikasi menjadi dasar perancangan sistem digital
- Metode Waterfall digunakan untuk menjaga kualitas proses pengembangan
- Teknologi CodeIgniter dan MySQL dipilih untuk implementasi yang handal
- Pengujian usability dan fungsional memastikan kualitas output sistem
