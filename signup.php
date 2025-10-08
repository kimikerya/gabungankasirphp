<?php
include 'integrasidatabase.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // bersihin input dan escape supaya agak lebih aman
  $nama   = mysqli_real_escape_string($koneksi, trim($_POST['nama_user'] ?? ''));
  $alamat = mysqli_real_escape_string($koneksi, trim($_POST['alamat_user'] ?? ''));
  $password = mysqli_real_escape_string($koneksi, trim($_POST['password_user'] ?? ''));
  $no_hp  = mysqli_real_escape_string($koneksi, trim($_POST['no_hp_user'] ?? ''));
  $role   = mysqli_real_escape_string($koneksi, trim($_POST['role'] ?? ''));

  // cek biar gak masuk data kosong
  if (!empty($nama) && !empty($alamat) && !empty($password) && !empty($no_hp) && !empty($role)) {

    // NOTE: ini menyimpan password plaintext (sesuai permintaan).
    // Kalau nanti mau aman, balik lagi pake password_hash().
    $SQL = "INSERT INTO `user` (`nama_user`, `alamat_user`, `password_user`, `no_hp_user`, `role`)
            VALUES ('$nama', '$alamat', '$password', '$no_hp', '$role')";

    if (mysqli_query($koneksi, $SQL)) {
      $success = "Pendaftaran berhasil! <a href='login.php' class='alert-link'>Login di sini</a>";
    } else {
      $error = "Error: " . mysqli_error($koneksi);
    }
  } else {
    $error = "Semua field wajib diisi!";
  }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sign Up Pengguna</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-4">
            <h2 class="text-center mb-4">Form Sign Up</h2>

            <?php if (!empty($success)): ?>
              <div class="alert alert-success"><?php echo $success; ?></div>
            <?php elseif (!empty($error)): ?>
              <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
              <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama_user" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Alamat</label>
                <input type="text" class="form-control" name="alamat_user" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" name="password_user" required>
              </div>

              <div class="mb-3">
                <label class="form-label">No HP</label>
                <input type="text" class="form-control" name="no_hp_user" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Role</label>
                <select class="form-select" name="role" required>
                  <option value="" selected disabled>Pilih Role</option>
                  <option value="admin">Admin</option>
                  <option value="kasir">Kasir</option>
                </select>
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
