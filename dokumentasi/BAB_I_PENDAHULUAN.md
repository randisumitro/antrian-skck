# BAB I
# PENDAHULUAN

## 1.1 Latar Belakang Masalah

Pelayanan publik merupakan salah satu indikator penting dalam penilaian kinerja pemerintah dan instansi pemerintah. Dalam era digitalisasi saat ini, masyarakat mengharapkan pelayanan yang efisien, transparan, dan mudah diakses. Salah satu jenis pelayanan yang sering digunakan oleh masyarakat adalah pengurusan Surat Keterangan Catatan Kepolisian (SKCK).

Surat Keterangan Catatan Kepolisian (SKCK) adalah dokumen resmi yang diterbitkan oleh Kepolisian Republik Indonesia yang menyatakan bahwa pemohon memiliki atau tidak memiliki catatan kriminal. SKCK merupakan persyaratan wajib untuk berbagai keperluan seperti melamar pekerjaan, melanjutkan studi, mengurus perizinan, dan keperluan administratif lainnya. Berdasarkan data dari Kepolisian Republik Indonesia, jumlah pemohon SKCK terus meningkat setiap tahunnya, mencapai lebih dari 10 juta pemohon per tahun di seluruh Indonesia [4].

Dalam proses pengurusan SKCK, masyarakat sering menghadapi berbagai kendala terkait sistem antrian. Berdasarkan hasil observasi yang dilakukan peneliti, sistem antrian manual yang masih digunakan di banyak kantor polisi menimbulkan beberapa permasalahan:

1. **Penumpukan pemohon** yang mengakibatkan antrian panjang dan ruang tunggu yang padat. Hal ini tidak hanya menyebabkan ketidaknyamanan tetapi juga berpotensi menimbulkan konflik antar pemohon.

2. **Ketidakpastian waktu pelayanan** karena pemohon tidak mengetahui estimasi kapan antrian mereka akan dipanggil. Hal ini mengakibatkan pemohon harus menunggu dalam kondisi tidak menentu.

3. **Potensi konflik antar pemohon** akibat adu cepat dalam mengambil antrian atau saling mendahului. Sistem manual sering kali tidak dapat mencatat dengan akurat urutan kedatangan pemohon.

4. **Kurangnya informasi real-time** mengenai status antrian. Pemohon tidak dapat memantau perkembangan antrian tanpa berada di lokasi fisik.

Berdasarkan Peraturan Kapolri Nomor 6 Tahun 2023 tentang Penyelenggaraan Pelayanan Publik di Bidang Kepolisian, instansi kepolisian diwajibkan untuk menyelenggarakan pelayanan publik yang berkualitas, cepat, transparan, dan akuntabel [5]. Reformasi birokrasi di sektor kepolisian menuntut adanya modernisasi sistem pelayanan publik, termasuk dalam hal pengelolaan antrian.

Sistem antrian digital berbasis web menawarkan solusi yang dapat mengatasi permasalahan tersebut. Dengan sistem ini, pemohon dapat mengambil nomor antrian secara mandiri melalui terminal atau perangkat yang tersedia, memantau status antrian secara real-time melalui display monitor, dan mendapatkan informasi estimasi waktu pelayanan. Selain itu, petugas dapat mengelola antrian dengan lebih terstruktur dan tercatat dengan baik dalam sistem.

Teknologi web yang berkembang pesat memungkinkan pengembangan sistem antrian yang dapat diakses dari berbagai perangkat. Framework CodeIgniter, yang merupakan framework PHP populer, menyediakan fondasi yang kuat untuk membangun aplikasi web dengan arsitektur MVC (Model-View-Controller) yang terstruktur. Kombinasi CodeIgniter dengan database MySQL/MariaDB dapat menghasilkan sistem yang handal dan mudah dikelola.

