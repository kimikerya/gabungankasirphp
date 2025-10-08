<?php
include 'integrasidatabase.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama_user'] ?? '';
  $password = $_POST['password_user'] ?? '';

  if (!empty($nama) && !empty($password)) {
    $SQL = "SELECT * FROM user WHERE nama_user='$nama'";
    $result = mysqli_query($koneksi, $SQL);

    if ($result && mysqli_num_rows($result) > 0) {
      $data = mysqli_fetch_assoc($result);

    if ($password === $data['password_user']) {
      $_SESSION['nama_user'] = $data['nama_user'];
      $_SESSION['role'] = $data['role'];

    if ($data['role'] == 'admin') {
      header("Location: dashboardadmin.php");
  } else {
    header("Location: dashboardkasir.php");
  }
  exit();
  }   else {
    $error = "Password salah bre!";
  }

    } else {
      $error = "Nama tidak ditemukan!";
    }
  } else {
    $error = "Isi semua field dulu bre!";
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<?php if (isset($_GET['msg'])): ?>
  <?php if ($_GET['msg'] == "belum_login"): ?>
    <div class="alert alert-warning text-center">
      ⚠️ Lu belum login, silakan login dulu bre!
    </div>
  <?php elseif ($_GET['msg'] == "logout"): ?>
    <div class="alert alert-success text-center">
      ✅ Logout berhasil.
    </div>
  <?php endif; ?>
<?php endif; ?>

<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-4">
            <h2 class="text-center mb-4">Form Login </h2>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
              <div class="mb-3">
                <label for="nama_user" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama_user" name="nama_user" required>
              </div>

              <div class="mb-3">
                <label for="password_user" class="form-label">Password</label>
                <input type="password" class="form-control" id="password_user" name="password_user" required>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
              </div>
            </form>

            <p class="mt-3 text-center">
              Belum punya akun? <a class="text-decoration-none" href="signup.php">Register di sini</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
