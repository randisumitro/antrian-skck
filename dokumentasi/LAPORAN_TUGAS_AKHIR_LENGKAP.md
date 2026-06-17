# LAPORAN TUGAS AKHIR

## RANCANG BANGUN SISTEM ANTRIAN DIGITAL PELAYANAN SKCK BERBASIS WEB MENGGUNAKAN FRAMEWORK CODEIGNITER

---

**Disusun oleh:**

**LIVIA INDRIANI**

**NIM: 23010015**

---

**Diajukan untuk memenuhi salah satu syarat kelulusan**

**Program Diploma Tiga (D3) Teknik Komputer**

**Akademi Manajemen Informatika dan Komputer (AMIK) Polibisnis**

**Perdagangan**

**2026**

---

# LEMBAR PERSETUJUAN

Yang bertanda tangan di bawah ini, dosen pembimbing penulisan Laporan Tugas Akhir, dan Ketua Program Studi menyatakan bahwa Laporan Tugas Akhir dari:

**Nama**: LIVIA INDRIANI

**NIM**: 23010015

**Program Studi**: Teknik Komputer

Dengan Judul:

**RANCANG BANGUN SISTEM ANTRIAN DIGITAL PELAYANAN SKCK BERBASIS WEB MENGGUNAKAN FRAMEWORK CODEIGNITER**

Telah diperiksa dan dinyatakan selesai, serta dapat diajukan dalam sidang pertanggungjawaban Laporan Tugas Akhir.

Perdagangan, [Tanggal ACC]

| | |
|:---|:---|
|**Disetujui oleh:** | |
| | |
|**Pembimbing I** | **Pembimbing II** |
| | |
|Masri Wahyuni, M.Kom | Hanafi Asnan, M.Pd |
|NIDN. [isi NIDN] | NIDN. [isi NIDN] |
| | |
|**Ketua Program Studi Teknik Komputer** | |
| | |
|Husin Sariangsah, M.Kom | |
|NIDN. 0117098407 | |

---

# LEMBAR PENGESAHAN

Yang bertanda tangan di bawah ini, Tim Penguji, dan Direktur AMIK Polibisnis menyatakan bahwa Tugas Akhir dari:

**Nama**: LIVIA INDRIANI

**NIM**: 23010015

Dengan judul:

**RANCANG BANGUN SISTEM ANTRIAN DIGITAL PELAYANAN SKCK BERBASIS WEB MENGGUNAKAN FRAMEWORK CODEIGNITER**

Telah selesai diujikan dan dinyatakan **LULUS** dalam sidang Tugas Akhir

Akademi Manajemen Informatika dan Komputer Polibisnis

Pada Tanggal: [Tanggal Sidang]

**Tim Penguji:**

| | |
|:---|:---|
|**Penguji I** | **Penguji II** |
| | |
|[Nama Penguji I] | [Nama Penguji II] |
|NIDN. [isi NIDN] | NIDN. [isi NIDN] |
| | |
|**Disahkan oleh:** | |
| | |
|Direktur AMIK Polibisnis | |
| | |
|Supiah Ningsih, SE., MM | |
|NIDN. [isi NIDN] | |

---

# PERNYATAAN ORISINALITAS

Saya yang bertanda tangan di bawah ini:

**Nama**: LIVIA INDRIANI

**NIM**: 23010015

**Program Studi**: Teknik Komputer

Menyatakan bahwa:

1. Sesungguhnya tugas akhir yang saya susun merupakan hasil karya tulis saya sendiri. Adapun bagian-bagian tertentu dalam tugas akhir yang saya peroleh dari hasil karya tulis orang lain, telah saya tuliskan sumbernya dengan jelas, sesuai dengan kaidah penulisan ilmiah.

2. Jika dalam pembuatan tugas akhir ini baik pembuatan program tugas akhir secara keseluruhan terbukti dibuatkan oleh orang lain, maka saya bersedia menerima sanksi akademik, berupa:
   - Pembatalan tugas akhir dan mengulang penelitian serta mengajukan judul yang baru
   - Pencabutan Ijazah yang telah saya terima dan Ijazah tersebut dinyatakan tidak sah.

Demikian surat pernyataan ini saya buat dengan sesungguhnya tanpa ada paksaan dari pihak manapun.

Perdagangan, [Tanggal]

| |
|:---|
|Saya yang menyatakan, |
| |
| |
| |
|**Livia Indriani** |
|**NIM: 23010015** |

---

# ABSTRAK

**RANCANG BANGUN SISTEM ANTRIAN DIGITAL PELAYANAN SKCK BERBASIS WEB MENGGUNAKAN FRAMEWORK CODEIGNITER**

