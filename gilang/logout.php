<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    unset($_SESSION['admin_id']);
    unset($_SESSION['nama_admin']);
} elseif (isset($_SESSION['pasien_id'])) {
    unset($_SESSION['pasien_id']);
    unset($_SESSION['nama_pasien']);
}
session_destroy();
header("Location: index.php");
exit();
?>
