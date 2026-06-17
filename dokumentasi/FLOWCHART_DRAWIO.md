# FLOWCHART UNTUK DRAW.IO

Dokumen ini berisi kode/diagram yang dapat di-import ke Draw.io untuk membuat diagram-diagram sistem.

---

## 1. FLOWCHART ALUR PENGAJUAN JUDUL TUGAS AKHIR

```
[Import ke Draw.io menggunakan format:]

Start: Mahasiswa Membayar Uang Bimbingan
    |
    v
[Process] Penentuan Dosen Pembimbing oleh Prodi
    |
    v
[Process] Mahasiswa Mencari Topik dan Konsultasi ke Pembimbing 1
    |
    v
[Process] Mengisi Form Pengajuan Judul via Google Form
    |
    v
[Decision] Verifikasi oleh Ka. Prodi
    |
    |--[NO]--> [Process] Revisi Judul --> Kembali ke Form
    |
    v [YES]
[Process] Judul ACC oleh Pembimbing 1
    |
    v
[Process] Penandatanganan Surat Tugas oleh Ka. Prodi
    |
    v
[End] Proses Pengajuan Judul Selesai
```

**Cara import ke Draw.io:**
1. Buka https://app.diagrams.net/
2. File > Import From > Text
3. Pilih format "Flowchart"
4. Copy paste kode di atas

---

## 2. DIAGRAM ALUR WATERFALL (BENTUK VERTIKAL)

```
+-----------------+
|  REQUIREMENTS   | <---- BAB III (Analisis Kebutuhan)
|    ANALYSIS     |
+--------+--------+
         |
         v
+--------+--------+
|     DESIGN      | <---- BAB IV (Perancangan Sistem)
|    SISTEM       |
+--------+--------+
         |
         v
+--------+--------+
| IMPLEMENTATION  | <---- BAB V (Implementasi Kode)
|    CODING       |
+--------+--------+
         |
         v
+--------+--------+
|    TESTING      | <---- BAB V (Pengujian Sistem)
|   PENGUJIAN     |
+--------+--------+
         |
         v
+--------+--------+
|   DEPLOYMENT    | <---- BAB VI (Dokumentasi & Deployment)
|   MAINTENANCE   |
+-----------------+
```

---

## 3. CONTEXT DIAGRAM (DIAGRAM KONTEKS)

