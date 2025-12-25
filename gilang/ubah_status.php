<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Update status menjadi LUNAS
    mysqli_query($conn, "UPDATE tagihan SET status='Lunas' WHERE id=$id");

    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>

    <script>
        Swal.fire({
            title: 'Berhasil! 🎉',
            html: 'Status tagihan telah diubah menjadi <b>LUNAS</b>.<br>Apakah Anda ingin menghapus tagihan ini?',
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Tidak, Kembali'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "hapus_tagihan.php?id=<?= $id ?>";
            } else {
                window.location.href = "dashboard_admin.php";
            }
        });
    </script>

    </body>
    </html>
    <?php

} else {
    header("Location: dashboard_admin.php");
    exit();
}
?>