**Oleh: Livia Indriani (23010015)**

Surat Keterangan Catatan Kepolisian (SKCK) merupakan dokumen penting yang diperlukan masyarakat untuk berbagai keperluan administratif. Proses pengurusan SKCK di kantor polisi sering mengalami kendala berupa antrian panjang, ketidakpastian waktu pelayanan, dan kurangnya informasi real-time mengenai status antrian. Penelitian ini bertujuan untuk merancang dan membangun sistem antrian digital pelayanan SKCK berbasis web menggunakan framework CodeIgniter untuk mengatasi permasalahan tersebut.

Penelitian ini menggunakan metode pengembangan sistem Waterfall yang terdiri dari tahapan analisis kebutuhan, perancangan sistem, implementasi kode, pengujian, dan dokumentasi. Sistem dibangun menggunakan PHP dengan framework CodeIgniter 3, database MySQL/MariaDB, dan antarmuka berbasis HTML5, CSS3 dengan Bootstrap 5. Fitur utama sistem meliputi pengambilan nomor antrian dengan validasi data pemohon, display antrian real-time dengan notifikasi suara, manajemen antrian oleh petugas, serta laporan statistik harian.

Hasil pengujian fungsional menunjukkan seluruh fitur berjalan sesuai spesifikasi dengan status pass pada semua skenario pengujian. Pengujian usability menggunakan System Usability Scale (SUS) terhadap 10 responden menghasilkan skor 82.5 dengan kategori "Excellent". Sistem juga berhasil melewati pengujian compatibility pada berbagai browser modern (Chrome, Firefox, Edge, Safari) dan responsive design pada perangkat desktop, laptop, tablet, serta mobile.

Penelitian ini menghasilkan sistem antrian digital yang efisien, user-friendly, dan siap diimplementasikan untuk meningkatkan kualitas pelayanan publik di instansi kepolisian.

**Kata Kunci**: antrian digital; skck; codeigniter; sistem informasi; web; waterfall; mysql; bootstrap

---

# ABSTRACT (ENGLISH)

**DESIGN AND DEVELOPMENT OF A WEB-BASED DIGITAL QUEUE SYSTEM FOR SKCK SERVICES USING CODEIGNITER FRAMEWORK**

**By: Livia Indriani (23010015)**

The Police Record Certificate (SKCK) is an important document required by the public for various administrative purposes. The process of applying for SKCK at police stations often faces problems such as long queues, uncertain service times, and lack of real-time information about queue status. This research aims to design and develop a web-based digital queue system for SKCK services using the CodeIgniter framework to address these issues.

This research uses the Waterfall system development method consisting of requirements analysis, system design, code implementation, testing, and documentation phases. The system was built using PHP with CodeIgniter 3 framework, MySQL/MariaDB database, and interface based on HTML5, CSS3 with Bootstrap 5. The main features include queue number retrieval with applicant data validation, real-time queue display with voice notification, queue management by officers, and daily statistical reports.

Functional testing results show that all features work according to specifications with pass status on all test scenarios. Usability testing using System Usability Scale (SUS) on 10 respondents resulted in a score of 82.5 with "Excellent" category. The system also passed compatibility testing on various modern browsers (Chrome, Firefox, Edge, Safari) and responsive design on desktop, laptop, tablet, and mobile devices.

This research produces an efficient, user-friendly digital queue system that is ready to be implemented to improve the quality of public services in police institutions.

**Keywords**: digital queue; skck; codeigniter; information system; web; waterfall; mysql; bootstrap

---

# KATA PENGANTAR

Puji dan syukur penulis panjatkan ke hadirat Tuhan Yang Maha Esa atas rahmat, karunia, dan hidayah-Nya sehingga penulis dapat menyelesaikan penyusunan laporan tugas akhir ini dengan judul **"Rancang Bangun Sistem Antrian Digital Pelayanan SKCK Berbasis Web Menggunakan Framework CodeIgniter"**.

Laporan tugas akhir ini disusun untuk memenuhi salah satu syarat kelulusan Program Diploma Tiga (D3) Teknik Komputer di Akademi Manajemen Informatika dan Komputer (AMIK) Polibisnis.

Dalam proses penyusunan laporan tugas akhir ini, penulis telah banyak mendapatkan bimbingan, arahan, serta bantuan dari berbagai pihak. Oleh karena itu, penulis ingin menyampaikan ucapan terima kasih yang sebesar-besarnya kepada:

