<?php $this->load->view('templates/header'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h4 class="mb-0"><i class="fas fa-ticket-alt me-2"></i>Pengambilan Nomor Antrian SKCK</h4>
                <p class="mb-0 mt-2">Polres Simalungun - Senin s/d Jumat, 08.00 - 15.00 WIB</p>
            </div>
            <div class="card-body p-4">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?php echo validation_errors(); ?>
                    </div>
                <?php endif; ?>
                
                <div class="row mb-4">
                    <div class="col-md-6 text-center border-end">
                        <h6 class="text-muted">Nomor Antrian Terakhir</h6>
                        <div class="no-antrian-display">
                            <?php echo isset($antrian_terakhir->no_antrian) ? $antrian_terakhir->no_antrian : 'A0000'; ?>
                        </div>
                        <small class="text-muted">Hari ini: <?php echo date('d F Y'); ?></small>
                    </div>
                    <div class="col-md-6 d-flex align-items-center justify-content-center">
                        <div class="text-center">
                            <a href="<?php echo site_url('antrian/display'); ?>" target="_blank" class="btn btn-info mb-2 w-100">
                                <i class="fas fa-tv me-2"></i>Lihat Display Antrian
                            </a>
                            <a href="<?php echo site_url('petugas/login'); ?>" class="btn btn-secondary w-100">
                                <i class="fas fa-user-lock me-2"></i>Login Petugas
                            </a>
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                
                <h5 class="text-center mb-4 text-primary">Formulir Pengambilan Nomor Antrian</h5>
                
                <?php echo form_open('antrian/ambil', ['class' => 'needs-validation', 'novalidate' => '']); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nik" class="form-label fw-bold">NIK <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="nik" name="nik" 
                                   placeholder="Masukkan 16 digit NIK" maxlength="16" required
                                   onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                            <div class="form-text">Nomor Induk Kependudukan (16 digit)</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg" id="nama" name="nama" 
                                   placeholder="Nama sesuai KTP" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" 
                                  placeholder="Alamat lengkap sesuai KTP" required></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label fw-bold">Nomor Telepon/HP</label>
                            <input type="tel" class="form-control" id="telepon" name="telepon" 
                                   placeholder="08xxxxxxxxxx">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="keperluan" class="form-label fw-bold">Keperluan SKCK</label>
                            <select class="form-select" id="keperluan" name="keperluan">
                                <option value="Baru">Pembuatan Baru</option>
                                <option value="Perpanjang">Perpanjangan</option>
                                <option value="Hilang">Penggantian Hilang</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Persyaratan Pengurusan SKCK:</h6>
                        <ul class="mb-0">
                            <li>Fotokopi KTP (1 lembar)</li>
                            <li>Fotokopi KK (1 lembar)</li>
                            <li>Pas foto 3x4 cm latar belakang merah (2 lembar)</li>
                            <li>SKCK lama (untuk perpanjangan/penggantian)</li>
                            <li>Pembayaran PNBP Rp 30.000,-</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-print me-2"></i>Ambil Nomor Antrian
                        </button>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-body">
                <h6 class="text-center text-muted">
                    <i class="fas fa-university me-2"></i>
                    Tugas Akhir Teknik Komputer - AMIK Polibisnis<br>
                    <small>Livia Indriani (NIM: 23010015) | Pembimbing: Masri Wahyuni, M.Kom & Hanafi Asnan, M.Pd</small>
                </h6>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
