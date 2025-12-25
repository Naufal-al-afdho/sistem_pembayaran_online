<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// ====== FILTER TANGGAL ======
$filter_hari  = isset($_GET['hari']) ? $_GET['hari'] : "";
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : "";
$filter_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : "";

// ============================ QUERY DASAR =============================
$query = "SELECT t.*, p.nama FROM tagihan t 
          JOIN pasien p ON p.id=t.pasien_id
          WHERE t.status='Lunas'";

// Filter Hari
if ($filter_hari != "") {
    $query .= " AND DATE(t.created_at) = '$filter_hari'";
}

// Filter Bulan + Tahun
if ($filter_bulan != "" && $filter_tahun != "") {
    $query .= " AND MONTH(t.created_at) = '$filter_bulan' 
                AND YEAR(t.created_at) = '$filter_tahun'";
}

// Filter Tahun saja
if ($filter_tahun != "" && $filter_bulan == "") {
    $query .= " AND YEAR(t.created_at) = '$filter_tahun'";
}

$query .= " ORDER BY t.created_at DESC";

$data = mysqli_query($conn, $query);

// ============================ TOTAL BULAN INI =============================
$bulan_ini = date('m');
$tahun_ini = date('Y');
$total_bulan_ini = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(total_tagihan) AS total FROM tagihan WHERE status='Lunas' 
 AND MONTH(created_at)='$bulan_ini' AND YEAR(created_at)='$tahun_ini'"))['total'];

// ============================ TOTAL TAHUN INI =============================
$total_tahun_ini = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT SUM(total_tagihan) AS total FROM tagihan WHERE status='Lunas' 
 AND YEAR(created_at)='$tahun_ini'"))['total'];

?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Keuangan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h3 class="text-center mb-4">📊 Laporan Keuangan Klinik</h3>

    <!-- ===================== TOTAL ====================== -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="alert alert-success">
                <b>Total Pendapatan Bulan Ini:</b><br>
                Rp <?= number_format($total_bulan_ini,0,',','.'); ?>
            </div>
        </div>
        <div class="col-md-6">
            <div class="alert alert-info">
                <b>Total Pendapatan Tahun Ini:</b><br>
                Rp <?= number_format($total_tahun_ini,0,',','.'); ?>
            </div>
        </div>
    </div>

    <!-- ===================== FILTER ====================== -->
    <form method="GET" class="card p-3 mb-4">
        <div class="row">
            <div class="col-md-3">
                <label>Filter Hari</label>
                <input type="date" name="hari" class="form-control" value="<?= $filter_hari ?>">
            </div>

            <div class="col-md">
                <label>Bulan</label>
                <select name="bulan" class="form-control">
                    <option value="">-- Semua --</option>
                    <?php for ($i=1; $i<=12; $i++) { ?>
                        <option value="<?= $i ?>" <?= ($filter_bulan==$i?'selected':'') ?>>
                            <?= $i ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md">
                <label>Tahun</label>
                <input type="number" class="form-control" name="tahun" value="<?= $filter_tahun ?>" placeholder="2025">
            </div>

            <div class="col-md-3 mt-4">
                <button class="btn btn-primary w-100">Filter</button>
            </div>
        </div>
    </form>

    <!--  ===================== TABEL DATA ====================== -->
    <table class="table table-bordered text-center">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Pasien</th>
                <th>Rincian</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
        <?php while($d = mysqli_fetch_assoc($data)) { ?>
            <tr>
                <td><?= $d['id']; ?></td>
                <td><?= $d['nama']; ?></td>
                <td><?= $d['rincian_rawat']; ?></td>
                <td>Rp <?= number_format($d['total_tagihan'],0,',','.'); ?></td>
                <td><?= $d['created_at']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>

    <!-- ====================== EXPORT ====================== -->
    <div class="text-end mt-3">
        <a href="export_pdf.php" class="btn btn-danger">📄 Export PDF</a>
        <a href="export_excel.php" class="btn btn-success">📊 Export Excel</a>
    </div>
</div>
</body>
</html>