1. **Bapak Syafii Efendi**, selaku Ketua Yayasan Pendidikan Insan Cerdas;
2. **Ibu Supiah Ningsih, SE., MM.**, selaku Direktur AMIK Polibisnis;
3. **Bapak Husin Sariangsah, M.Kom.**, selaku Ketua Program Studi Teknik Komputer AMIK Polibisnis;
4. **Ibu Masri Wahyuni, M.Kom.**, selaku Dosen Pembimbing I yang telah memberikan bimbingan dan arahan dalam penyusunan laporan tugas akhir;
5. **Bapak Hanafi Asnan, M.Pd.**, selaku Dosen Pembimbing II yang telah memberikan bimbingan dan arahan dalam penyusunan laporan tugas akhir;
6. Seluruh Bapak dan Ibu dosen Program Studi Teknik Komputer AMIK Polibisnis;
7. Keluarga penulis yang selalu memberikan doa, dukungan, dan motivasi;
8. Teman-teman mahasiswa Teknik Komputer angkatan 2023 yang telah memberikan semangat dan bantuan selama penelitian.

Penulis menyadari bahwa laporan tugas akhir ini masih jauh dari sempurna. Oleh karena itu, kritik dan saran yang membangun sangat penulis harapkan untuk perbaikan di masa mendatang.

Akhir kata, semoga laporan tugas akhir ini dapat bermanfaat bagi pembaca dan dapat memberikan kontribusi positif dalam pengembangan ilmu pengetahuan dan teknologi.

Perdagangan, April 2026

**Penulis,**

**Livia Indriani**
**NIM: 23010015**

---

# DAFTAR ISI

**HALAMAN JUDUL** ........................................................................................ i

**LEMBAR PERSETUJUAN** ................................................................................. ii

**LEMBAR PENGESAHAN** ................................................................................. iii

**PERNYATAAN ORISINALITAS** ....................................................................... iv

**ABSTRAK** ........................................................................................................... v

**ABSTRACT** ...................................................................................................... vi

**KATA PENGANTAR** ........................................................................................... vii

**DAFTAR ISI** .......................................................................................................... viii

**DAFTAR GAMBAR** .............................................................................................. ix

**DAFTAR TABEL** ................................................................................................. x

**BAB I PENDAHULUAN** ..................................................................................... 1

1.1 Latar Belakang Masalah .............................................................................. 1

1.2 Identifikasi Masalah ..................................................................................... 3

1.3 Batasan Masalah .......................................................................................... 5

1.4 Rumusan Masalah ......................................................................................... 7

1.5 Tujuan Penelitian ......................................................................................... 8

1.6 Manfaat Penelitian ....................................................................................... 9

1.7 Sistematika Penulisan .................................................................................. 10

**BAB II TINJAUAN PUSTAKA** .............................................................................. 12

2.1 Sistem Informasi ........................................................................................... 12

2.1.1 Pengertian Sistem ................................................................................... 12

2.1.2 Pengertian Informasi ............................................................................. 13

2.1.3 Komponen Sistem Informasi ................................................................. 14

2.2 Surat Keterangan Catatan Kepolisian (SKCK) .......................................... 15

2.2.1 Pengertian SKCK ................................................................................. 15

2.2.2 Jenis-jenis Pengurusan SKCK ................................................................. 16

2.2.3 Persyaratan Pengurusan SKCK .............................................................. 16

2.3 Sistem Antrian ............................................................................................. 17

2.3.1 Konsep Dasar Sistem Antrian .............................................................. 17

2.3.2 Prinsip FIFO (First In First Out) .......................................................... 18

2.4 Basis Data (Database) ................................................................................. 19

2.4.1 Entity Relationship Diagram (ERD) ......................................................... 20

2.4.2 Data Flow Diagram (DFD) ................................................................... 21

2.5 Framework CodeIgniter .............................................................................. 22

2.5.1 Pengertian CodeIgniter ......................................................................... 22

2.5.2 Arsitektur MVC (Model-View-Controller) ........................................... 23

2.6 Tinjauan Penelitian Terdahulu .................................................................. 24

2.6.1 Sistem Antrian Berbasis Web (Sari & Wijaya, 2023) [1] ...................... 24

2.6.2 Aplikasi Antrian Digital dengan Notifikasi SMS (Pratama, 2022) [2] .. 24

2.6.3 Analisis Perbandingan Sistem Antrian (Kurniawan, 2024) [3] ........... 24

2.7 Kerangka Pemikiran ..................................................................................... 25

**BAB III METODOLOGI PENELITIAN** ................................................................. 27

3.1 Model Pengembangan Sistem .................................................................... 27

3.1.1 Metode Waterfall ............................................................................... 27

