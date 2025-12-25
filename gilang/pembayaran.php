<?php
include 'config.php';
session_start();
if (!isset($_SESSION['pasien_id'])) { header("Location: index.php"); exit(); }

$id_tagihan = $_GET['id'];
$t = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tagihan WHERE id=$id_tagihan"));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pembayaran | Klinik Sehat Terpadu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">
  <div class="card shadow">
    <div class="card-header bg-primary text-white text-center">
      <h4>Pembayaran Tagihan</h4>
    </div>
    <div class="card-body text-center">
      <h5>Total Pembayaran:</h5>
      <h3 class="text-success">Rp <?= number_format($t['total_tagihan'],0,',','.'); ?></h3>
      <p class="text-muted">Silakan pilih metode pembayaran di bawah ini:</p>

      <div class="d-flex justify-content-center gap-3">
        <button type="button" class="btn btn-outline-primary" onclick="showRekening('Dana')">Dana</button>
        <button type="button" class="btn btn-outline-info" onclick="showRekening('BRI')">BRI</button>
        <button type="button" class="btn btn-outline-warning" onclick="showRekening('BNI')">BNI</button>
        <button type="button" class="btn btn-outline-secondary" onclick="showRekening('SeaBank')">SeaBank</button>
      </div>

      <hr>
      <p class="mt-3">📸 Setelah melakukan pembayaran, silakan upload bukti pembayaran di bawah ini:</p>
      <form method="POST" action="upload_bukti.php" enctype="multipart/form-data">
        <input type="hidden" name="id_tagihan" value="<?= $t['id']; ?>">
        <input type="file" name="bukti" class="form-control mb-3" required>
        <button type="submit" class="btn btn-success">Upload Bukti Pembayaran</button>
      </form>
    </div>
  </div>
</div>

<script>
function showRekening(metode) {
  let info = '';

  switch(metode) {
    case 'Dana':
      info = '📱 Dana: <strong>0812-3456-7890</strong> a.n. Klinik Sehat Terpadu';
      break;
    case 'BRI':
      info = '🏦 BRI: <strong>1234-5678-9012</strong> a.n. Klinik Sehat Terpadu';
      break;
    case 'BNI':
      info = '🏦 BNI: <strong>9876-5432-1098</strong> a.n. Klinik Sehat Terpadu';
      break;
    case 'SeaBank':
      info = '🏦 SeaBank: <strong>5678-0000-2222</strong> a.n. Klinik Sehat Terpadu';
      break;
  }

  Swal.fire({
    title: 'Metode Pembayaran: ' + metode,
    html: info + '<br><br><small>Pastikan nominal sesuai tagihan sebelum mengupload bukti pembayaran.</small>',
    icon: 'info',
    confirmButtonText: 'Oke, Saya Paham',
    confirmButtonColor: '#3085d6'
  });
}
</script>
</body>
</html>
