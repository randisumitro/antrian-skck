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
                <a href="<?php echo site_url('admin/pengguna'); ?>" class="list-group-item list-group-item-action active">
                    <i class="fas fa-users me-2"></i>Pengguna
                </a>
                <a href="<?php echo site_url('admin/pengaturan'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-cog me-2"></i>Pengaturan
                </a>
                <a href="<?php echo site_url('admin/laporan'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-chart-bar me-2"></i>Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-10">
        <h3 class="mb-4"><i class="fas fa-user-plus me-2"></i>Tambah Pengguna</h3>

        <div class="card shadow">
            <div class="card-body">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?php echo validation_errors(); ?>
                    </div>
                <?php endif; ?>

                <?php echo form_open('admin/tambah_pengguna'); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password" required minlength="6">
                            <div class="form-text">Minimal 6 karakter</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="level" class="form-label">Level <span class="text-danger">*</span></label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="">Pilih Level</option>
                                <option value="admin">Administrator</option>
                                <option value="petugas">Petugas</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3" id="loket-container" style="display: none;">
                        <label for="loket" class="form-label">Loket</label>
                        <select class="form-select" id="loket" name="loket">
                            <option value="">Pilih Loket</option>
                            <option value="1">Loket 1</option>
                            <option value="2">Loket 2</option>
                            <option value="3">Loket 3</option>
                            <option value="4">Loket 4</option>
                            <option value="5">Loket 5</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                        <a href="<?php echo site_url('admin/pengguna'); ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('level').addEventListener('change', function() {
    const loketContainer = document.getElementById('loket-container');
    if (this.value === 'petugas') {
        loketContainer.style.display = 'block';
    } else {
        loketContainer.style.display = 'none';
        document.getElementById('loket').value = '';
    }
});
</script>

<?php $this->load->view('templates/footer'); ?>
