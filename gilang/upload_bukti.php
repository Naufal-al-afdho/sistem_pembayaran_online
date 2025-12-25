<?php
include 'config.php';
session_start();

// Pastikan pasien login
if (!isset($_SESSION['pasien_id'])) {
    header("Location: index.php");
    exit();
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Upload Bukti Pembayaran</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_tagihan = intval($_POST['id_tagihan']);
    $folder = "uploads/";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    // Validasi file
    if (!isset($_FILES['bukti']) || $_FILES['bukti']['error'] !== 0) {
        echo "<script>
            Swal.fire('Gagal!', 'File tidak terbaca.', 'error')
            .then(()=> window.location.href='dashboard_pasien.php');
        </script>";
        exit();
    }

    $allowed = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!in_array($_FILES['bukti']['type'], $allowed)) {
        echo "<script>
            Swal.fire('Format Salah!', 'Hanya boleh upload JPG atau PNG.', 'warning')
            .then(()=> window.location.href='dashboard_pasien.php');
        </script>";
        exit();
    }

    // Nama file unik
    $ext = pathinfo($_FILES["bukti"]["name"], PATHINFO_EXTENSION);
    $fileName = time() . "_" . rand(10000, 99999) . "." . $ext;

    $targetFile = $folder . $fileName;

    if (move_uploaded_file($_FILES["bukti"]["tmp_name"], $targetFile)) {

        // Update database
        $update = mysqli_query($conn,
            "UPDATE tagihan 
             SET bukti_pembayaran='$fileName', 
                 status='Sedang Diproses'
             WHERE id = $id_tagihan"
        );

        if ($update) {
            echo "<script>
                Swal.fire({
                    title: '🎉 Upload Berhasil!',
                    html: '<b>Bukti pembayaran berhasil dikirim.</b><br>Silakan tunggu admin memverifikasi.',
                    icon: 'success',
                    confirmButtonColor: '#28a745',
                }).then(() => {
                    window.location.href='dashboard_pasien.php';
                });
            </script>";
        } else {
            echo "<script>
                Swal.fire('Gagal!', 'Kesalahan pada database.', 'error')
                .then(()=> window.location.href='dashboard_pasien.php');
            </script>";
        }

    } else {
        echo "<script>
            Swal.fire('Gagal!', 'Upload file gagal.', 'error')
            .then(()=> window.location.href='dashboard_pasien.php');
        </script>";
    }
}
?>

</body>
</html>
