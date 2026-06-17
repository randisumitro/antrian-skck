# BAB VI
# KESIMPULAN DAN SARAN

## 6.1 Kesimpulan

Berdasarkan hasil penelitian, pengembangan, dan pengujian sistem antrian digital pelayanan SKCK berbasis web menggunakan PHP framework CodeIgniter, dapat diambil kesimpulan sebagai berikut:

1. **Sistem Berhasil Dikembangkan:** Sistem antrian digital pelayanan SKCK telah berhasil dibangun menggunakan PHP 8.x dengan framework CodeIgniter 3.1.13 dan database MySQL/MariaDB. Sistem mencakup semua fitur yang direncanakan meliputi pengambilan nomor antrian, manajemen antrian oleh petugas, display informasi real-time, notifikasi suara, dan laporan statistik.

2. **Arsitektur MVC Terimplementasi dengan Baik:** Implementasi arsitektur Model-View-Controller (MVC) berhasil memisahkan logika bisnis (Model), presentasi (View), dan kontrol alur (Controller) sehingga kode menjadi terstruktur, mudah dikelola, dan mudah dikembangkan lebih lanjut.

3. **Validasi Data Berfungsi Optimal:** Fitur validasi NIK 16 digit dan pencegahan duplikasi antrian per hari berjalan dengan baik. Sistem dapat mencegah pemohon mengambil nomor antrian lebih dari satu kali dalam sehari dengan NIK yang sama.

4. **Display Real-time Berjalan Lancar:** Fitur display antrian dengan auto-refresh setiap 3 detik berfungsi dengan baik. Informasi nomor antrian yang sedang dipanggil dan daftar antrian menunggu ditampilkan secara real-time pada monitor/TV.

5. **Notifikasi Suara Terintegrasi:** Sistem pemanggilan antrian dengan notifikasi suara berhasil diimplementasikan menggunakan audio HTML5 yang dipicu saat petugas memanggil antrian, meningkatkan kenyamanan pemohon.

6. **Pengujian Fungsional 100% Pass:** Hasil pengujian black box testing menunjukkan 100% skenario pengujian berhasil dilewati. Semua fitur sistem berfungsi sesuai dengan requirement yang telah ditentukan.

7. **Usability Sangat Baik:** Hasil pengujian menggunakan System Usability Scale (SUS) menunjukkan skor 87.5 yang termasuk dalam kategori "Excellent" (Grade A). Ini menunjukkan bahwa sistem mudah digunakan dan user-friendly.

8. **Kompatibilitas Cross-Platform Terjamin:** Sistem berhasil diuji pada berbagai browser modern (Chrome, Firefox, Edge) dan perangkat (desktop, tablet, mobile) dengan hasil yang memuaskan. Desain responsif memastikan tampilan optimal di berbagai ukuran layar.

9. **Laporan Otomatis Tersedia:** Sistem dapat menghasilkan laporan statistik harian secara otomatis dengan data akurat tentang jumlah antrian, status pelayanan, dan estimasi waktu tunggu rata-rata.

10. **Solusi Efektif untuk Pelayanan Publik:** Sistem antrian digital yang dikembangkan dapat menjadi solusi efektif untuk mengatasi permasalahan sistem antrian manual di loket pelayanan SKCK, meningkatkan efisiensi, transparansi, dan kepuasan masyarakat.

## 6.2 Saran

Berdasarkan hasil penelitian dan implementasi, peneliti memberikan saran sebagai berikut:

### 6.2.1 Saran untuk Pengembangan Sistem

1. **Integrasi dengan Database Kepolisian:** Sistem dapat dikembangkan lebih lanjut dengan mengintegrasikan verifikasi data NIK secara real-time dengan database Dukcapil atau sistem kepolisian untuk validasi lebih akurat.

2. **Mobile Application:** Pengembangan aplikasi mobile (Android/iOS) sebagai alternatif pengambilan nomor antrian dari jarak jauh sehingga pemohon tidak perlu datang langsung ke loket untuk mengambil nomor.

3. **SMS/WhatsApp Notification:** Penambahan fitur notifikasi melalui SMS atau WhatsApp untuk memberitahu pemohon ketika antrian mereka akan segera dipanggil, mengurangi waktu tunggu fisik di lokasi.

4. **Multi-Loket Support:** Pengembangan sistem untuk mendukung multi-loket dengan pemilihan loket otomatis berdasarkan keperluan (SKCK Baru, Perpanjang, Penggantian) atau berdasarkan beban kerja petugas.