3.2 Teknik Pengumpulan Data ........................................................................ 30

3.2.1 Observasi ............................................................................................... 30

3.2.2 Studi Literatur ........................................................................................ 30

3.2.3 Wawancara ............................................................................................ 30

3.3 Kebutuhan Sistem ........................................................................................ 31

3.3.1 Kebutuhan Fungsional .............................................................................. 31

3.3.2 Kebutuhan Non-Fungsional ................................................................... 32

3.4 Perancangan Sistem ....................................................................................... 33

3.4.1 Context Diagram ................................................................................. 33

3.4.2 Data Flow Diagram (DFD) Level 1 ....................................................... 34

3.4.3 Data Flow Diagram (DFD) Level 2 ....................................................... 36

3.4.4 Entity Relationship Diagram (ERD) ...................................................... 37

3.5 Spesifikasi Teknologi ................................................................................... 39

3.5.1 Spesifikasi Perangkat Keras ................................................................. 39

3.5.2 Spesifikasi Perangkat Lunak ................................................................. 40

3.5.3 Spesifikasi Software Development ....................................................... 41

**BAB IV ANALISA DAN PERANCANGAN** ........................................................... 42

4.1 Analisis Sistem Berjalan ............................................................................. 42

4.1.1 Sistem Antrian Manual yang Ada ......................................................... 42

4.1.2 Permasalahan Sistem Manual ............................................................... 43

4.2 Analisis Sistem Usulan ................................................................................. 44

4.2.1 Kebutuhan Sistem Usulan ..................................................................... 44

4.2.2 Fitur-fitur Sistem Usulan ....................................................................... 45

4.3 Desain Sistem Informasi ................................................................................ 46

4.3.1 Desain Context Diagram ......................................................................... 46

4.3.2 Desain DFD Level 1 ............................................................................... 48

4.3.3 Desain DFD Level 2 ............................................................................... 50

4.3.4 Desain ERD (Entity Relationship Diagram) ......................................... 52

4.4 Desain Basis Data .......................................................................................... 54

4.4.1 Struktur Tabel Antrian .......................................................................... 54

4.4.2 Struktur Tabel Pengguna ........................................................................ 55

4.4.3 Struktur Tabel Pengaturan .................................................................. 56

4.4.4 Struktur Tabel Riwayat Panggilan ......................................................... 57

4.5 Desain Antarmuka (Interface) ...................................................................... 58

4.5.1 Desain Halaman Utama (Landing Page) .................................................. 58

4.5.2 Desain Halaman Ambil Antrian ........................................................... 59

4.5.3 Desain Halaman Display Antrian ......................................................... 60

4.5.4 Desain Halaman Dashboard Petugas ..................................................... 61

4.5.5 Desain Halaman Login Petugas ............................................................ 62

4.6 Desain Arsitektur Sistem ............................................................................. 63

4.6.1 Arsitektur Client-Server ........................................................................ 63

4.6.2 Arsitektur MVC (Model-View-Controller) ............................................. 64

**BAB V IMPLEMENTASI DAN PENGUJIAN** ......................................................... 66

5.1 Lingkungan Implementasi .............................................................................. 66

5.1.1 Spesifikasi Server ................................................................................. 66

5.1.2 Spesifikasi Client .................................................................................. 66

5.2 Implementasi Sistem .................................................................................... 67

5.2.1 Struktur Direktori Project ...................................................................... 67

5.2.2 Implementasi Database ......................................................................... 68

5.2.3 Implementasi Controller ........................................................................... 70

5.2.4 Implementasi Model ................................................................................. 72

5.2.5 Implementasi View .................................................................................... 74

5.3 Pengujian Sistem ........................................................................................... 76

5.3.1 Pengujian Fungsional ............................................................................. 76

5.3.2 Pengujian Usability (SUS - System Usability Scale) ............................. 80

5.3.3 Pengujian Compatibility .......................................................................... 82

5.3.4 Pengujian Responsive Design ............................................................... 83

5.4 Hasil Implementasi ...................................................................................... 84

5.4.1 Halaman Pengambilan Nomor Antrian ................................................. 84

5.4.2 Halaman Display Antrian ........................................................................ 85

5.4.3 Halaman Dashboard Petugas ................................................................. 86

5.4.4 Screenshot Sistem ................................................................................. 87

**BAB VI KESIMPULAN DAN SARAN** ................................................................. 89

6.1 Kesimpulan .................................................................................................... 89

6.2 Saran ........................................................................................................... 90

**DAFTAR PUSTAKA** ............................................................................................ 92

**LAMPIRAN** ........................................................................................................... 95