```
[Draw.io XML Format - Copy dan paste ke Draw.io]

<mxGraphModel>
  <root>
    <mxCell id="0" />
    <mxCell id="1" parent="0" />
    
    <!-- External Entity: Pemohon -->
    <mxCell id="2" value="PEMOHON SKCK&#xa;(Masyarakat)" style="shape=extEntity;whiteSpace=wrap;html=1;fillColor=#dae8fc;strokeColor=#6c8ebf;" vertex="1" parent="1">
      <mxGeometry x="40" y="200" width="120" height="80" as="geometry" />
    </mxCell>
    
    <!-- External Entity: Petugas -->
    <mxCell id="3" value="PETUGAS&#xa;(Polisi)" style="shape=extEntity;whiteSpace=wrap;html=1;fillColor=#d5e8d4;strokeColor=#82b366;" vertex="1" parent="1">
      <mxGeometry x="600" y="200" width="120" height="80" as="geometry" />
    </mxCell>
    
    <!-- External Entity: Database -->
    <mxCell id="4" value="DATABASE&#xa;MySQL" style="shape=cylinder3;whiteSpace=wrap;html=1;fillColor=#fff2cc;strokeColor=#d6b656;" vertex="1" parent="1">
      <mxGeometry x="350" y="400" width="100" height="80" as="geometry" />
    </mxCell>
    
    <!-- External Entity: Display -->
    <mxCell id="5" value="DISPLAY TV&#xa;(Monitor)" style="shape=display;whiteSpace=wrap;html=1;fillColor=#f8cecc;strokeColor=#b85450;" vertex="1" parent="1">
      <mxGeometry x="350" y="40" width="100" height="60" as="geometry" />
    </mxCell>
    
    <!-- Process: Sistem Antrian -->
    <mxCell id="6" value="SISTEM ANTRIAN&#xa;DIGITAL SKCK" style="shape=ellipse;whiteSpace=wrap;html=1;fillColor=#e1d5e7;strokeColor=#9673a6;fontStyle=1;fontSize=14;" vertex="1" parent="1">
      <mxGeometry x="280" y="180" width="200" height="120" as="geometry" />
    </mxCell>
    
    <!-- Data Flows -->
    <mxCell id="7" value="1. Data Pemohon&#xa;(NIK, Nama, Alamat)" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;entryX=0;entryY=0.5;entryDx=0;entryDy=0;" edge="1" parent="1" source="2" target="6">
      <mxGeometry relative="1" as="geometry" />
    </mxCell>
    
    <mxCell id="8" value="2. Nomor Antrian" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;entryX=0;entryY=0.5;entryDx=0;entryDy=0;" edge="1" parent="1" source="6" target="2">
      <mxGeometry relative="1" as="geometry" />
    </mxCell>
    
    <mxCell id="9" value="3. Login & Panggil" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;entryX=1;entryY=0.5;entryDx=0;entryDy=0;" edge="1" parent="1" source="3" target="6">
      <mxGeometry relative="1" as="geometry" />
    </mxCell>
    
    <mxCell id="10" value="4. Status & Riwayat" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;entryX=1;entryY=0.5;entryDx=0;entryDy=0;" edge="1" parent="1" source="6" target="3">
      <mxGeometry relative="1" as="geometry" />
    </mxCell>
    
    <mxCell id="11" value="5. Simpan Data" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;" edge="1" parent="1" source="6" target="4">
      <mxGeometry relative="1" as="geometry" />
    </mxCell>
    
    <mxCell id="12" value="6. Ambil Data" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;" edge="1" parent="1" source="4" target="6">
      <mxGeometry relative="1" as="geometry" />
    </mxCell>
    
    <mxCell id="13" value="7. Update Display" style="edgeStyle=orthogonalEdgeStyle;rounded=0;orthogonalLoop=1;jettySize=auto;html=1;" edge="1" parent="1" source="6" target="5">
      <mxGeometry relative="1" as="geometry" />
    </mxCell>
    
  </root>
</mxGraphModel>
```

---

## 4. DFD LEVEL 1

```
[Entity]
PEMOHON --> [Process 1.0: PENDAFTARAN ANTRIAN] --> [Process 2.0: PENOMORAN ANTRIAN]
                                                                           |
                                                                           v
PETUGAS --> [Process 3.0: PEMANGGILAN ANTRIAN] <--------------------- [D1: DATABASE ANTRIAN]
                |                                    (Read/Write)
                v
         [Process 4.0: DISPLAY INFORMASI]
                |
                v
         [D2: DISPLAY TV]

PETUGAS --> [Process 5.0: LAPORAN STATISTIK] --> LAPORAN
                |
                v
         [D1: DATABASE ANTRIAN]
```

---

## 5. DFD LEVEL 2 - PROSES PENDAFTARAN ANTRIAN (1.0)

```
[PEMOHON] 
    |
    | Data Pemohon (NIK, Nama, Alamat, Telepon, Keperluan)
    v
[Process 1.1: VALIDASI INPUT DATA]
    |
    | Valid?
    |
    |--[NO]--> [Tampilkan Error Validasi] --> [Kembali ke Form]
    |
    v [YES]
[Process 1.2: CEK DUPLIKASI NIK]
    |
    | Sudah ada?
    |
    |--[YES]--> [Tampilkan Peringatan Duplikat] --> [Selesai]
    |
    v [NO]
[Process 1.3: SIMPAN DATA SEMENTARA]
    |
    v
[Kirim ke Proses Penomoran]
    |
    v
[D1: DATABASE ANTRIAN]
```