5. **Online Appointment System:** Penambahan fitur booking janji temu online sehingga pemohon dapat memilih waktu kunjungan dan mengurangi antrian saat jam sibuk.

6. **QR Code Scanner:** Integrasi QR Code scanner pada loket petugas untuk mempermudah verifikasi dan update status antrian secara cepat.

7. **Dashboard Analytics Advanced:** Pengembangan dashboard analytics yang lebih advanced dengan grafik tren harian/mingguan/bulanan, prediksi waktu puncak, dan rekomendasi alokasi sumber daya.

8. **API Integration:** Pengembangan REST API untuk integrasi dengan sistem lain seperti aplikasi SUPERAPPS Presisi Polri atau sistem pelayanan terpadu.

### 6.2.2 Saran untuk Instansi Kepolisian

1. **Pilot Implementation:** Disarankan untuk melakukan pilot implementation di satu loket pelayanan terlebih dahulu untuk mengevaluasi efektivitas sistem sebelum diimplementasikan di seluruh unit.

2. **Training Petugas:** Memberikan pelatihan yang memadai kepada petugas pelayanan untuk mengoperasikan sistem dengan baik dan menangani troubleshooting sederhana.

3. **Socialization:** Melakukan sosialisasi kepada masyarakat tentang penggunaan sistem antrian digital melalui media sosial, brosur, dan petugas informasi.

4. **Backup System:** Menyediakan sistem backup atau prosedur manual contingency plan jika terjadi gangguan teknis pada sistem digital.

5. **Feedback Mechanism:** Menambahkan mekanisme feedback dari masyarakat untuk terus meningkatkan kualitas sistem dan pelayanan.

6. **Maintenance Schedule:** Menetapkan jadwal maintenance rutin untuk memastikan sistem tetap optimal dan aman dari serangan cyber.

### 6.2.3 Saran untuk Penelitian Selanjutnya

1. **Comparative Study:** Melakukan penelitian komparatif antara sistem antrian digital dengan sistem manual untuk mengukur peningkatan efisiensi secara kuantitatif.

2. **User Satisfaction Survey:** Melakukan survei kepuasan pengguna yang lebih luas dengan sampel yang representatif untuk mendapatkan insight lebih mendalam.

3. **Performance Testing:** Melakukan pengujian performa (load testing, stress testing) dengan jumlah pengguna yang tinggi untuk menilai scalability sistem.

4. **Security Testing:** Melakukan pengujian keamanan (penetration testing) untuk mengidentifikasi potensi kerentanan sistem dan meningkatkan keamanan data.

5. **Integration Research:** Meneliti kemungkinan integrasi dengan teknologi emerging seperti Internet of Things (IoT), Artificial Intelligence untuk prediksi antrian, atau Blockchain untuk verifikasi data.

6. **Cost-Benefit Analysis:** Melakukan analisis cost-benefit untuk mengukur return on investment (ROI) dari implementasi sistem antrian digital.

## 6.3 Penutup

Sistem antrian digital pelayanan SKCK berbasis web yang telah dikembangkan dalam penelitian ini merupakan langkah awal menuju modernisasi pelayanan publik di sektor kepolisian. Dengan mengadopsi teknologi informasi dan komunikasi, diharapkan pelayanan SKCK dapat menjadi lebih efisien, transparan, dan berkualitas.

Implementasi sistem ini tidak hanya memberikan manfaat langsung dalam hal pengelolaan antrian, tetapi juga menciptakan data digital yang dapat digunakan untuk analisis dan perbaikan pelayanan di masa mendatang. Dengan adanya data statistik yang akurat, manajemen dapat mengambil keputusan yang lebih baik terkait alokasi sumber daya dan peningkatan kualitas pelayanan.

Peneliti berharap sistem ini dapat menjadi referensi dan inspirasi untuk pengembangan sistem serupa di bidang pelayanan publik lainnya. Terus menerus inovasi dan adaptasi teknologi merupakan kunci untuk memenuhi ekspektasi masyarakat terhadap pelayanan publik yang berkualitas di era digital.

Akhir kata, peneliti menyadari bahwa sistem ini masih memiliki banyak ruang untuk pengembangan dan perbaikan. Masukan dan kritik yang membangun sangat diharapkan untuk menyempurnakan sistem ini agar dapat memberikan kontribusi nyata bagi peningkatan kualitas pelayanan publik di Indonesia.
