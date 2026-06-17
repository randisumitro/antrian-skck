<?php $this->load->view('templates/header'); ?>

<div class="row">
    <!-- Sidebar Admin -->
    <div class="col-lg-2">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h6 class="mb-0"><i class="fas fa-cogs me-2"></i>Menu Admin</h6>
            </div>
            <div class="list-group list-group-flush">
                <a href="<?php echo site_url('admin/dashboard'); ?>" class="list-group-item list-group-item-action active">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a href="<?php echo site_url('admin/pengguna'); ?>" class="list-group-item list-group-item-action">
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
        <h3 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</h3>
        
        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-uppercase">Total Antrian Hari Ini</h6>
                                <h2 class="mb-0"><?php echo $statistik_hari_ini['total']; ?></h2>
                            </div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-uppercase">Menunggu</h6>
                                <h2 class="mb-0"><?php echo $statistik_hari_ini['menunggu']; ?></h2>
                            </div>
                            <i class="fas fa-clock fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-uppercase">Selesai</h6>
                                <h2 class="mb-0"><?php echo $statistik_hari_ini['selesai']; ?></h2>
                            </div>
                            <i class="fas fa-check-circle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white shadow">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h6 class="text-uppercase">Rata-rata Waktu</h6>
                                <h2 class="mb-0"><?php echo $rata_rata_waktu; ?> <small>menit</small></h2>
                            </div>
                            <i class="fas fa-stopwatch fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Grafik Mingguan -->
            <div class="col-lg-8">
                <div class="card shadow mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Statistik 7 Hari Terakhir</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="chartMingguan" height="250"></canvas>
                    </div>
                </div>
            </div>

            <!-- Info & Quick Actions -->
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Info Sistem</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total Petugas</span>
                                <span class="badge bg-primary"><?php echo $total_petugas; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Dipanggil Hari Ini</span>
                                <span class="badge bg-info"><?php echo $statistik_hari_ini['dipanggil']; ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tanggal</span>
                                <span><?php echo date('d F Y'); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                    </div>
                    <div class="card-body">
                        <a href="<?php echo site_url('admin/pengguna'); ?>" class="btn btn-outline-primary w-100 mb-2">
                            <i class="fas fa-user-plus me-2"></i>Tambah Petugas
                        </a>
                        <a href="<?php echo site_url('admin/laporan'); ?>" class="btn btn-outline-success w-100 mb-2">
                            <i class="fas fa-file-excel me-2"></i>Export Laporan
                        </a>
                        <a href="<?php echo site_url('petugas/dashboard'); ?>" class="btn btn-outline-info w-100">
                            <i class="fas fa-desktop me-2"></i>Dashboard Petugas
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Antrian Terbaru -->
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Antrian Menunggu Terbaru</h5>
                <a href="<?php echo site_url('petugas/dashboard'); ?>" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Antrian</th>
                                <th>Nama</th>
                                <th>Keperluan</th>
                                <th>Waktu Daftar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($antrian_terbaru)): ?>
                                <?php foreach ($antrian_terbaru as $row): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo $row->no_antrian; ?></td>
                                    <td><?php echo $row->nama; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $row->keperluan == 'Baru' ? 'primary' : ($row->keperluan == 'Perpanjang' ? 'info' : 'warning'); ?>">
                                            <?php echo $row->keperluan; ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('H:i', strtotime($row->waktu_daftar)); ?></td>
                                    <td><span class="badge bg-warning">Menunggu</span></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">Tidak ada antrian menunggu</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Grafik Mingguan
const ctx = document.getElementById('chartMingguan').getContext('2d');
const chartMingguan = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?php 
            $labels = [];
            $total_data = [];
            $selesai_data = [];
            foreach ($statistik_mingguan as $stat) {
                $labels[] = '"' . date('d/m', strtotime($stat['tanggal'])) . '"';
                $total_data[] = $stat['data']['total'];
                $selesai_data[] = $stat['data']['selesai'];
            }
            echo implode(',', $labels);
        ?>],
        datasets: [{
            label: 'Total Antrian',
            data: [<?php echo implode(',', $total_data); ?>],
            borderColor: '#1a5276',
            backgroundColor: 'rgba(26, 82, 118, 0.1)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Selesai',
            data: [<?php echo implode(',', $selesai_data); ?>],
            borderColor: '#27ae60',
            backgroundColor: 'rgba(39, 174, 96, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

<?php $this->load->view('templates/footer'); ?>
