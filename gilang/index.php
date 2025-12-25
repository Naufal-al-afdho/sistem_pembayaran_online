<?php
session_start();
include 'config.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    // Cek pasien
    $q1 = mysqli_query($conn, "SELECT * FROM pasien WHERE email='$email' AND password='$pass'");
    if (mysqli_num_rows($q1) > 0) {
        $p = mysqli_fetch_assoc($q1);
        $_SESSION['pasien_id'] = $p['id'];
        $_SESSION['nama_pasien'] = $p['nama'];
        header("Location: dashboard_pasien.php");
        exit();
    }

    // Cek admin
    $q2 = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' AND password='$pass'");
    if (mysqli_num_rows($q2) > 0) {
        $a = mysqli_fetch_assoc($q2);
        $_SESSION['admin_id'] = $a['id'];
        $_SESSION['nama_admin'] = $a['nama_admin'];
        header("Location: dashboard_admin.php");
        exit();
    }

    echo "<div class='alert alert-danger text-center mt-3'>Email atau password salah!</div>";
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login | Klinik Sehat Terpadu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-lg">
        <div class="card-header text-center bg-primary text-white">
          <h4><b>Klinik Sehat Terpadu</b></h4>
          <small>Login Akun</small>
        </div>
        <div class="card-body">
          <form action="" method="POST">
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3 text-center">
              <button type="submit" name="login" class="btn btn-primary w-100">Masuk</button>
            </div>
            <p class="text-center">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
          </form>

          <?php
          if (isset($_POST['login'])) {
              $email = $_POST['email'];
              $pass  = $_POST['password'];
              
              $q1 = mysqli_query($conn, "SELECT * FROM pasien WHERE email='$email' AND password='$pass'");
              $q2 = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email' AND password='$pass'");
              
              if (mysqli_num_rows($q1) > 0) {
                  $data = mysqli_fetch_assoc($q1);
                  $_SESSION['pasien_id'] = $data['id'];
                  header('Location: dashboard_pasien.php');
              } elseif (mysqli_num_rows($q2) > 0) {
                  $data = mysqli_fetch_assoc($q2);
                  $_SESSION['admin_id'] = $data['id'];
                  header('Location: dashboard_admin.php');
              } else {
                  echo "<div class='alert alert-danger text-center'>Email atau Password salah!</div>";
              }
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
