<?php $this->load->view('templates/header'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo site_url('bantuan'); ?>">Bantuan</a></li>
                <li class="breadcrumb-item active">Panduan Petugas</li>
            </ol>
        </nav>

        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-user-tie me-2"></i>Panduan Petugas & Admin</h4>
            </div>
            <div class="card-body p-4">

                <!-- Nav tabs -->
                <ul class="nav nav-tabs mb-4" id="petugasTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard" type="button" role="tab">
                            <i class="fas fa-desktop me-2"></i>Dashboard
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="panggil-tab" data-bs-toggle="tab" data-bs-target="#panggil" type="button" role="tab">
                            <i class="fas fa-bullhorn me-2"></i>Panggil Antrian
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">
                            <i class="fas fa-cogs me-2"></i>Admin
                        </button>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content" id="petugasTabContent">
                    <div class="tab-pane fade show active" id="login" role="tabpanel">
                        <h5><i class="fas fa-sign-in-alt me-2 text-success"></i>Login ke Sistem</h5>
                        <ol>
                            <li>Buka halaman login: <code><?php echo site_url('petugas/login'); ?></code></li>
                            <li>Masukkan username yang diberikan admin</li>
                            <li>Masukkan password</li>
                            <li>Klik tombol "Login"</li>
                        </ol>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>Default login:<br>
                            <strong>Admin:</strong> admin / admin123<br>
                            <strong>Petugas:</strong> petugas1 / petugas123
                        </div>
                    </div>

                    <div class="tab-pane fade" id="dashboard" role="tabpanel">
                        <h5><i class="fas fa-desktop me-2 text-success"></i>Menggunakan Dashboard</h5>
                        <p>Dashboard petugas menampilkan:</p>
                        <ul>
                            <li><strong>Info Petugas:</strong> Nama, level, dan nomor loket</li>
                            <li><strong>Statistik:</strong> Jumlah antrian menunggu, dipanggil, dan selesai</li>
                            <li><strong>Tabel Antrian Menunggu:</strong> Daftar antrian yang belum dipanggil</li>
                            <li><strong>Tabel Dipanggil:</strong> Antrian yang sedang dilayani</li>
                            <li><strong>Tabel Selesai:</strong> Antrian yang sudah selesai dilayani</li>
                        </ul>
                        <div class="alert alert-warning">
                            <i class="fas fa-sync me-2"></i>Halaman akan auto-refresh setiap 10 detik untuk update data terbaru.
                        </div>
                    </div>

                    <div class="tab-pane fade" id="panggil" role="tabpanel">
                        <h5><i class="fas fa-bullhorn me-2 text-success"></i>Prosedur Memanggil Antrian</h5>
                        <ol>
                            <li>Lihat daftar antrian menunggu di tabel</li>
                            <li>Klik tombol <span class="badge bg-success"><i class="fas fa-bullhorn me-1"></i>Panggil</span> pada antrian yang akan dipanggil</li>
                            <li>Antrian akan berpindah ke tabel "Sedang Dipanggil"</li>
                            <li>Nomor antrian akan muncul di display TV dengan suara panggilan</li>
                            <li>Pemohon akan datang ke loket Anda</li>
                        </ol>

                        <h6 class="mt-4">Update Status Antrian</h6>
                        <ul>
                            <li><span class="badge bg-success">Selesai</span> - Klik jika pemohon sudah selesai dilayani</li>
                            <li><span class="badge bg-danger">Batal</span> - Klik jika pemohon tidak datang/membatalkan</li>
                        </ul>

                        <div class="alert alert-info">
                            <i class="fas fa-volume-up me-2"></i>Display TV akan otomatis memanggil dengan suara dan notifikasi visual.
                        </div>
                    </div>

                    <div class="tab-pane fade" id="admin" role="tabpanel">
                        <h5><i class="fas fa-cogs me-2 text-success"></i>Fitur Admin</h5>
                        <p>Admin memiliki akses tambahan:</p>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="fas fa-users me-2 text-primary"></i>Manajemen Pengguna</h6>
                                        <ul class="small mb-0">
                                            <li>Tambah petugas baru</li>
                                            <li>Edit data petugas</li>
                                            <li>Hapus akun petugas</li>
                                            <li>Atur level admin/petugas</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="fas fa-cog me-2 text-primary"></i>Pengaturan</h6>
                                        <ul class="small mb-0">
                                            <li>Ubah nama instansi</li>
                                            <li>Atur jumlah loket</li>
                                            <li>Setting jam operasional</li>
                                            <li>Ganti prefix nomor</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="fas fa-chart-bar me-2 text-primary"></i>Laporan</h6>
                                        <ul class="small mb-0">
                                            <li>Statistik harian/mingguan</li>
                                            <li>Export data ke Excel</li>
                                            <li>Grafik efisiensi pelayanan</li>
                                            <li>Filter rentang tanggal</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Dashboard Admin</h6>
                                        <ul class="small mb-0">
                                            <li>Grafik Chart.js</li>
                                            <li>Rata-rata waktu pelayanan</li>
                                            <li>Monitoring real-time</li>
                                            <li>Quick actions</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <h5><i class="fas fa-exclamation-triangle me-2 text-warning"></i>Troubleshooting</h5>
                <div class="accordion" id="troubleshooting">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble1">
                                Tidak bisa login
                            </button>
                        </h2>
                        <div id="trouble1" class="accordion-collapse collapse" data-bs-parent="#troubleshooting">
                            <div class="accordion-body">
                                <ul>
                                    <li>Pastikan username dan password benar</li>
                                    <li>Cek Caps Lock pada keyboard</li>
                                    <li>Hubungi admin untuk reset password</li>
                                    <li>Pastikan akun masih aktif (tidak dinonaktifkan)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble2">
                                Antrian tidak muncul di display
                            </button>
                        </h2>
                        <div id="trouble2" class="accordion-collapse collapse" data-bs-parent="#troubleshooting">
                            <div class="accordion-body">
                                <ul>
                                    <li>Cek koneksi internet</li>
                                    <li>Refresh halaman display (F5)</li>
                                    <li>Pastikan suara komputer menyala</li>
                                    <li>Cek browser tidak dalam mode mute</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#trouble3">
                                Database error
                            </button>
                        </h2>
                        <div id="trouble3" class="accordion-collapse collapse" data-bs-parent="#troubleshooting">
                            <div class="accordion-body">
                                <ul>
                                    <li>Pastikan XAMPP MySQL running</li>
                                    <li>Cek file <code>application/config/database.php</code></li>
                                    <li>Import ulang database jika diperlukan</li>
                                </ul>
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
            <a href="<?php echo site_url('petugas/dashboard'); ?>" class="btn btn-success">
                <i class="fas fa-desktop me-2"></i>Buka Dashboard
            </a>
        </div>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
