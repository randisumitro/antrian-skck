# Entity Relationship Diagram (ERD) Sistem Antrian Digital SKCK

**Tugas Akhir:** Rancang Bangun Sistem Antrian Digital Pelayanan SKCK Berbasis Web  
**Mahasiswa:** Livia Indriani (NIM: 23010015)  
**Prodi:** Teknik Komputer - AMIK Polibisnis  
**Tahun Akademik:** 2025/2026

---

## 1. Deskripsi ERD

Entity Relationship Diagram (ERD) adalah diagram yang menggambarkan hubungan antara entitas-entitas data dalam sistem. ERD digunakan untuk merepresentasikan struktur database secara visual.

---

## 2. Entity Relationship Diagram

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
+----------------+       | loket (FK)     |       | updated_at     |
                         | tanggal        |       +----------------+
                         | waktu_daftar   |              | 1
                         | waktu_panggil  |              |
                         | waktu_selesai  |              | M
                         | petugas_id(FK) |--------------+
                         +----------------+       
                                  | 1
                                  |
                                  | 1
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

---

## 3. Deskripsi Entitas

### 3.1 Tabel: antrian
Tabel utama yang menyimpan data antrian harian.

| Atribut | Tipe Data | Constraint | Deskripsi |
|---------|-----------|------------|-----------|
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

### 3.2 Tabel: pengguna
Tabel untuk menyimpan data petugas dan administrator sistem.

| Atribut | Tipe Data | Constraint | Deskripsi |
|---------|-----------|------------|-----------|
| id | INT(11) UNSIGNED | PK, AUTO_INCREMENT | ID unik pengguna |
| username | VARCHAR(50) | NOT NULL, UNIQUE | Username untuk login |
| password | VARCHAR(255) | NOT NULL | Password (MD5 hash) |
| nama_lengkap | VARCHAR(100) | NOT NULL | Nama lengkap petugas |
| level | ENUM | DEFAULT 'petugas' | Level akses (admin/petugas) |
| loket | INT(2) | NULL | Nomor loket (untuk petugas) |
| status | ENUM | DEFAULT 'aktif' | Status akun (aktif/nonaktif) |
| created_at | TIMESTAMP | DEFAULT CURRENT_TIMESTAMP | Waktu pembuatan akun |
| updated_at | TIMESTAMP | NULL ON UPDATE | Waktu update terakhir |

### 3.3 Tabel: pengaturan
Tabel konfigurasi sistem antrian.

| Atribut | Tipe Data | Constraint | Deskripsi |
|---------|-----------|------------|-----------|
| id | INT(11) UNSIGNED | PK, AUTO_INCREMENT | ID pengaturan |
| nama_instansi | VARCHAR(100) | DEFAULT 'Polres' | Nama instansi |
| alamat_instansi | TEXT | NULL | Alamat lengkap instansi |
| jumlah_loket | INT(2) | DEFAULT 3 | Jumlah loket pelayanan |
| jam_buka | TIME | DEFAULT '08:00' | Jam buka pelayanan |
| jam_tutup | TIME | DEFAULT '15:00' | Jam tutup pelayanan |
| prefix_antrian | VARCHAR(5) | DEFAULT 'A' | Prefix nomor antrian |
| updated_at | TIMESTAMP | AUTO UPDATE | Waktu update terakhir |

### 3.4 Tabel: riwayat_panggilan
Tabel log untuk mencatat setiap pemanggilan antrian.

| Atribut | Tipe Data | Constraint | Deskripsi |
|---------|-----------|------------|-----------|
| id | INT(11) UNSIGNED | PK, AUTO_INCREMENT | ID unik |
| antrian_id | INT(11) UNSIGNED | NOT NULL, FK | Referensi ke tabel antrian |
| no_antrian | VARCHAR(10) | NOT NULL | Nomor antrian |
| loket | INT(2) | NOT NULL | Loket pemanggilan |
| petugas_id | INT(11) UNSIGNED | NOT NULL, FK | ID petugas yang memanggil |
| waktu_panggil | DATETIME | DEFAULT CURRENT_TIMESTAMP | Waktu pemanggilan |

---

## 4. Relasi Antar Entitas

### 4.1 Relasi Tabel antrian - pengguna
- **Jenis Relasi:** Many-to-One (M:1)
- **Relasi:** antrian.petugas_id -> pengguna.id
- **Deskripsi:** Banyak antrian dapat dilayani oleh satu petugas
- **Kardinalitas:** 
  - Satu petugas dapat melayani banyak antrian (1:M)
  - Satu antrian dilayani oleh satu petugas (1:1 pada satu waktu)

