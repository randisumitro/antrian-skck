# Context Diagram Sistem Antrian Digital SKCK

**Tugas Akhir:** Rancang Bangun Sistem Antrian Digital Pelayanan SKCK Berbasis Web  
**Mahasiswa:** Livia Indriani (NIM: 23010015)  
**Prodi:** Teknik Komputer - AMIK Polibisnis  
**Dosen Pembimbing I:** Masri Wahyuni, M.Kom  
**Dosen Pembimbing II:** Hanafi Asnan, M.Pd

---

## 1. Definisi Context Diagram

Context Diagram (Diagram Konteks) merupakan diagram tingkat tertinggi dalam Data Flow Diagram (DFD) yang menggambarkan seluruh sistem sebagai satu proses tunggal dan menunjukkan interaksi antara sistem dengan entitas-entitas eksternal (external entities).

---

## 2. Context Diagram Sistem Antrian SKCK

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
|  - Keperluan      |       |                                       |       |                   |
|                   |       |  Output:                              |       |  Output:          |
|  Output:          |       |  - Nomor Antrian                      |       |  - Status Pelayanan|
|  - Nomor Antrian  |       |  - Display Antrian                    |       |  - Riwayat        |
|  - Estimasi Waktu |       |  - Laporan Statistik                  |       |                   |
|                   |       |                                       |       |                   |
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

---

## 3. Deskripsi Entitas Eksternal

### 3.1 Pemohon SKCK (Masyarakat)
- **Peran:** Pengguna sistem yang mengambil nomor antrian
- **Input ke Sistem:**
  - Nomor Induk Kependudukan (NIK)
  - Nama lengkap
  - Alamat lengkap
  - Nomor telepon/HP
  - Keperluan (Baru/Perpanjang/Hilang)
- **Output dari Sistem:**
  - Nomor antrian digital
  - Estimasi waktu pelayanan
  - Informasi persyaratan

### 3.2 Petugas (Polisi/Petugas Loket)
- **Peran:** Operator sistem yang memproses pelayanan SKCK
- **Input ke Sistem:**
  - Login credentials (username/password)
  - Perintah panggil antrian
  - Update status pelayanan
- **Output dari Sistem:**
  - Daftar antrian menunggu
  - Status antrian saat ini
  - Riwayat pelayanan harian

### 3.3 Display TV/Monitor
- **Peran:** Output visual untuk menampilkan informasi antrian
- **Data yang ditampilkan:**
  - Nomor antrian yang sedang dipanggil
  - Nomor loket pelayanan
  - Daftar antrian menunggu
  - Informasi instansi

### 3.4 Database MySQL
- **Peran:** Penyimpanan data sistem
- **Data yang disimpan:**
  - Data antrian harian
  - Data pengguna (petugas)
  - Riwayat pelayanan
  - Pengaturan sistem

---

## 4. Alur Data Utama

### 4.1 Alur Pengambilan Nomor Antrian
```
Pemohon -> Input Data -> Sistem -> Generate Nomor -> Cetak/Display -> Pemohon
```

### 4.2 Alur Pelayanan oleh Petugas
```
Petugas -> Login -> Lihat Antrian -> Panggil Nomor -> Proses SKCK -> Update Status
```

### 4.3 Alur Display Antrian
```
Sistem -> Update Display -> Monitor TV -> Informasi ke Pemohon
```

---

## 5. Batasan Sistem (System Boundary)

Sistem Antrian Digital SKCK mencakup:
- **Proses Utama:**
  - Pendaftaran nomor antrian
  - Manajemen antrian (panggil, selesai, batal)
  - Display informasi antrian
  - Laporan statistik harian

- **Tidak Mencakup:**
  - Proses verifikasi data kepolisian
  - Pembayaran online (hanya pencatatan)
  - Pengiriman SKCK via kurir
  - Integrasi dengan sistem SUPERAPPS Presisi Polri (stand-alone)

---

## 6. Karakteristik Sistem

| Aspek | Deskripsi |
|-------|-----------|
| **Platform** | Web-based (PHP/CodeIgniter) |
| **Database** | MySQL/MariaDB |
| **Arsitektur** | Client-Server |
| **Akses** | Multi-device (Desktop, Tablet, Mobile) |
| **Real-time** | Auto-refresh display antrian |

---

*Dokumen ini merupakan bagian dari Tugas Akhir Teknik Komputer AMIK Polibisnis*
