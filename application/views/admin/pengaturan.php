<?php $this->load->view('templates/header'); ?>

<div class="row">
    <div class="col-lg-2">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0"><i class="fas fa-cogs me-2"></i>Menu Admin</h6>
            </div>
            <div class="list-group list-group-flush">
                <a href="<?php echo site_url('admin/dashboard'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a href="<?php echo site_url('admin/pengguna'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-users me-2"></i>Pengguna
                </a>
                <a href="<?php echo site_url('admin/pengaturan'); ?>" class="list-group-item list-group-item-action active">
                    <i class="fas fa-cog me-2"></i>Pengaturan
                </a>
                <a href="<?php echo site_url('admin/laporan'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-chart-bar me-2"></i>Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-10">
        <h3 class="mb-4"><i class="fas fa-cog me-2"></i>Pengaturan Sistem</h3>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-building me-2"></i>Informasi Instansi</h5>
            </div>
            <div class="card-body">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?php echo validation_errors(); ?>
                    </div>
                <?php endif; ?>

                <?php echo form_open('admin/pengaturan'); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_instansi" class="form-label">Nama Instansi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_instansi" name="nama_instansi" 
                                   value="<?php echo $pengaturan->nama_instansi; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="prefix_antrian" class="form-label">Prefix Nomor Antrian <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="prefix_antrian" name="prefix_antrian" 
                                   value="<?php echo $pengaturan->prefix_antrian; ?>" maxlength="5" required>
                            <div class="form-text">Contoh: A, SKCK, POL</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat_instansi" class="form-label">Alamat Instansi</label>
                        <textarea class="form-control" id="alamat_instansi" name="alamat_instansi" rows="3"><?php echo $pengaturan->alamat_instansi; ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="jumlah_loket" class="form-label">Jumlah Loket <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="jumlah_loket" name="jumlah_loket" 
                                   value="<?php echo $pengaturan->jumlah_loket; ?>" min="1" max="10" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="jam_buka" class="form-label">Jam Buka</label>
                            <input type="time" class="form-control" id="jam_buka" name="jam_buka" 
                                   value="<?php echo $pengaturan->jam_buka; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="jam_tutup" class="form-label">Jam Tutup</label>
                            <input type="time" class="form-control" id="jam_tutup" name="jam_tutup" 
                                   value="<?php echo $pengaturan->jam_tutup; ?>">
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan Pengaturan
                        </button>
                        <a href="<?php echo site_url('admin/dashboard'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>

        <!-- Info Panel -->
        <div class="card shadow mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Sistem</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td>Versi CodeIgniter</td>
                                <td><span class="badge bg-primary">3.1.x</span></td>
                            </tr>
                            <tr>
                                <td>Versi PHP</td>
                                <td><span class="badge bg-info"><?php echo phpversion(); ?></span></td>
                            </tr>
                            <tr>
                                <td>Database</td>
                                <td><span class="badge bg-success">MySQL</span></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td>Base URL</td>
                                <td><code><?php echo base_url(); ?></code></td>
                            </tr>
                            <tr>
                                <td>Index Page</td>
                                <td><code>index.php</code></td>
                            </tr>
                            <tr>
                                <td>Environment</td>
                                <td><span class="badge bg-warning"><?php echo ENVIRONMENT; ?></span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