Penelitian ini dilakukan untuk merancang dan membangun sistem antrian digital pelayanan SKCK berbasis web yang dapat meningkatkan efisiensi dan kualitas pelayanan publik. Sistem ini diharapkan dapat menjadi solusi alternatif bagi instansi kepolisian dalam menyelenggarakan pelayanan yang lebih baik kepada masyarakat.

## 1.2 Identifikasi Masalah

Berdasarkan latar belakang yang telah diuraikan, dapat diidentifikasi beberapa masalah yang menjadi fokus penelitian ini:

1. **Sistem antrian manual yang kurang efisien** masih digunakan di banyak loket pelayanan SKCK, menyebabkan antrian panjang dan waktu tunggu yang lama.

2. **Tidak adanya sistem informasi real-time** tentang status antrian membuat pemohon tidak dapat memperkirakan waktu pelayanan dengan akurat.

3. **Belum adanya sistem pencatatan digital** untuk data pemohon dan riwayat pelayanan, sehingga proses rekapitulasi dilakukan secara manual.

4. **Kurangnya transparansi** dalam proses antrian menyebabkan ketidakpuasan masyarakat terhadap pelayanan publik.

5. **Potensi human error** dalam sistem manual dapat menyebabkan ketidakakuratan data dan kekeliruan dalam urutan pelayanan.

6. **Tidak adanya sistem notifikasi** untuk memanggil pemohon ke loket pelayanan secara otomatis.

7. **Belum adanya laporan otomatis** untuk evaluasi kinerja pelayanan harian.

## 1.3 Batasan Masalah

Agar penelitian ini tetap fokus dan terarah, maka ditetapkan batasan masalah sebagai berikut:

1. **Sistem dibangun menggunakan PHP dengan framework CodeIgniter 3** sebagai platform pengembangan utama.

2. **Database yang digunakan adalah MySQL/MariaDB** untuk penyimpanan data sistem.

3. **Sistem mencakup fitur utama:**
   - Pengambilan nomor antrian oleh pemohon
   - Pemanggilan antrian oleh petugas dengan notifikasi suara
   - Display antrian real-time untuk monitor/TV
   - Laporan statistik harian sederhana
   - Sistem autentikasi untuk petugas

4. **Sistem tidak mencakup:**
   - Integrasi dengan database kepolisian nasional atau sistem SUPERAPPS Presisi Polri
   - Pembayaran online (hanya mencatat keperluan SKCK)
   - Verifikasi data kepolisian secara online
   - Pengiriman dokumen SKCK via kurir

5. **Pengujian sistem dilakukan secara fungsional dan usability**, tidak mencakup pengujian performa dengan beban pengguna yang tinggi (load testing).

6. **Lingkup implementasi** dilakukan dalam lingkungan lokal (localhost) sebagai prototipe sistem.

7. **Sistem dikembangkan untuk satu loket pelayanan utama** dengan kemungkinan ekspansi ke multi-loket di pengembangan selanjutnya.

## 1.4 Rumusan Masalah

Berdasarkan latar belakang dan identifikasi masalah di atas, rumusan masalah dalam penelitian ini adalah:

1. **Bagaimana merancang sistem antrian digital yang dapat menggantikan sistem antrian manual di loket pelayanan SKCK?**

2. **Bagaimana mengimplementasikan sistem antrian berbasis web menggunakan framework CodeIgniter dan database MySQL?**

3. **Bagaimana menguji efektivitas sistem antrian digital yang telah dibangun dalam meningkatkan efisiensi pelayanan?**

## 1.5 Tujuan Penelitian

Tujuan yang ingin dicapai dalam penelitian ini adalah:

1. **Merancang sistem antrian digital pelayanan SKCK** yang efisien, user-friendly, dan sesuai dengan kebutuhan pengguna.

2. **Mengimplementasikan sistem antrian berbasis web** menggunakan PHP framework CodeIgniter 3 dengan database MySQL/MariaDB.

