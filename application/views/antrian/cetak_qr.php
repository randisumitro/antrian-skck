<?php $this->load->view('templates/header'); ?>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow text-center">
            <div class="card-header bg-success text-white py-3">
                <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i>Nomor Antrian Berhasil Diambil</h4>
            </div>
            <div class="card-body p-5">
                <!-- QR Code -->
                <div class="mb-4">
                    <div id="qrcode" class="d-inline-block p-3 border rounded"></div>
                    <div class="mt-2">
                        <small class="text-muted">Scan QR untuk cek status antrian</small>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="text-muted text-uppercase">Nomor Antrian Anda</h6>
                    <div class="display-1 fw-bold text-primary my-3"><?php echo $no_antrian; ?></div>
                    <h5 class="text-dark"><?php echo $nama; ?></h5>
                </div>
                
                <div class="border-top border-bottom py-3 my-4">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted d-block">Tanggal</small>
                            <strong><?php echo date('d F Y'); ?></strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Waktu Daftar</small>
                            <strong><?php echo date('H:i:s'); ?></strong>
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-warning">
                    <i class="fas fa-clock me-2"></i>
                    <strong>Estimasi waktu pelayanan:</strong> 15-30 menit per pemohon
                </div>
                
                <div class="alert alert-info text-start">
                    <h6><i class="fas fa-list-check me-2"></i>Langkah Selanjutnya:</h6>
                    <ol class="mb-0">
                        <li>Simpan/screenshot nomor antrian ini</li>
                        <li>Scan QR Code untuk cek status real-time</li>
                        <li>Tunggu panggilan di ruang tunggu</li>
                        <li>Datang ke loket yang dipanggil</li>
                    </ol>
                </div>
                
                <div class="mt-4">
                    <button onclick="window.print()" class="btn btn-primary btn-lg me-2">
                        <i class="fas fa-print me-2"></i>Cetak
                    </button>
                    <a href="<?php echo site_url('antrian'); ?>" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-3">
            <p class="text-muted">
                <small>
                    Sistem Antrian SKCK Digital - Berbasis Web<br>
                    Polres Simalungun
                </small>
            </p>
        </div>
    </div>
</div>

<!-- QRCode.js Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
// Generate QR Code
const qrData = JSON.stringify({
    no_antrian: "<?php echo $no_antrian; ?>",
    nama: "<?php echo $nama; ?>",
    tanggal: "<?php echo date('Y-m-d'); ?>",
    url: "<?php echo site_url('antrian/cek_status/' . urlencode($no_antrian)); ?>"
});

new QRCode(document.getElementById("qrcode"), {
    text: qrData,
    width: 180,
    height: 180,
    colorDark : "#1a5276",
    colorLight : "#ffffff",
    correctLevel : QRCode.CorrectLevel.M
});
</script>

<style>
@media print {
    .navbar, .btn, footer, .text-center.mt-3 {
        display: none !important;
    }
    .card {
        border: 2px solid #000 !important;
        box-shadow: none !important;
    }
    .display-1 {
        font-size: 5rem !important;
    }
}
</style>

<?php $this->load->view('templates/footer'); ?>