---

# DAFTAR GAMBAR

| Gambar | Judul | Halaman |
|--------|-------|---------|
| Gambar 1.1 | Alur Pengajuan Judul Tugas Akhir | 13 |
| Gambar 1.2 | Alur Pelaksanaan Proses Bimbingan | 14 |
| Gambar 2.1 | Kerangka Pemikiran | 25 |
| Gambar 2.2 | Siklus Hidup Pengembangan Sistem Waterfall | 28 |
| Gambar 3.1 | Context Diagram Sistem Antrian Digital SKCK | 33 |
| Gambar 3.2 | DFD Level 1 Sistem Antrian Digital SKCK | 34 |
| Gambar 3.3 | DFD Level 2 Proses Pendaftaran Antrian (1.0) | 36 |
| Gambar 3.4 | DFD Level 2 Proses Pemanggilan Antrian (3.0) | 36 |
| Gambar 3.5 | ERD Sistem Antrian Digital SKCK | 37 |
| Gambar 3.6 | ERD dengan Notasi Crow's Foot | 38 |
| Gambar 4.1 | Desain Halaman Utama (Landing Page) | 58 |
| Gambar 4.2 | Desain Halaman Ambil Antrian | 59 |
| Gambar 4.3 | Desain Halaman Display Antrian | 60 |
| Gambar 4.4 | Desain Halaman Dashboard Petugas | 61 |
| Gambar 4.5 | Desain Halaman Login Petugas | 62 |
| Gambar 4.6 | Arsitektur Client-Server | 63 |
| Gambar 4.7 | Arsitektur MVC CodeIgniter | 64 |
| Gambar 5.1 | Struktur Direktori Project | 67 |
| Gambar 5.2 | Screenshot Halaman Ambil Antrian | [Tempat Screenshot] |
| Gambar 5.3 | Screenshot Halaman Display Antrian | [Tempat Screenshot] |
| Gambar 5.4 | Screenshot Halaman Dashboard Petugas | [Tempat Screenshot] |
| Gambar 5.5 | Screenshot Halaman Login | [Tempat Screenshot] |

---

# DAFTAR TABEL

| Tabel | Judul | Halaman |
|-------|-------|---------|
| Tabel 2.1 | Komponen Sistem Informasi | 14 |
| Tabel 2.2 | Persyaratan Pengurusan SKCK | 16 |
| Tabel 2.3 | Notasi Simbol ERD | 20 |
| Tabel 2.4 | Notasi Simbol DFD | 21 |
| Tabel 3.1 | Perbandingan Metode Pengembangan Sistem | 28 |
| Tabel 3.2 | Kebutuhan Fungsional Sistem | 31 |
| Tabel 3.3 | Kebutuhan Non-Fungsional Sistem | 32 |
| Tabel 3.4 | Kamus Data - Tabel Antrian | 37 |
| Tabel 3.5 | Kamus Data - Tabel Pengguna | 38 |
| Tabel 3.6 | Spesifikasi Perangkat Keras | 39 |
| Tabel 3.7 | Spesifikasi Perangkat Lunak | 40 |
| Tabel 4.1 | Struktur Tabel Antrian | 54 |
| Tabel 4.2 | Struktur Tabel Pengguna | 55 |
| Tabel 4.3 | Struktur Tabel Pengaturan | 56 |
| Tabel 4.4 | Struktur Tabel Riwayat Panggilan | 57 |
| Tabel 5.1 | Spesifikasi Server | 66 |
| Tabel 5.2 | Spesifikasi Client | 66 |
| Tabel 5.3 | Hasil Pengujian Fungsional - Modul Antrian | 76 |
| Tabel 5.4 | Hasil Pengujian Fungsional - Modul Petugas | 77 |
| Tabel 5.5 | Hasil Pengujian Fungsional - Modul Display | 78 |
| Tabel 5.6 | Hasil Pengujian Fungsional - Modul Validasi | 79 |
| Tabel 5.7 | Hasil Pengujian Usability SUS | 80 |
| Tabel 5.8 | Hasil Pengujian Compatibility | 82 |
| Tabel 5.9 | Hasil Pengujian Responsive Design | 83 |

---

# DAFTAR LAMPIRAN

| Lampiran | Judul |
|----------|-------|
| Lampiran A | Kode Sumber Lengkap |
| Lampiran B | Kuesioner Pengujian Usability |
| Lampiran C | Screenshot Sistem Lengkap |
| Lampiran D | Database SQL |
| Lampiran E | Survei Kebutuhan Pengguna |
| Lampiran F | Jurnal Referensi |

---
