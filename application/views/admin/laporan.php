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
                <a href="<?php echo site_url('admin/pengaturan'); ?>" class="list-group-item list-group-item-action">
                    <i class="fas fa-cog me-2"></i>Pengaturan
                </a>
                <a href="<?php echo site_url('admin/laporan'); ?>" class="list-group-item list-group-item-action active">
                    <i class="fas fa-chart-bar me-2"></i>Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-10">
        <h3 class="mb-4"><i class="fas fa-chart-bar me-2"></i>Laporan Statistik</h3>

        <!-- Filter -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <?php echo form_open('admin/laporan', ['method' => 'get', 'class' => 'row g-3 align-items-end']); ?>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Awal</label>
                        <input type="date" class="form-control" name="tanggal_awal" 
                               value="<?php echo $tanggal_awal; ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" name="tanggal_akhir" 
                               value="<?php echo $tanggal_akhir; ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="<?php echo site_url('admin/export_excel?tanggal_awal='.$tanggal_awal.'&tanggal_akhir='.$tanggal_akhir); ?>" 
                           class="btn btn-success">
                            <i class="fas fa-file-excel me-2"></i>Export Excel
                        </a>
                    </div>
                <?php echo form_close(); ?>
            </div>
        </div>

        <!-- Tabel Laporan -->
        <div class="card shadow">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-table me-2"></i>
                    Laporan Harian: <?php echo date('d F Y', strtotime($tanggal_awal)); ?> - 
                    <?php echo date('d F Y', strtotime($tanggal_akhir)); ?>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Menunggu</th>
                                <th>Dipanggil</th>
                                <th>Selesai</th>
                                <th>Batal</th>
                                <th>Efisiensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_all = 0;
                            $total_selesai = 0;
                            foreach ($laporan_harian as $row): 
                                $total_all += $row['total'];
                                $total_selesai += $row['selesai'];
                                $efisiensi = $row['total'] > 0 ? round(($row['selesai']/$row['total'])*100, 1) : 0;
                            ?>
                            <tr>
                                <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                                <td><span class="badge bg-primary"><?php echo $row['total']; ?></span></td>
                                <td><?php echo $row['menunggu']; ?></td>
                                <td><?php echo $row['dipanggil']; ?></td>
                                <td><span class="badge bg-success"><?php echo $row['selesai']; ?></span></td>
                                <td><?php echo $row['batal']; ?></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" role="progressbar" 
                                             style="width: <?php echo $efisiensi; ?>%">
                                            <?php echo $efisiensi; ?>%
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td>TOTAL</td>
                                <td><?php echo $total_all; ?></td>
                                <td>-</td>
                                <td>-</td>
                                <td><?php echo $total_selesai; ?></td>
                                <td>-</td>
                                <td>
                                    <?php 
                                    $efisiensi_total = $total_all > 0 ? round(($total_selesai/$total_all)*100, 1) : 0;
                                    echo $efisiensi_total; ?>%
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
