# Dokumentasi Fitur Baru Sistem Antrian SKCK

**Update:** April 2026  
**Versi:** 2.0

---

## Ringkasan Fitur Baru

Sistem Antrian Digital SKCK telah dikembangkan dengan fitur-fitur baru yang meningkatkan fungsionalitas dan kemudahan penggunaan.

---

## 1. Modul Admin (Backend Management)

### 1.1 Dashboard Admin
**URL:** `http://localhost/antrian-skck/admin/dashboard`

Fitur:
- **Statistik Real-time:** Total antrian, menunggu, selesai, rata-rata waktu pelayanan
- **Grafik Mingguan:** Chart.js menampilkan tren 7 hari terakhir
- **Quick Actions:** Shortcut ke menu penting
- **Antrian Terbaru:** Daftar 10 antrian menunggu terbaru

### 1.2 Manajemen Pengguna
**URL:** `http://localhost/antrian-skck/admin/pengguna`

Fitur:
- **CRUD Pengguna:** Create, Read, Update, Delete pengguna
- **Level Akses:** Admin dan Petugas
- **Assign Loket:** Penentuan loket untuk petugas
- **Status Akun:** Aktif/Nonaktif
- **Validasi:** Cek duplikasi username

### 1.3 Pengaturan Sistem
**URL:** `http://localhost/antrian-skck/admin/pengaturan`

Fitur:
- **Nama Instansi:** Customizable nama Polres/Polsek
- **Prefix Antrian:** Format nomor antrian (A, SKCK, dll)
- **Jumlah Loket:** Konfigurasi 1-10 loket
- **Jam Operasional:** Setting jam buka dan tutup
- **Alamat Instansi:** Informasi alamat lengkap

### 1.4 Laporan & Export
**URL:** `http://localhost/antrian-skck/admin/laporan`

Fitur:
- **Filter Tanggal:** Rentang tanggal custom
- **Statistik Harian:** Total per status per hari
- **Efisiensi Chart:** Progress bar persentase penyelesaian
- **Export Excel:** Download data lengkap ke format .xls

---

## 2. QR Code Integration

### 2.1 Cetak dengan QR Code
**File:** `application/views/antrian/cetak_qr.php`

Fitur:
- **QR Code Generator:** Library QRCode.js
- **Data Terenkripsi:** JSON dengan nomor antrian, nama, URL cek status
- **Scanable:** Dapat discan dengan kamera smartphone

### 2.2 Cek Status via QR
**URL:** `http://localhost/antrian-skck/antrian/cek_status/{no_antrian}`

Fitur:
- **Real-time Status:** Menunggu/Dipanggil/Selesai/Batal
- **Timeline Visual:** Progress dari daftar → dipanggil → selesai
- **Detail Antrian:** Informasi lengkap pemohon
- **Mobile Friendly:** Tampilan responsive untuk HP

---

## 3. REST API (Mobile Integration)

### 3.1 Endpoint API
**Base URL:** `http://localhost/antrian-skck/api/`

| Endpoint | Method | Deskripsi |
|----------|--------|-----------|
| `/api/` | GET | Info API dan daftar endpoint |
| `/api/info` | GET | Informasi sistem |
| `/api/antrian/now` | GET | Antrian saat ini (menunggu, dipanggil, selesai) |
| `/api/antrian/status/{no}` | GET | Cek status antrian |
| `/api/antrian/ambil` | POST | Ambil nomor antrian baru |
| `/api/statistik/harian` | GET | Statistik harian |

### 3.2 Contoh Request/Response

**GET /api/info**
```json
{
  "status": "success",
  "data": {
    "nama_instansi": "Polres Simalungun",
    "alamat": "Jl. Sudirman No. 1",
    "jam_operasional": "08:00:00 - 15:00:00",
    "tanggal": "2026-04-24",
    "jam": "14:30:00"
  }
}
```

**POST /api/antrian/ambil**
```json
// Request Body
{
  "nik": "1234567890123456",
  "nama": "Ahmad Sudirman",
  "alamat": "Jl. Merdeka No. 1",
  "telepon": "081234567890",
  "keperluan": "Baru"
}

// Response
{
  "status": "success",
  "message": "Antrian berhasil dibuat",
  "data": {
    "no_antrian": "A24015",
    "nik": "1234567890123456",
    "nama": "Ahmad Sudirman",
    "tanggal": "2026-04-24",
    "status": "menunggu",
    "qr_url": "http://localhost/antrian-skck/antrian/cek_status/A24015"
  }
}
```

