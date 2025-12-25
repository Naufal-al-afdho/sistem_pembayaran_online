<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pasien | Klinik Sehat Terpadu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg">
        <div class="card-header bg-primary text-white text-center">
          <h4>Registrasi Pasien Baru</h4>
        </div>
        <div class="card-body">
          <form method="POST">
            <div class="mb-3">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Alamat</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
              <label>No. Telepon</label>
              <input type="text" name="no_telepon" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="register" class="btn btn-primary w-100">Daftar</button>
          </form>

          <?php
          if (isset($_POST['register'])) {
              $nama = $_POST['nama'];
              $alamat = $_POST['alamat'];
              $telp = $_POST['no_telepon'];
              $email = $_POST['email'];
              $pass = $_POST['password'];

              $cek = mysqli_query($conn, "SELECT * FROM pasien WHERE email='$email'");
              if (mysqli_num_rows($cek) == 0) {
                  mysqli_query($conn, "INSERT INTO pasien (nama, alamat, no_telepon, email, password)
                                       VALUES ('$nama','$alamat','$telp','$email','$pass')");
                  echo "<div class='alert alert-success mt-3'>Registrasi berhasil! Silakan <a href='index.php'>login</a>.</div>";
              } else {
                  echo "<div class='alert alert-warning mt-3'>Email sudah terdaftar!</div>";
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
