<?php $this->load->view('templates/header'); ?>

<div class="row">
    <!-- Sidebar Info -->
    <div class="col-lg-3">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>Info Petugas</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-tie fa-4x text-primary mb-3"></i>
                    <h5><?php echo $this->session->userdata('nama'); ?></h5>
                    <span class="badge bg-<?php echo $this->session->userdata('level') == 'admin' ? 'danger' : 'success'; ?>">
                        <?php echo ucfirst($this->session->userdata('level')); ?>
                    </span>
                </div>
                <?php if ($this->session->userdata('loket')): ?>
                    <div class="alert alert-info text-center">
                        <h4 class="mb-0">LOKET <?php echo $this->session->userdata('loket'); ?></h4>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->userdata('level') == 'admin'): ?>
                    <div class="list-group list-group-flush mb-3">
                        <a href="<?php echo site_url('admin/dashboard'); ?>" class="list-group-item list-group-item-action bg-light">
                            <i class="fas fa-cogs me-2 text-primary"></i><strong>Menu Admin</strong>
                        </a>
                    </div>
                <?php endif; ?>

                <hr>
                <a href="<?php echo site_url('petugas/logout'); ?>" class="btn btn-outline-danger w-100">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>

        <!-- Statistik -->
        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Statistik Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded">
                    <span><i class="fas fa-users text-primary me-2"></i>Menunggu</span>
                    <span class="badge bg-warning fs-6"><?php echo count($antrian_menunggu); ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-light rounded">
                    <span><i class="fas fa-bullhorn text-info me-2"></i>Dipanggil</span>
                    <span class="badge bg-info fs-6"><?php echo count($antrian_dipanggil); ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 bg-light rounded">
                    <span><i class="fas fa-check-circle text-success me-2"></i>Selesai</span>
                    <span class="badge bg-success fs-6"><?php echo count($antrian_selesai); ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <!-- Tombol Aksi Cepat -->
        <?php if ($this->session->userdata('loket')): ?>
        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h5 class="mb-3">Panggilan Cepat - Loket <?php echo $this->session->userdata('loket'); ?></h5>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <a href="<?php echo site_url('antrian/display'); ?>" target="_blank" class="btn btn-info">
                            <i class="fas fa-tv me-2"></i>Buka Display
                        </a>
                    </div>
                </div>
                <div class="row" id="next-queue-container">
                    <div class="col-12 text-center py-4 text-muted">
                        <i class="fas fa-spinner fa-spin fa-2x mb-2"></i>
                        <p>Memuat antrian...</p>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Antrian Menunggu -->
        <div class="card shadow mb-4">
            <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Antrian Menunggu</h5>
                <div class="d-flex align-items-center gap-2">
                    <input type="text" id="searchAntrian" class="form-control form-control-sm"
                           placeholder="Cari no antrian/nama..." style="width: 200px;">
                    <span class="badge bg-dark"><?php echo count($antrian_menunggu); ?> orang</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover mb-0" id="tabelAntrian">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>No. Antrian</th>
                                <th>Nama</th>
                                <th>Keperluan</th>
                                <th>Waktu Daftar</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($antrian_menunggu)): ?>
                                <?php foreach ($antrian_menunggu as $row): ?>
                                <tr class="antrian-row" data-no="<?php echo strtolower($row->no_antrian); ?>"
                                    data-nama="<?php echo strtolower($row->nama); ?>">
                                    <td class="fw-bold text-primary fs-5"><?php echo $row->no_antrian; ?></td>
                                    <td>
                                        <?php echo $row->nama; ?>
                                        <small class="text-muted d-block">NIK: <?php echo $row->nik; ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php
                                            echo $row->keperluan == 'Baru' ? 'primary' :
                                                 ($row->keperluan == 'Perpanjang' ? 'info' : 'warning');
                                        ?>">
                                            <?php echo $row->keperluan; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('H:i', strtotime($row->waktu_daftar)); ?></td>
                                    <td>
                                        <a href="<?php echo site_url('petugas/panggil/'.$row->id); ?>"
                                           class="btn btn-sm btn-success"
                                           onclick="return confirm('Panggil nomor <?php echo $row->no_antrian; ?>?')">
                                            <i class="fas fa-bullhorn me-1"></i>Panggil
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="fas fa-check-circle fa-2x mb-2"></i>
                                        <p>Tidak ada antrian menunggu</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Antrian Dipanggil -->
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-bullhorn me-2"></i>Sedang Dipanggil</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-hover mb-0">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>No. Antrian</th>
                                        <th>Loket</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($antrian_dipanggil)): ?>
                                        <?php foreach ($antrian_dipanggil as $row): ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo $row->no_antrian; ?></td>
                                            <td><span class="badge bg-info">Loket <?php echo $row->loket; ?></span></td>
                                            <td>
                                                <a href="<?php echo site_url('petugas/selesai/'.$row->id); ?>"
                                                   class="btn btn-sm btn-success">
                                                    <i class="fas fa-check me-1"></i>Selesai
                                                </a>
                                                <a href="<?php echo site_url('petugas/batal/'.$row->id); ?>"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Batalkan antrian ini?')">
                                                    <i class="fas fa-times me-1"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-3 text-muted">
                                                Tidak ada antrian yang dipanggil
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Antrian Selesai -->
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i>Selesai Dilayani</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto;">
                            <table class="table table-hover mb-0">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>No. Antrian</th>
                                        <th>Loket</th>
                                        <th>Selesai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($antrian_selesai)): ?>
                                        <?php foreach (array_slice($antrian_selesai, 0, 10) as $row): ?>
                                        <tr>
                                            <td class="fw-bold"><?php echo $row->no_antrian; ?></td>
                                            <td><span class="badge bg-secondary">Loket <?php echo $row->loket; ?></span></td>
                                            <td><?php echo $row->waktu_selesai ? date('H:i', strtotime($row->waktu_selesai)) : '-'; ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-3 text-muted">
                                                Belum ada antrian yang selesai
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Fitur pencarian antrian
document.getElementById('searchAntrian').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('.antrian-row');

    rows.forEach(function(row) {
        const noAntrian = row.getAttribute('data-no');
        const nama = row.getAttribute('data-nama');

        if (noAntrian.includes(searchTerm) || nama.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Auto refresh halaman setiap 30 detik untuk update antrian
setTimeout(function() {
    window.location.reload();
}, 30000);

// Fetch next queue for quick call
<?php if ($this->session->userdata('loket')): ?>
fetch('<?php echo site_url("antrian/api_panggil"); ?>', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'loket=<?php echo $this->session->userdata("loket"); ?>'
})
.then(response => response.json())
.then(data => {
    const container = document.getElementById('next-queue-container');
    if (data.success) {
        container.innerHTML = `
            <div class="col-md-6">
                <div class="alert alert-primary">
                    <h6 class="mb-2">Antrian Selanjutnya:</h6>
                    <h3 class="mb-0">${data.antrian.no_antrian}</h3>
                    <p class="mb-0">${data.antrian.nama}</p>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="<?php echo site_url('petugas/dashboard'); ?>" class="btn btn-success btn-lg">
                    <i class="fas fa-bullhorn me-2"></i>Panggil Selanjutnya
                </a>
            </div>
        `;
    } else {
        container.innerHTML = `
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>${data.message || 'Tidak ada antrian yang menunggu'}
                </div>
            </div>
        `;
    }
})
.catch(error => {
    console.error('Error:', error);
});
<?php endif; ?>
</script>

<?php $this->load->view('templates/footer'); ?>