---

## 6. DFD LEVEL 2 - PROSES PEMANGGILAN ANTRIAN (3.0)

```
[PETUGAS]
    |
    | Login + Panggil
    v
[Process 3.1: VALIDASI HAK AKSES]
    |
    | Valid?
    |
    |--[NO]--> [Redirect ke Login]
    |
    v [YES]
[Process 3.2: UPDATE STATUS ANTRIAN]
    |
    | Status Update
    v
[D1: DATABASE ANTRIAN (Update Record)]
    |
    | Trigger
    v
[Process 3.3: TRIGGER NOTIFIKASI]
    |
    | Display + Suara
    v
[DISPLAY TV + SPEAKER]
```

---

## 7. ERD - ENTITY RELATIONSHIP DIAGRAM

```
+------------------+              +------------------+
|    PENGATURAN    |              |     PENGGUNA     |
|------------------|              |------------------|
| PK id            |              | PK id            |
| nama_instansi    |              | username (UQ)    |
| alamat_instansi  |              | password         |
| jumlah_loket     |              | nama_lengkap     |
| jam_buka         |              | level            |
| jam_tutup        |              | loket            |
| prefix_antrian   |              | status           |
| updated_at       |              | created_at       |
+------------------+              +------------------+
                                         |
                                         | 1
                                         |
                                         | M
    +------------------+                 |
    | RIWAYAT_PANGGILAN|<----------------+
    |------------------|                 |
    | PK id            |                 |
    | FK antrian_id    | M               | 1
    | no_antrian       |                 |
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

RELASI:
- PENGGUNA 1 ---- M ANTRIAN (One-to-Many)
- ANTRIAN 1 ---- M RIWAYAT_PANGGILAN (One-to-Many)
- PENGGUNA 1 ---- M RIWAYAT_PANGGILAN (One-to-Many)
```

---

## 8. USE CASE DIAGRAM

```
        +------------------+
        |   <<System>>     |
        | SISTEM ANTRIAN   |
        |   DIGITAL SKCK   |
        +------------------+
                /      \
               /        \
              /          \
      +------+            +------+
      |PEMOHON|            |PETUGAS|
      +------+            +------+
         |                    |
    _____|_____          _____|_____
   /    |     \        /    |     \
  /     |      \      /     |      \
Ambil  Cek     Cetak Login Panggil Laporan
Antrian Status  QR           Antrian
```

**Use Cases:**
1. **Pemohon:**
   - Ambil Nomor Antrian
   - Cek Status Antrian
   - Cetak Nomor Antrian (dengan QR Code)

2. **Petugas:**
   - Login Sistem
   - Panggil Antrian
   - Update Status Antrian
   - Lihat Laporan
   - Kelola Pengaturan (Admin)

---

## 9. ARSITEKTUR MVC CODEIGNITER

```
+---------------------+
|       USER          |
|  (Browser Request)  |
+----------+----------+
           |
           v
+----------+----------+
|    CONTROLLER       |
| (Logic & Routing)   |
+----------+----------+
           |
    _______|_______
   /               \
   v                 v
+------+          +------+
|MODEL |          | VIEW |
|Data  |          | UI   |
|Logic |          |HTML  |
+------+          +------+
   |                 |
   v                 v
+----------+   +----------+
| DATABASE |   |  OUTPUT  |
|  MySQL   |   |(Browser) |
+----------+   +----------+
```

---

## 10. SEQUENCE DIAGRAM - PROSES AMBIL ANTRIAN

