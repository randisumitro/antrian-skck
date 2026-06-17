<?php $this->load->view('templates/header'); ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0"><i class="fas fa-search me-2"></i>Cek Status Antrian</h4>
            </div>
            <div class="card-body p-4">
                <!-- Form Cek Status -->
                <form action="<?php echo site_url('antrian/cek_status'); ?>" method="get" class="mb-4">
                    <div class="input-group input-group-lg">
                        <input type="text" name="no" class="form-control" placeholder="Masukkan nomor antrian..." 
                               value="<?php echo isset($_GET['no']) ? $_GET['no'] : ''; ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search me-2"></i>Cek
                        </button>
                    </div>
                </form>

                <?php if ($antrian): ?>
                    <!-- Status Card -->
                    <div class="text-center mb-4">
                        <h6 class="text-muted text-uppercase">Nomor Antrian</h6>
                        <div class="display-3 fw-bold text-primary my-2"><?php echo $antrian->no_antrian; ?></div>
                        <h5><?php echo $antrian->nama; ?></h5>
                    </div>

                    <div class="row mb-4">
                        <div class="col-6 text-center">
                            <small class="text-muted d-block">Tanggal</small>
                            <strong><?php echo date('d F Y', strtotime($antrian->tanggal)); ?></strong>
                        </div>
                        <div class="col-6 text-center">
                            <small class="text-muted d-block">Waktu Daftar</small>
                            <strong><?php echo date('H:i', strtotime($antrian->waktu_daftar)); ?></strong>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="text-center mb-4">
                        <?php 
                        $status_class = '';
                        $status_icon = '';
                        $status_text = '';
                        
                        switch($antrian->status) {
                            case 'menunggu':
                                $status_class = 'bg-warning text-dark';
                                $status_icon = 'fa-clock';
                                $status_text = 'MENUNGGU';
                                break;
                            case 'dipanggil':
                                $status_class = 'bg-info text-white';
                                $status_icon = 'fa-bullhorn';
                                $status_text = 'SEDANG DIPANGGIL - LOKET ' . $antrian->loket;
                                break;
                            case 'selesai':
                                $status_class = 'bg-success text-white';
                                $status_icon = 'fa-check-circle';
                                $status_text = 'SELESAI';
                                break;
                            case 'batal':
                                $status_class = 'bg-danger text-white';
                                $status_icon = 'fa-times-circle';
                                $status_text = 'DIBATALKAN';
                                break;
                        }
                        ?>
                        <span class="badge <?php echo $status_class; ?> fs-4 px-4 py-3">
                            <i class="fas <?php echo $status_icon; ?> me-2"></i>
                            <?php echo $status_text; ?>
                        </span>
                    </div>

                    <!-- Timeline -->
                    <div class="mt-4">
                        <h6 class="text-center mb-3">Timeline Pelayanan</h6>
                        <div class="position-relative">
                            <div class="d-flex justify-content-between text-center">
                                <div class="flex-1 <?php echo $antrian->status != 'batal' ? 'text-success' : 'text-muted'; ?>">
                                    <i class="fas fa-file-alt fa-2x mb-1"></i>
                                    <small class="d-block">Daftar</small>
                                    <small class="d-block"><?php echo date('H:i', strtotime($antrian->waktu_daftar)); ?></small>
                                </div>
                                <div class="flex-1 <?php echo in_array($antrian->status, ['dipanggil', 'selesai']) ? 'text-success' : 'text-muted'; ?>">
                                    <i class="fas fa-bullhorn fa-2x mb-1"></i>
                                    <small class="d-block">Dipanggil</small>
                                    <small class="d-block"><?php echo $antrian->waktu_panggil ? date('H:i', strtotime($antrian->waktu_panggil)) : '-'; ?></small>
                                </div>
                                <div class="flex-1 <?php echo $antrian->status == 'selesai' ? 'text-success' : 'text-muted'; ?>">
                                    <i class="fas fa-check-circle fa-2x mb-1"></i>
                                    <small class="d-block">Selesai</small>
                                    <small class="d-block"><?php echo $antrian->waktu_selesai ? date('H:i', strtotime($antrian->waktu_selesai)) : '-'; ?></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Keperluan:</strong> <?php echo $antrian->keperluan; ?> SKCK
                    </div>

                <?php elseif (isset($_GET['no'])): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5>Antrian Tidak Ditemukan</h5>
                        <p class="text-muted">Nomor antrian yang Anda cari tidak ditemukan dalam sistem.</p>
                    </div>
                <?php else: ?>
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-qrcode fa-3x mb-3"></i>
                        <p>Masukkan nomor antrian atau scan QR Code untuk mengecek status.</p>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="<?php echo site_url('antrian'); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Halaman Antrian
                    </a>
                    <a href="<?php echo site_url('antrian/display'); ?>" target="_blank" class="btn btn-outline-info ms-2">
                        <i class="fas fa-tv me-2"></i>Lihat Display
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