3. **Melakukan pengujian fungsional dan usability** terhadap sistem yang telah dibangun untuk mengukur efektivitasnya.

4. **Menghasilkan dokumentasi sistem** yang lengkap sebagai panduan implementasi dan pengembangan lebih lanjut.

## 1.6 Manfaat Penelitian

### 1.6.1 Manfaat Teoritis

1. **Memberikan kontribusi teori** dalam pengembangan sistem informasi berbasis web khususnya di bidang pelayanan publik.

2. **Menjadi referensi** untuk penelitian serupa di bidang sistem antrian digital dan e-government.

3. **Mengaplikasikan konsep sistem informasi** seperti DFD, ERD, dan perancangan sistem dalam kasus nyata pelayanan publik.

4. **Mengimplementasikan metode Waterfall** dalam pengembangan perangkat lunak untuk sistem informasi.

### 1.6.2 Manfaat Praktis

**Bagi Pemohon SKCK:**
- Mempermudah proses pengambilan nomor antrian secara mandiri
- Dapat memantau status antrian secara real-time
- Mendapatkan informasi estimasi waktu pelayanan
- Meningkatkan kenyamanan dalam menunggu pelayanan

**Bagi Petugas Pelayanan:**
- Mempermudah pengelolaan antrian dengan sistem digital
- Mencatat data pemohon secara otomatis dan terstruktur
- Mendapatkan laporan harian untuk evaluasi kinerja
- Mengurangi beban kerja administratif manual

**Bagi Instansi Kepolisian:**
- Meningkatkan kualitas pelayanan publik
- Membangun citra positif instansi yang modern dan profesional
- Mendapatkan data statistik untuk perencanaan pelayanan
- Mengurangi potensi konflik antar pemohon

**Bagi Peneliti:**
- Mendapatkan pengalaman praktis dalam pengembangan sistem informasi
- Menerapkan ilmu yang diperoleh selama perkuliahan
- Berkontribusi dalam pengembangan teknologi di sektor publik

## 1.7 Sistematika Penulisan

Penulisan laporan tugas akhir ini disusun secara sistematis dengan urutan sebagai berikut:

**BAB I PENDAHULUAN**
Bab ini berisi latar belakang masalah yang mendasari penelitian, identifikasi masalah, batasan masalah, rumusan masalah, tujuan penelitian, manfaat penelitian, dan sistematika penulisan.

**BAB II TINJAUAN PUSTAKA**
Bab ini berisi landasan teori yang digunakan dalam penelitian, meliputi sistem informasi, SKCK, sistem antrian, basis data, framework CodeIgniter, tinjauan penelitian terdahulu, dan kerangka pemikiran.

**BAB III METODOLOGI PENELITIAN**
Bab ini berisi model pengembangan sistem (Waterfall), teknik pengumpulan data, kebutuhan sistem (fungsional dan non-fungsional), perancangan sistem (Context Diagram, DFD, ERD), dan spesifikasi teknologi.

**BAB IV ANALISA DAN PERANCANGAN**
Bab ini berisi analisis sistem berjalan, analisis sistem usulan, desain sistem informasi lengkap, desain basis data, desain antarmuka, dan desain arsitektur sistem.

**BAB V IMPLEMENTASI DAN PENGUJIAN**
Bab ini berisi lingkungan implementasi, implementasi sistem lengkap (database, controller, model, view), pengujian sistem (fungsional, usability, compatibility, responsive), dan hasil implementasi.

**BAB VI KESIMPULAN DAN SARAN**
Bab ini berisi kesimpulan dari hasil penelitian dan saran untuk pengembangan sistem lebih lanjut.

**DAFTAR PUSTAKA**
Berisi daftar referensi yang digunakan dalam penelitian dengan format IEEE.

**LAMPIRAN**
Berisi lampiran-lampiran pendukung seperti kode sumber, kuesioner, screenshot, dan dokumen lainnya.