```
PEMOHON -> VIEW: Input Data (NIK, Nama, Alamat)
VIEW -> CONTROLLER: Submit Form
CONTROLLER -> MODEL: Validasi Data
MODEL -> CONTROLLER: Data Valid
CONTROLLER -> MODEL: Cek Duplikasi NIK
MODEL -> DATABASE: Query Cek NIK Hari Ini
DATABASE -> MODEL: Result (Belum Ada)
MODEL -> CONTROLLER: NIK Belum Terdaftar
CONTROLLER -> MODEL: Generate Nomor Antrian
MODEL -> DATABASE: Insert Data + Generate No
DATABASE -> MODEL: Success
MODEL -> CONTROLLER: Return No Antrian
CONTROLLER -> VIEW: Redirect ke Halaman Cetak
VIEW -> PEMOHON: Tampilkan Nomor Antrian + QR
```

---

## 11. SEQUENCE DIAGRAM - PROSES PANGGIL ANTRIAN

```
PETUGAS -> VIEW: Klik "Panggil Antrian"
VIEW -> CONTROLLER: Request Panggil
CONTROLLER -> MODEL: Get Antrian Menunggu
MODEL -> DATABASE: Query First In Queue
DATABASE -> MODEL: Return Data Antrian
MODEL -> CONTROLLER: Data Antrian
CONTROLLER -> MODEL: Update Status (dipanggil)
MODEL -> DATABASE: Update Record
DATABASE -> MODEL: Success
CONTROLLER -> MODEL: Insert Riwayat Panggilan
MODEL -> DATABASE: Insert Log
CONTROLLER -> VIEW: Return Success + Audio Trigger
VIEW -> DISPLAY: Update Display + Play Sound
VIEW -> PETUGAS: Tampilkan Antrian Terpanggil
```

---

## 12. ALUR PENELITIAN (RESEARCH FLOW)

```
START
 |
 v
[Identifikasi Masalah]
 |
 v
[Studi Literatur]
 |
 v
[Analisis Kebutuhan]
 |
 v
[Pengumpulan Data]
 |--------->[Observasi]
 |--------->[Wawancara]
 |--------->[Studi Dokumen]
 |
 v
[Perancangan Sistem]
 |--------->[Context Diagram]
 |--------->[DFD]
 |--------->[ERD]
 |--------->[Desain Interface]
 |
 v
[Implementasi Sistem]
 |--------->[Database]
 |--------->[Coding]
 |--------->[Testing]
 |
 v
[Pengujian Sistem]
 |--------->[Pengujian Fungsional]
 |--------->[Pengujian Usability]
 |--------->[Pengujian Compatibility]
 |
 v
[Evaluasi Hasil]
 |
 v
[Kesimpulan & Saran]
 |
 v
END
```

---

## 13. STATE DIAGRAM - STATUS ANTRIAN

```
+-----------+       +-----------+       +-----------+
|  MENUNGGU | ----> | DIPANGGIL | ----> |  SELESAI  |
+-----------+       +-----------+       +-----------+
      |                   |
      |                   |
      v                   v
 +---------+         +---------+
 |  BATAL  |         |  BATAL  |
 +---------+         +---------+

Transitions:
- menunggu -> dipanggil (Petugas memanggil)
- dipanggil -> selesai (Pelayanan selesai)
- menunggu -> batal (Pemohon membatalkan)
- dipanggil -> batal (Pemohon tidak hadir)
```

---

## CARA MENGGUNAKAN DI DRAW.IO:

1. Buka https://app.diagrams.net/ atau aplikasi Draw.io desktop
2. Pilih "Create New Diagram"
3. Pilih template yang sesuai (Flowchart, UML, ER, dll)
4. Atau gunakan "Advanced > PlantUML" untuk text-based diagram
5. Copy paste kode diagram ke editor
6. Klik "Insert" atau "Apply"
7. Sesuaikan layout dan styling sesuai kebutuhan

**Tips:**
- Gunakan warna konsisten untuk setiap jenis komponen
- Tambahkan label yang jelas pada setiap alur data
- Sesuaikan ukuran font agar mudah dibaca
- Gunakan grid untuk perataan yang rapi
