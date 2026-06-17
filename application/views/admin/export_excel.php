<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Antrian_" . date('Y-m-d') . ".xls");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Antrian SKCK</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #4472C4; color: white; }
        .title { font-size: 18px; font-weight: bold; text-align: center; margin-bottom: 20px; }
        .subtitle { font-size: 14px; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="title">LAPORAN ANTRIAN SKCK</div>
    <div class="subtitle">
        Periode: <?php echo date('d F Y', strtotime($tanggal_awal)); ?> - 
        <?php echo date('d F Y', strtotime($tanggal_akhir)); ?>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Antrian</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Keperluan</th>
                <th>Status</th>
                <th>Loket</th>
                <th>Tanggal</th>
                <th>Waktu Daftar</th>
                <th>Waktu Selesai</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($laporan as $row): ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $row->no_antrian; ?></td>
                <td><?php echo $row->nik; ?></td>
                <td><?php echo $row->nama; ?></td>
                <td><?php echo $row->keperluan; ?></td>
                <td><?php echo $row->status; ?></td>
                <td><?php echo $row->loket ? 'Loket '.$row->loket : '-'; ?></td>
                <td><?php echo $row->tanggal; ?></td>
                <td><?php echo $row->waktu_daftar; ?></td>
                <td><?php echo $row->waktu_selesai; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <br><br>
    <table style="width: 300px; border: none;">
        <tr style="border: none;">
            <td style="border: none;">Dicetak oleh,</td>
        </tr>
        <tr style="border: none;">
            <td style="border: none;"><br><br><br></td>
        </tr>
        <tr style="border: none;">
            <td style="border: none;"><u><?php echo $this->session->userdata('nama'); ?></u></td>
        </tr>
        <tr style="border: none;">
            <td style="border: none;"><?php echo date('d F Y H:i:s'); ?></td>
        </tr>
    </table>
</body>
</html>
