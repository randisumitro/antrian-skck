<?php $this->load->view('templates/header'); ?>

<div class="row">
    <!-- Sidebar -->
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

    <!-- Main Content -->
    <div class="col-lg-10">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="fas fa-users me-2"></i>Manajemen Pengguna</h3>
            <a href="<?php echo site_url('admin/tambah_pengguna'); ?>" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Tambah Pengguna
            </a>
        </div>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?php echo $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?php echo $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Level</th>
                                <th>Loket</th>
                                <th>Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($pengguna as $user): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $user->username; ?></td>
                                <td><?php echo $user->nama_lengkap; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $user->level == 'admin' ? 'danger' : 'success'; ?>">
                                        <?php echo ucfirst($user->level); ?>
                                    </span>
                                </td>
                                <td><?php echo $user->loket ? 'Loket ' . $user->loket : '-'; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $user->status == 'aktif' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($user->status); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo site_url('admin/edit_pengguna/' . $user->id); ?>" 
                                       class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($user->id != $this->session->userdata('user_id')): ?>
                                    <a href="<?php echo site_url('admin/hapus_pengguna/' . $user->id); ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Yakin hapus pengguna <?php echo $user->username; ?>?')"
                                       title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
