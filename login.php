<?php
include 'integrasidatabase.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama_pelanggan'];
  $no_hp = $_POST['no_hp'];

  $SQL = "SELECT * FROM pelanggan 
          WHERE nama_pelanggan='$nama' AND no_hp='$no_hp'";
  $result = mysqli_query($koneksi, $SQL);

  if (mysqli_num_rows($result) > 0) {
    $_SESSION['nama_pelanggan'] = $nama;
    echo "Login berhasil! selamat datang," . $nama;
    // Contoh redirect ke dashboard.php
    // header("Location: dashboard.php");
    // exit();
  } else {
    echo "Login gagal! Data tidak ditemukan.";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Pelanggan</title>
</head>
<body>
  <h2>Form Login Pelanggan</h2>
  <form method="POST">
    <label for="nama_pelanggan">Nama Pelanggan:</label>
    <input type="text" id="nama_pelanggan" name="nama_pelanggan" required>
    <br><br>

    <label for="no_hp">No HP:</label>
    <input type="text" id="no_hp" name="no_hp" required>
    <br><br>

    <button type="submit">Login</button>
    <br><br>
    <a href="signup.php">Belum punya akun? Register di sini</a>
  </form>
</body>
</html>