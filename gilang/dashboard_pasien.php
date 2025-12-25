<?php
include 'config.php';
session_start();
if (!isset($_SESSION['pasien_id'])) {
    header("Location: index.php");
    exit();
}
$id_pasien = $_SESSION['pasien_id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pasien WHERE id=$id_pasien"));
$tagihan = mysqli_query($conn, "SELECT * FROM tagihan WHERE pasien_id=$id_pasien");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Pasien | Klinik Sehat Terpadu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="#">🏥 Klinik Sehat Terpadu</a>
    <div class="d-flex">
      <a href="logout.php" class="btn btn-light btn-sm">Keluar</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
  <div class="text-center mb-4">
    <h3>Selamat Datang, <?= $data['nama']; ?> 👋</h3>
  </div>

  <div class="card shadow">
    <div class="card-header bg-info text-white">
      <h5>Daftar Tagihan Anda</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-light">
          <tr>
            <th>ID Tagihan</th>
            <th>Rincian Rawat</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while($t = mysqli_fetch_assoc($tagihan)) { ?>
          <tr>
            <td><?= $t['id']; ?></td>
            <td><?= $t['rincian_rawat']; ?></td>
            <td>Rp <?= number_format($t['total_tagihan'],0,',','.'); ?></td>
<td>
    <?php 
    if ($t['status'] == 'Belum Dibayar') {
        echo '<span class="badge bg-danger">Belum Dibayar</span>';
    } 
    elseif ($t['status'] == 'Sedang Diproses') {
        echo '<span class="badge bg-warning text-dark">Sedang Diproses</span>';
    } 
    elseif ($t['status'] == 'Lunas') {
        echo '<span class="badge bg-success">Lunas</span>';
    }
    ?>
</td>

<td>
    <?php 
    // Belum bayar → tombol bayar
    if ($t['status'] == 'Belum Dibayar') {
        echo '<a href="pembayaran.php?id='.$t['id'].'" class="btn btn-sm btn-primary">Bayar</a>';
    }

    // Sudah upload → menunggu diverifikasi admin
    elseif ($t['status'] == 'Sedang Diproses') {
        echo '<button class="btn btn-sm btn-warning" disabled>Menunggu Verifikasi</button>';
    }

    // Sudah lunas → tampilkan tombol struk
    elseif ($t['status'] == 'Lunas') {
        echo '<a href="struk.php?id='.$t['id'].'" class="btn btn-sm btn-success">📄 Lihat Struk</a>';
    }
    ?>
</td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
