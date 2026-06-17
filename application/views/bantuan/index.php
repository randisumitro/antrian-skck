<?php $this->load->view('templates/header'); ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center py-4">
                <h3 class="mb-0"><i class="fas fa-question-circle me-2"></i>Bantuan & Panduan</h3>
                <p class="mb-0 mt-2">Sistem Antrian Digital Pelayanan SKCK</p>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <a href="<?php echo site_url('bantuan/pemohon'); ?>" class="text-decoration-none">
                            <div class="card h-100 text-center border-primary hover-shadow">
                                <div class="card-body">
                                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                    <h5 class="card-title text-dark">Panduan Pemohon</h5>
                                    <p class="card-text text-muted">Panduan lengkap untuk pemohon SKCK dalam mengambil dan menunggu antrian</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-4">
                        <a href="<?php echo site_url('bantuan/petugas'); ?>" class="text-decoration-none">
                            <div class="card h-100 text-center border-success hover-shadow">
                                <div class="card-body">
                                    <i class="fas fa-user-tie fa-3x text-success mb-3"></i>
                                    <h5 class="card-title text-dark">Panduan Petugas</h5>
                                    <p class="card-text text-muted">Panduan penggunaan dashboard petugas dan admin</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-4 mb-4">
                        <a href="<?php echo site_url('bantuan/faq'); ?>" class="text-decoration-none">
                            <div class="card h-100 text-center border-info hover-shadow">
                                <div class="card-body">
                                    <i class="fas fa-comments fa-3x text-info mb-3"></i>
                                    <h5 class="card-title text-dark">FAQ</h5>
                                    <p class="card-text text-muted">Pertanyaan yang sering ditanyakan tentang sistem antrian</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-center">
                    <h4 class="mb-3">Butuh Bantuan Lebih Lanjut?</h4>
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="alert alert-light border">
                                <i class="fas fa-phone-alt me-2"></i>
                                <strong>Telepon:</strong> (0622) 123456
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="alert alert-light border">
                                <i class="fas fa-envelope me-2"></i>
                                <strong>Email:</strong> info@polres.go.id
                            </div>
                        </div>
                    </div>
                    <p class="text-muted mt-3">
                        Jam Operasional: Senin - Jumat, 08.00 - 15.00 WIB
                    </p>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="<?php echo site_url('antrian'); ?>" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Kembali ke Halaman Antrian
            </a>
        </div>
    </div>
</div>

<style>
.hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    transition: box-shadow 0.3s;
}
</style>

<?php $this->load->view('templates/footer'); ?>
