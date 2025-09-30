<?php
include 'integrasidatabase.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama_pelanggan'] ?? '';
  $no_hp = $_POST['no_hp'] ?? '';

  if (!empty($nama) && !empty($no_hp)) {
    $SQL = "SELECT * FROM pelanggan 
            WHERE nama_pelanggan='$nama' AND no_hp='$no_hp'";
    $result = mysqli_query($koneksi, $SQL);

    if (mysqli_num_rows($result) > 0) {
      $_SESSION['nama_pelanggan'] = $nama;
      header("Location: dashboardadmin.php");
      exit();
    } else {
      $error = "Login gagal! Data tidak ditemukan.";
    }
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
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-4">
            <h2 class="text-center mb-4">Form Login Pelanggan</h2>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
              <div class="mb-3">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
              </div>

              <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" required>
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
