<?php
include 'config.php';
session_start();

if (!isset($_SESSION['pasien_id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$id_pasien = $_SESSION['pasien_id'];

$q = mysqli_query($conn, "SELECT t.*, p.nama 
                          FROM tagihan t 
                          JOIN pasien p ON p.id=t.pasien_id 
                          WHERE t.id=$id AND pasien_id=$id_pasien");

if (mysqli_num_rows($q) == 0) {
    echo "Data tidak ditemukan.";
    exit();
}

$t = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Struk Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.struk {
    width: 450px;
    margin: auto;
    border: 1px solid #ccc;
    padding: 20px;
    border-radius: 10px;
}
</style>

</head>
<body>

<div class="struk mt-4 shadow">
    <h4 class="text-center">🏥 Klinik Sehat Terpadu</h4>
    <hr>

    <p><b>No. Kwitansi:</b> KW-<?php echo $t['id']; ?></p>
    <p><b>Nama Pasien:</b> <?php echo $t['nama']; ?></p>
    <p><b>ID Tagihan:</b> <?php echo $t['id']; ?></p>

    <hr>

    <p><b>Rincian:</b><br>
       <?php echo nl2br($t['rincian_rawat']); ?>
    </p>

    <p><b>Total Pembayaran:</b><br>
       Rp <?php echo number_format($t['total_tagihan'], 0, ',', '.'); ?>
    </p>

    <p><b>Status:</b> 
       <span class="badge bg-success">LUNAS</span>
    </p>

    <p><b>Tanggal:</b> <?php echo date('d-m-Y H:i'); ?></p>

    <hr>

    <div class="text-center">
        <a href="dashboard_pasien.php" class="btn btn-primary btn-sm">Kembali</a>
        <button onclick="window.print()" class="btn btn-success btn-sm">🖨 Cetak</button>
    </div>
</div>

</body>
</html>
