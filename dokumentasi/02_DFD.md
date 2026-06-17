# Data Flow Diagram (DFD) Sistem Antrian Digital SKCK

**Tugas Akhir:** Rancang Bangun Sistem Antrian Digital Pelayanan SKCK Berbasis Web  
**Mahasiswa:** Livia Indriani (NIM: 23010015)  
**Dosen Pembimbing:** Masri Wahyuni, M.Kom & Hanafi Asnan, M.Pd

---

## DFD Level 0 (Diagram Konteks)

Sama dengan Context Diagram yang menjelaskan sistem sebagai satu kesatuan proses.

---

## DFD Level 1 (Proses Utama)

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

---

## Deskripsi Proses DFD Level 1

### Proses 1.0 - Pendaftaran Antrian
- **Input:** Data pemohon (NIK, nama, alamat, telepon, keperluan)
- **Proses:** Validasi input, cek duplikasi NIK per hari
- **Output:** Data pemohon tervalidasi

### Proses 2.0 - Penomoran Antrian
- **Input:** Data pemohon tervalidasi
- **Proses:** Generate nomor antrian (Format: A + Tanggal + Urut)
- **Output:** Nomor antrian unik

### Proses 3.0 - Pemanggilan Antrian
- **Input:** Perintah panggil dari petugas
- **Proses:** Update status antrian, assign loket
- **Output:** Status antrian terupdate

### Proses 4.0 - Display Informasi Antrian
- **Input:** Data antrian terbaru
- **Proses:** Format tampilan untuk display TV
- **Output:** Tampilan antrian real-time

### Proses 5.0 - Laporan Statistik
- **Input:** Data antrian harian
- **Proses:** Agregasi data, hitung statistik
- **Output:** Laporan pelayanan harian

---

## DFD Level 2 (Dekomposisi Proses)

### 2.1 DFD Level 2 - Proses Pendaftaran Antrian (1.0)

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

### 2.2 DFD Level 2 - Proses Pemanggilan Antrian (3.0)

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

---

## Kamus Data (Data Dictionary)

### Data Store: D1 - Database Antrian
| Field | Type | Deskripsi |
|-------|------|-----------|
| id | INT (PK) | ID unik antrian |
| no_antrian | VARCHAR(10) | Nomor antrian (A01001) |
| nik | VARCHAR(16) | Nomor Induk Kependudukan |
| nama | VARCHAR(100) | Nama pemohon |
| alamat | TEXT | Alamat lengkap |
| telepon | VARCHAR(15) | No HP |
| keperluan | ENUM | Baru/Perpanjang/Hilang |
| status | ENUM | menunggu/dipanggil/selesai/batal |
| loket | INT | Nomor loket pelayanan |
| tanggal | DATE | Tanggal antrian |
| waktu_daftar | TIMESTAMP | Waktu pendaftaran |
| waktu_panggil | DATETIME | Waktu dipanggil |
| waktu_selesai | DATETIME | Waktu selesai |

### Data Store: D2 - Database Pengguna
| Field | Type | Deskripsi |
|-------|------|-----------|
| id | INT (PK) | ID unik pengguna |
| username | VARCHAR(50) | Username login |
| password | VARCHAR(255) | Password (MD5) |
| nama_lengkap | VARCHAR(100) | Nama petugas |
| level | ENUM | admin/petugas |
| loket | INT | Nomor loket (jika petugas) |
| status | ENUM | aktif/nonaktif |

---

## Alur Data Lengkap

### Skenario: Pengambilan Nomor Antrian Baru

```
1. Pemohon mengakses halaman antrian
2. Input: NIK, Nama, Alamat, Telepon, Keperluan
3. Proses 1.1: Validasi format data
4. Proses 1.2: Cek NIK belum mengambil antrian hari ini
5. Proses 1.3: Simpan data pemohon
6. Proses 2.0: Generate nomor antrian (A + DD + 3 digit urut)
7. Output: Tampilkan nomor antrian ke pemohon
8. Proses 4.0: Update display antrian
9. Data: Simpan ke Database Antrian (D1)
```

### Skenario: Petugas Memanggil Antrian

```
1. Petugas login ke sistem
2. Proses 3.1: Validasi username/password
3. Tampilkan daftar antrian menunggu
4. Petugas klik "Panggil"
5. Proses 3.2: Update status antrian jadi "dipanggil"
6. Assign nomor loket ke antrian
7. Proses 3.3: Trigger notifikasi suara + display
8. Data: Update record di Database Antrian (D1)
9. Output: Nomor antrian muncul di display TV
```

---

## Spesifikasi Proses Detail

| No | Nama Proses | Input | Output | Logika Proses |
|----|-------------|-------|--------|---------------|
| 1.0 | Pendaftaran Antrian | Data pemohon | Data valid/tidak | Validasi NIK 16 digit, nama tidak kosong |
| 2.0 | Penomoran Antrian | Data valid | Nomor antrian | Prefix + Tanggal + Counter harian |
| 3.0 | Pemanggilan Antrian | Perintah panggil | Status update | FIFO (First In First Out) |
| 4.0 | Display Informasi | Data antrian | Tampilan TV | Auto-refresh setiap 3 detik |
| 5.0 | Laporan Statistik | Data harian | Grafik/tabel | Count by status, rata-rata waktu |

---

*Dokumentasi DFD ini mengikuti standar DFD Gane-Sarson*
