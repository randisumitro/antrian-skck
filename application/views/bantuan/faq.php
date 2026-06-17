<?php $this->load->view('templates/header'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo site_url('bantuan'); ?>">Bantuan</a></li>
                <li class="breadcrumb-item active">FAQ</li>
            </ol>
        </nav>

        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h4 class="mb-0"><i class="fas fa-comments me-2"></i>FAQ - Pertanyaan Umum</h4>
            </div>
            <div class="card-body p-4">
                
                <h5 class="mb-3 text-primary"><i class="fas fa-user me-2"></i>Untuk Pemohon</h5>
                <div class="accordion mb-4" id="faqPemohon">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#f1">
                                Berapa biaya pembuatan SKCK?
                            </button>
                        </h2>
                        <div id="f1" class="accordion-collapse collapse show" data-bs-parent="#faqPemohon">
                            <div class="accordion-body">
                                Biaya pembuatan SKCK sesuai ketentuan PNBP adalah <strong>Rp 30.000,-</strong> untuk semua jenis pengurusan (Baru, Perpanjang, Hilang).
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f2">
                                Berapa lama proses pembuatan SKCK?
                            </button>
                        </h2>
                        <div id="f2" class="accordion-collapse collapse" data-bs-parent="#faqPemohon">
                            <div class="accordion-body">
                                Proses pembuatan SKCK memakan waktu sekitar <strong>15-30 menit</strong> per pemohon, tergantung pada antrian yang ada dan kelengkapan dokumen.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f3">
                                Apakah boleh mengambil antrian untuk orang lain?
                            </button>
                        </h2>
                        <div id="f3" class="accordion-collapse collapse" data-bs-parent="#faqPemohon">
                            <div class="accordion-body">
                                Setiap pemohon harus mengambil antrian dengan NIK masing-masing. Sistem tidak mengizinkan satu NIK mengambil lebih dari satu antrian per hari.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f4">
                                Apa yang terjadi jika nomor antrian saya terlewat?
                            </button>
                        </h2>
                        <div id="f4" class="accordion-collapse collapse" data-bs-parent="#faqPemohon">
                            <div class="accordion-body">
                                Jika nomor antrian terlewat, Anda dapat menghubungi petugas loket. Namun, Anda mungkin perlu mengambil nomor antrian baru tergantung kebijakan instansi.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f5">
                                Berapa lama SKCK berlaku?
                            </button>
                        </h2>
                        <div id="f5" class="accordion-collapse collapse" data-bs-parent="#faqPemohon">
                            <div class="accordion-body">
                                SKCK berlaku selama <strong>6 bulan</strong> sejak tanggal diterbitkan. Setelah itu perlu diperpanjang jika masih diperlukan.
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="mb-3 text-success"><i class="fas fa-desktop me-2"></i>Untuk Sistem Antrian</h5>
                <div class="accordion mb-4" id="faqSistem">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fs1">
                                Apakah bisa cek status antrian via HP?
                            </button>
                        </h2>
                        <div id="fs1" class="accordion-collapse collapse" data-bs-parent="#faqSistem">
                            <div class="accordion-body">
                                Ya, Anda bisa mengecek status antrian melalui HP dengan:<br>
                                1. Scan QR Code pada nomor antrian Anda<br>
                                2. Akses halaman <code><?php echo site_url('antrian/cek_status'); ?></code><br>
                                3. Masukkan nomor antrian Anda
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fs2">
                                Bagaimana jika sistem tidak bisa diakses?
                            </button>
                        </h2>
                        <div id="fs2" class="accordion-collapse collapse" data-bs-parent="#faqSistem">
                            <div class="accordion-body">
                                Jika sistem tidak bisa diakses:<br>
                                1. Pastikan koneksi internet stabil<br>
                                2. Coba refresh halaman (F5)<br>
                                3. Bersihkan cache browser<br>
                                4. Hubungi petugas untuk bantuan teknis
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fs3">
                                Apakah data saya aman?
                            </button>
                        </h2>
                        <div id="fs3" class="accordion-collapse collapse" data-bs-parent="#faqSistem">
                            <div class="accordion-body">
                                Ya, data Anda aman. Sistem menggunakan proteksi:<br>
                                - Enkripsi password<br>
                                - Validasi input data<br>
                                - Session authentication<br>
                                - Akses terbatas hanya petugas berwenang
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="mb-3 text-warning"><i class="fas fa-clock me-2"></i>Operasional</h5>
                <div class="accordion mb-4" id="faqOperasional">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fo1">
                                Kapan jam operasional pelayanan SKCK?
                            </button>
                        </h2>
                        <div id="fo1" class="accordion-collapse collapse" data-bs-parent="#faqOperasional">
                            <div class="accordion-body">
                                Pelayanan SKCK buka pada:<br>
                                <strong>Hari:</strong> Senin - Jumat<br>
                                <strong>Jam:</strong> 08.00 - 15.00 WIB<br>
                                <strong>Istirahat:</strong> 12.00 - 13.00 WIB<br>
                                <span class="text-danger">Tutup pada hari Sabtu, Minggu, dan hari libur nasional</span>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fo2">
                                Kapan waktu terbaik untuk mengambil antrian?
                            </button>
                        </h2>
                        <div id="fo2" class="accordion-collapse collapse" data-bs-parent="#faqOperasional">
                            <div class="accordion-body">
                                Waktu terbaik mengambil antrian:<br>
                                - <strong>Pagi:</strong> 08.00 - 09.00 (antrian masih sepi)<br>
                                - <strong>Hindari:</strong> 10.00 - 11.00 (jam sibuk/peak hours)<br>
                                - <strong>Alternatif:</strong> 13.00 - 14.00 (setelah istirahat)
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-light border text-center mt-4">
                    <i class="fas fa-info-circle me-2 text-info"></i>
                    Masih ada pertanyaan? Hubungi kami di:<br>
                    <strong>Telepon:</strong> (0622) 123456 | <strong>Email:</strong> info@polres.go.id
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="<?php echo site_url('bantuan'); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
