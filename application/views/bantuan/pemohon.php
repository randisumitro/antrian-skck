<?php $this->load->view('templates/header'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo site_url('bantuan'); ?>">Bantuan</a></li>
                <li class="breadcrumb-item active">Panduan Pemohon</li>
            </ol>
        </nav>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-users me-2"></i>Panduan Pemohon SKCK</h4>
            </div>
            <div class="card-body p-4">
                
                <h5 class="mb-3"><i class="fas fa-list-ol me-2 text-primary"></i>Langkah-langkah Mengambil Antrian</h5>
                <div class="accordion mb-4" id="accordionPemohon">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#step1">
                                <strong>1. Persiapkan Dokumen</strong>
                            </button>
                        </h2>
                        <div id="step1" class="accordion-collapse collapse show" data-bs-parent="#accordionPemohon">
                            <div class="accordion-body">
                                <ul>
                                    <li>Fotokopi KTP (1 lembar)</li>
                                    <li>Fotokopi KK (1 lembar)</li>
                                    <li>Pas foto 3x4 cm latar belakang merah (2 lembar)</li>
                                    <li>SKCK lama (untuk perpanjangan/penggantian)</li>
                                    <li>Uang tunai Rp 30.000,- (biaya PNBP)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step2">
                                <strong>2. Isi Formulir Online</strong>
                            </button>
                        </h2>
                        <div id="step2" class="accordion-collapse collapse" data-bs-parent="#accordionPemohon">
                            <div class="accordion-body">
                                <ol>
                                    <li>Kunjungi halaman antrian: <code><?php echo site_url('antrian'); ?></code></li>
                                    <li>Masukkan NIK (16 digit)</li>
                                    <li>Masukkan nama lengkap sesuai KTP</li>
                                    <li>Masukkan alamat lengkap</li>
                                    <li>Masukkan nomor telepon/HP (opsional)</li>
                                    <li>Pilih keperluan: Baru/Perpanjang/Hilang</li>
                                    <li>Klik tombol "Ambil Nomor Antrian"</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step3">
                                <strong>3. Simpan Nomor Antrian</strong>
                            </button>
                        </h2>
                        <div id="step3" class="accordion-collapse collapse" data-bs-parent="#accordionPemohon">
                            <div class="accordion-body">
                                <ul>
                                    <li>Cetak nomor antrian (opsional)</li>
                                    <li>Screenshot tampilan nomor antrian</li>
                                    <li>Scan QR Code untuk cek status</li>
                                    <li>Catat nomor antrian Anda</li>
                                </ul>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>Format nomor: A + Tanggal + Nomor Urut (contoh: A24015)
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step4">
                                <strong>4. Tunggu Panggilan</strong>
                            </button>
                        </h2>
                        <div id="step4" class="accordion-collapse collapse" data-bs-parent="#accordionPemohon">
                            <div class="accordion-body">
                                <ul>
                                    <li>Duduk di ruang tunggu yang tersedia</li>
                                    <li>Perhatikan display monitor untuk panggilan</li>
                                    <li>Dengarkan suara panggilan</li>
                                    <li>Atau scan QR Code secara berkala untuk cek status</li>
                                </ul>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Estimasi waktu tunggu: 15-30 menit per pemohon
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#step5">
                                <strong>5. Proses di Loket</strong>
                            </button>
                        </h2>
                        <div id="step5" class="accordion-collapse collapse" data-bs-parent="#accordionPemohon">
                            <div class="accordion-body">
                                <ol>
                                    <li>Datang ke loket yang tertera di panggilan</li>
                                    <li>Serahkan dokumen persyaratan</li>
                                    <li>Ikuti instruksi petugas</li>
                                    <li>Lakukan pembayaran Rp 30.000,-</li>
                                    <li>Tunggu proses verifikasi data</li>
                                    <li>Ambil SKCK setelah selesai</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <h5 class="mb-3"><i class="fas fa-video me-2 text-primary"></i>Tutorial Video</h5>
                <div class="ratio ratio-16x9 mb-4">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Tutorial Penggunaan Sistem Antrian" allowfullscreen></iframe>
                </div>
                <p class="text-muted text-center">Video tutorial penggunaan sistem antrian SKCK (Placeholder)</p>

                <h5 class="mb-3"><i class="fas fa-mobile-alt me-2 text-primary"></i>Cek Status via HP</h5>
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <p>Anda dapat mengecek status antrian kapan saja:</p>
                                <ul>
                                    <li>Scan QR Code dari nomor antrian</li>
                                    <li>Akses: <code><?php echo site_url('antrian/cek_status'); ?></code></li>
                                    <li>Lihat display di loket</li>
                                </ul>
                            </div>
                            <div class="col-md-6 text-center">
                                <i class="fas fa-qrcode fa-5x text-primary mb-2"></i>
                                <p class="mb-0"><small>Scan QR untuk cek status</small></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="<?php echo site_url('bantuan'); ?>" class="btn btn-outline-secondary me-2">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <a href="<?php echo site_url('antrian'); ?>" class="btn btn-primary">
                <i class="fas fa-ticket-alt me-2"></i>Ambil Antrian Sekarang
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