### 4.2 Relasi Tabel antrian - riwayat_panggilan
- **Jenis Relasi:** One-to-Many (1:M)
- **Relasi:** riwayat_panggilan.antrian_id -> antrian.id
- **Deskripsi:** Satu antrian dapat dipanggil beberapa kali (jika diperlukan)

### 4.3 Relasi Tabel pengguna - riwayat_panggilan
- **Jenis Relasi:** One-to-Many (1:M)
- **Relasi:** riwayat_panggilan.petugas_id -> pengguna.id
- **Deskripsi:** Satu petugas dapat melakukan banyak pemanggilan

---

## 5. Diagram ERD dengan Cardinalitas (Crow's Foot Notation)

```
    +------------------+          +------------------+
    |    PENGATURAN    |          |     PENGGUNA     |
    |------------------|          |------------------|
    | PK id            |          | PK id            |
    | nama_instansi    |          | username (UQ)    |
    | alamat_instansi  |          | password         |
    | jumlah_loket     |          | nama_lengkap     |
    | jam_buka         |          | level            |
    | jam_tutup        |          | loket            |
    | prefix_antrian   |          | status           |
    +------------------+          +------------------+
                                         |
                                         | 1
                                         |
                                         | M
    +------------------+                 |
    | RIWAYAT_PANGGILAN|<----------------+
    |------------------|                 |
    | PK id            |                 |
    | FK antrian_id    |-----------------+
    | no_antrian       | M               | 1
    | loket            |                 |
    | FK petugas_id    |                 |
    | waktu_panggil    |                 |
    +------------------+                 |
           | 1                          |
           |                            |
           | 1                          |
           v                            v
    +--------------------------------------------------+
    |                   ANTRIAN                        |
    |--------------------------------------------------|
    | PK id                                            |
    | no_antrian                                       |
    | nik                                              |
    | nama                                             |
    | alamat                                           |
    | telepon                                          |
    | keperluan (Baru/Perpanjang/Hilang)              |
    | status (menunggu/dipanggil/selesai/batal)      |
    | loket -> PENGGUNA.loket                          |
    | tanggal                                          |
    | waktu_daftar                                     |
    | waktu_panggil                                    |
    | waktu_selesai                                    |
    | petugas_id -> PENGGUNA.id                        |
    +--------------------------------------------------+
```

---

## 6. Keterangan Simbol

| Simbol | Nama | Keterangan |
|--------|------|------------|
| PK | Primary Key | Kunci utama, identitas unik |
| FK | Foreign Key | Kunci asing, referensi ke tabel lain |
| UQ | Unique | Nilai harus unik |
| 1 | One | Satu |
| M atau N | Many | Banyak |
| O | Optional | Relasi opsional (0..1) |
| \| | One Required | Relasi wajib (1..1) |

---

## 7. Alur Pembuatan Database

```sql
-- 1. Buat Database
CREATE DATABASE antrian_skck;
USE antrian_skck;

-- 2. Buat Tabel pengguna (referensi utama)
CREATE TABLE pengguna (...);

-- 3. Buat Tabel pengaturan
CREATE TABLE pengaturan (...);

-- 4. Buat Tabel antrian (ada FK ke pengguna)
CREATE TABLE antrian (...);

-- 5. Buat Tabel riwayat_panggilan (ada FK ke antrian dan pengguna)
CREATE TABLE riwayat_panggilan (...);

-- 6. Insert Data Default
INSERT INTO pengguna (...);
INSERT INTO pengaturan (...);
```

---

## 8. Normalisasi Database

### 8.1 Bentuk Normal Pertama (1NF)
- Semua tabel memiliki primary key
- Semua atribut bersifat atomic (tidak terpisah)
- Tidak ada grup berulang

### 8.2 Bentuk Normal Kedua (2NF)
- Sudah memenuhi 1NF
- Semua atribut non-key bergantung penuh pada primary key
- Tidak ada partial dependency

### 8.3 Bentuk Normal Ketiga (3NF)
- Sudah memenuhi 2NF
- Tidak ada transitive dependency
- Semua atribut non-key hanya bergantung pada primary key

---

*ERD ini dirancang menggunakan notasi Crow's Foot dan mengikuti standar normalisasi database relasional*
