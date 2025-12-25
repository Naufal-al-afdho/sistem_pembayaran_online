<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
$pasien = mysqli_query($conn, "SELECT * FROM pasien");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Tagihan | Klinik Sehat Terpadu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white">
      <h4>Tambah Tagihan Baru</h4>
    </div>
    <div class="card-body">
      <form method="POST">
        <div class="mb-3">
          <label>Pilih Pasien</label>
          <select name="pasien_id" class="form-select" required>
            <option value="">-- Pilih Pasien --</option>
            <?php while($p = mysqli_fetch_assoc($pasien)) { ?>
              <option value="<?= $p['id']; ?>"><?= $p['nama']; ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="mb-3">
          <label>Tambah Rincian Tagihan</label>
          <table class="table table-bordered" id="tabelTagihan">
            <thead class="table-primary text-center">
              <tr>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Harga (Rp)</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><input type="text" name="layanan[]" class="form-control" required></td>
                <td>
                  <select name="kategori[]" class="form-select">
                    <option value="Rawat">Rawat</option>
                    <option value="Obat">Obat</option>
                    <option value="Tindakan">Tindakan</option>
                    <option value="Lainnya">Lainnya</option>
                  </select>
                </td>
                <td><input type="number" name="harga[]" class="form-control harga" required></td>
                <td class="text-center"><button type="button" class="btn btn-danger btn-sm hapus">🗑</button></td>
              </tr>
            </tbody>
          </table>
          <button type="button" id="tambahBaris" class="btn btn-outline-primary btn-sm">+ Tambah Baris</button>
        </div>

        <div class="mb-3">
          <label><strong>Total Tagihan (Rp)</strong></label>
          <input type="hidden" id="totalTagihan" name="total_tagihan">
          <h5 id="tampilTotal" class="text-success fw-bold">Rp 0</h5>
        </div>

        <div class="text-end">
          <button type="submit" name="simpan" class="btn btn-success">Kirim ke Dashboard Pasien</button>
          <a href="dashboard_admin.php" class="btn btn-secondary">Kembali</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
$("#tambahBaris").click(function(){
  $("#tabelTagihan tbody").append(`
    <tr>
      <td><input type="text" name="layanan[]" class="form-control" required></td>
      <td>
        <select name="kategori[]" class="form-select">
          <option value="Rawat">Rawat</option>
          <option value="Obat">Obat</option>
          <option value="Tindakan">Tindakan</option>
          <option value="Lainnya">Lainnya</option>
        </select>
      </td>
      <td><input type="number" name="harga[]" class="form-control harga" required></td>
      <td class="text-center"><button type="button" class="btn btn-danger btn-sm hapus">🗑</button></td>
    </tr>
  `);
});

$(document).on("click", ".hapus", function(){
  $(this).closest("tr").remove();
  hitungTotal();
});

$(document).on("input", ".harga", hitungTotal);

function hitungTotal() {
  let total = 0;
  $(".harga").each(function(){
    let val = parseFloat($(this).val());
    if (!isNaN(val)) total += val * 1000; // setiap 1 = Rp1000
  });
  $("#totalTagihan").val(total);
  $("#tampilTotal").text("Rp " + total.toLocaleString('id-ID'));
}
</script>

<?php
if (isset($_POST['simpan'])) {
    $id_pasien = $_POST['pasien_id'];
    $layanan = $_POST['layanan'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $total = (float) $_POST['total_tagihan'];

    $rincian = "";
    for ($i=0; $i<count($layanan); $i++) {
        // 🔹 kalikan 1000 agar sesuai dengan total
        $harga_rp = (float)$harga[$i] * 1000;
        $rincian .= htmlspecialchars($layanan[$i]) . " - " .
                    htmlspecialchars($kategori[$i]) . " (Rp " .
                    number_format($harga_rp, 0, ',', '.') . ")<br>";
    }

    $sql = "INSERT INTO tagihan (pasien_id, rincian_rawat, total_tagihan, status)
            VALUES ($id_pasien, '$rincian', '$total', 'Belum Dibayar')";
    mysqli_query($conn, $sql);

    echo "<script>alert('Tagihan berhasil dikirim ke pasien!');window.location='dashboard_admin.php';</script>";
}
?>
</body>
</html>