---

## 4. Peningkatan Model

### 4.1 Antrian_model.php
Tambahan method:
- `get_laporan_range($awal, $akhir)` - Laporan rentang tanggal
- `get_laporan_detil($awal, $akhir)` - Data detail untuk export
- Update `get_statistik_harian()` - Tambah field 'batal'

### 4.2 Pengaturan_model.php (Baru)
Method:
- `get()` - Ambil pengaturan sistem
- `update($data)` - Simpan perubahan
- `get_jumlah_loket()` - Jumlah loket aktif
- `get_prefix_antrian()` - Prefix nomor antrian

---

## 5. Akses Menu Baru

### 5.1 Menu Admin di Sidebar Petugas
Admin yang login akan melihat menu tambahan:
```
[Icon] Menu Admin
```
Link ke: `admin/dashboard`

### 5.2 Navigasi Admin
Sidebar khusus admin:
- Dashboard
- Pengguna (Manajemen)
- Pengaturan (Konfigurasi)
- Laporan (Statistik & Export)

---

## 6. Teknologi Tambahan

### 6.1 Library yang Digunakan
| Library | Fungsi |
|---------|--------|
| Chart.js | Grafik statistik dashboard |
| QRCode.js | Generate QR Code |
| Bootstrap 5 | UI responsive |
| Font Awesome | Icons |

### 6.2 Security Update
- **CSRF Protection:** Form menggunakan CSRF token
- **Session Management:** Autentikasi level-based
- **Password Hashing:** MD5 (dev) → bcrypt (production ready)
- **Input Validation:** Form validation CI3

---

## 7. Struktur File Baru

```
application/
├── controllers/
│   ├── Admin.php (NEW)
│   └── Api.php (NEW)
├── models/
│   └── Pengaturan_model.php (NEW)
└── views/
    └── admin/
        ├── dashboard.php (NEW)
        ├── pengguna.php (NEW)
        ├── form_pengguna.php (NEW)
        ├── form_pengguna_edit.php (NEW)
        ├── pengaturan.php (NEW)
        ├── laporan.php (NEW)
        └── export_excel.php (NEW)
    └── antrian/
        ├── cetak_qr.php (NEW)
        └── cek_status.php (NEW)
```

---

## 8. Database Update

### 8.1 Tabel pengaturan
```sql
CREATE TABLE `pengaturan` (
  `id` int(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nama_instansi` varchar(100) DEFAULT 'Polres/Polsek',
  `alamat_instansi` text,
  `jumlah_loket` int(2) DEFAULT 3,
  `jam_buka` time DEFAULT '08:00:00',
  `jam_tutup` time DEFAULT '15:00:00',
  `prefix_antrian` varchar(5) DEFAULT 'A',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 8.2 Update tabel antrian
Tambahan field tracking:
- `petugas_id` - ID petugas yang melayani
- `waktu_daftar` - Timestamp pendaftaran
- `waktu_panggil` - Waktu dipanggil
- `waktu_selesai` - Waktu selesai

---

## 9. Panduan Penggunaan Fitur Baru

### 9.1 Untuk Admin
1. Login dengan akun admin (`admin/admin123`)
2. Klik "Menu Admin" di sidebar
3. Akses:
   - Dashboard: Monitor statistik real-time
   - Pengguna: Tambah/edit petugas
   - Pengaturan: Konfigurasi sistem
   - Laporan: Export data harian/mingguan

### 9.2 Untuk Petugas
1. Login dengan akun petugas (`petugas1/petugas123`)
2. Dashboard petugas tetap sama
3. Admin yang login akan lihat menu tambahan

### 9.3 Untuk Pemohon
1. Ambil nomor antrian seperti biasa
2. Simpan/screenshot nomor + QR code
3. Scan QR untuk cek status real-time
4. Atau akses: `http://localhost/antrian-skck/antrian/cek_status`

---

## 10. Rencana Pengembangan Berikutnya

Fitur yang dapat ditambahkan di versi berikutnya:
- [ ] SMS/WhatsApp Gateway notification
- [ ] Booking online dengan jadwal
- [ ] Aplikasi Android/iOS native
- [ ] Thermal printer integration
- [ ] CCTV snapshot saat panggilan
- [ ] Voice recognition untuk pemanggilan

---

*Dokumen ini adalah update dari dokumentasi sistem antrian SKCK*  
*Mahasiswa: Livia Indriani (NIM: 23010015)*  
*AMIK Polibisnis - Teknik Komputer*
