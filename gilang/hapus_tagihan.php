<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Pastikan data tagihan benar-benar ada
    $cek = mysqli_query($conn, "SELECT id FROM tagihan WHERE id=$id LIMIT 1");
    if (mysqli_num_rows($cek) === 0) {
        echo "<script>
            alert('⚠️ Tagihan tidak ditemukan!');
            window.location.href='dashboard_admin.php';
        </script>";
        exit();
    }

    // Jalankan query hapus
    $hapus = mysqli_query($conn, "DELETE FROM tagihan WHERE id=$id");

    if ($hapus) {
        echo "<script>
            alert('✅ Tagihan berhasil dihapus!');
            window.location.href='dashboard_admin.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Gagal menghapus tagihan!');
            window.location.href='dashboard_admin.php';
        </script>";
    }
} else {
    header("Location: dashboard_admin.php");
    exit();
}
?>
