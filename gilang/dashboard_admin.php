<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
$tagihan = mysqli_query($conn, "SELECT t.*, p.nama FROM tagihan t JOIN pasien p ON p.id=t.pasien_id ORDER BY t.id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin | Klinik Sehat Terpadu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand">⚙️ Admin - Klinik Sehat Terpadu</a>
    <a href="logout.php" class="btn btn-light btn-sm">Keluar</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="text-end mb-3">
    <a href="tambah_tagihan.php" class="btn btn-success btn-sm">+ Tambah Tagihan</a>
    <a href="laporan.php" class="btn btn-warning btn-sm">📊 Laporan Keuangan</a>
  </div>
  <div class="card shadow">
    <div class="card-header bg-info text-white">
      <h5>Data Tagihan Pasien</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered text-center align-middle">
        <thead class="table-light">
          <tr>
            <th>Pasien</th>
            <th>Rincian</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
        <?php while($t = mysqli_fetch_assoc($tagihan)) { ?>
          <tr>
            <td><?= htmlspecialchars($t['nama']); ?></td>
            <td><?= $t['rincian_rawat']; ?></td>
            <td>Rp <?= number_format($t['total_tagihan'],0,',','.'); ?></td>
<td>
    <?php 
    // Jika belum upload bukti & status belum diproses
    if (empty($t['bukti_pembayaran']) && $t['status'] == 'Belum Dibayar') {
        echo '<span class="badge bg-danger">Belum Dibayar</span>';
    }

    // Jika sudah upload bukti apa pun statusnya
    elseif (!empty($t['bukti_pembayaran']) && $t['status'] != 'Lunas') {
        echo '<span class="badge bg-warning text-dark">Sedang Diproses</span>';
        echo '<br><a href="uploads/'.$t['bukti_pembayaran'].'" target="_blank" class="btn btn-sm btn-info mt-2">Lihat Bukti</a>';
    }

    // Jika admin sudah klik Lunas
    else {
        echo '<span class="badge bg-success">Lunas</span>';
    }
    ?>
</td>
<td>
  <?php if($t['status'] != 'Lunas'){ ?>
    <button class="btn btn-sm btn-success" onclick="konfirmasiLunas(<?= $t['id']; ?>)">✔ Lunas</button>
    <a href="#" class="btn btn-sm btn-danger" onclick="hapusTagihan(<?= $t['id']; ?>)">🗑 Hapus</a>
  <?php } else { ?>
    <button class="btn btn-sm btn-secondary" disabled>Lunas</button>
    <a href="#" class="btn btn-sm btn-danger" onclick="hapusTagihan(<?= $t['id']; ?>)">🗑 Hapus</a>
  <?php } ?>
</td>
			
          </tr>
        <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
// Fungsi konfirmasi lunas

function konfirmasiLunas(id) {
  Swal.fire({
    title: 'Konfirmasi Pembayaran',
    text: 'Apakah Anda yakin pembayaran sudah diterima dan valid?',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Ya, sudah dibayar',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "/gilang/ubah_status.php?id=" + id;
    }
  });
}

// 🔥 Tambahkan fungsi ini supaya tombol hapus berfungsi juga
function hapusTagihan(id) {
  Swal.fire({
    title: 'Yakin ingin menghapus tagihan ini?',
    text: "Data yang dihapus tidak bisa dikembalikan.",
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#3085d6',
    confirmButtonText: 'Ya, Hapus',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "/gilang/hapus_tagihan.php?id=" + id;
    }
  });
}
</script>

</body>
</html>
