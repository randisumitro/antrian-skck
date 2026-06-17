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
        <h3 class="mb-4"><i class="fas fa-user-edit me-2"></i>Edit Pengguna</h3>

        <div class="card shadow">
            <div class="card-body">
                <?php if (validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?php echo validation_errors(); ?>
                    </div>
                <?php endif; ?>

                <?php echo form_open('admin/edit_pengguna/' . $user->id); ?>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?php echo $user->username; ?>" disabled>
                            <div class="form-text">Username tidak dapat diubah</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control" id="password" name="password">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah password</div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                   value="<?php echo $user->nama_lengkap; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="level" class="form-label">Level <span class="text-danger">*</span></label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="">Pilih Level</option>
                                <option value="admin" <?php echo $user->level == 'admin' ? 'selected' : ''; ?>>Administrator</option>
                                <option value="petugas" <?php echo $user->level == 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3" id="loket-container">
                            <label for="loket" class="form-label">Loket</label>
                            <select class="form-select" id="loket" name="loket">
                                <option value="">Pilih Loket</option>
                                <?php for($i=1; $i<=5; $i++): ?>
                                <option value="<?php echo $i; ?>" <?php echo $user->loket == $i ? 'selected' : ''; ?>>
                                    Loket <?php echo $i; ?>
                                </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="aktif" <?php echo $user->status == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?php echo $user->status == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-2"></i>Update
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
function toggleLoket() {
    const level = document.getElementById('level').value;
    const loketContainer = document.getElementById('loket-container');
    if (level === 'petugas') {
        loketContainer.style.display = 'block';
    } else {
        loketContainer.style.display = 'none';
    }
}

document.getElementById('level').addEventListener('change', toggleLoket);
toggleLoket(); // Inisialisasi saat load
</script>

<?php $this->load->view('templates/footer'); ?>
