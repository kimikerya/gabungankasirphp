<?php
include 'integrasidatabase.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama   = $_POST['nama_pelanggan'];
  $alamat = $_POST['alamat_pelanggan'];
  $no_hp  = $_POST['no_hp'];

  $SQL = "INSERT INTO pelanggan (nama_pelanggan, alamat_pelanggan, no_hp) 
          VALUES ('$nama', '$alamat', '$no_hp')";
  
  if (mysqli_query($koneksi, $SQL)) {
    $success = "Pendaftaran berhasil! <a href='login.php'>Login di sini</a>";
  } else {
    $error = "Error: " . mysqli_error($koneksi);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign up Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-4">
            <h2 class="text-center mb-4">Form Sign Up Pelanggan</h2>

            <?php if (!empty($success)): ?>
              <div class="alert alert-success"><?php echo $success; ?></div>
            <?php elseif (!empty($error)): ?>
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
              <div class="mb-3">
                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" required>
              </div>

              <div class="mb-3">
                <label for="alamat_pelanggan" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat_pelanggan" name="alamat_pelanggan" required>
              </div>

              <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" required>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-success">Sign Up</button>
              </div>
            </form>

            <p class="mt-3 text-center">
              Sudah punya akun? <a class="text-decoration-none" href="login.php">Login di sini</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
