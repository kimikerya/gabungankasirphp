<?php
include 'integrasidatabase.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama_pelanggan'];
  $alamat = $_POST['alamat_pelanggan'];
  $no_hp = $_POST['no_hp'];

  $SQL = "INSERT INTO pelanggan (nama_pelanggan, alamat_pelanggan, no_hp) 
          VALUES ('$nama', '$alamat', '$no_hp')";
  
  if (mysqli_query($koneksi, $SQL)) {
    echo "Pendaftaran berhasil! Silakan <a href='login.php'>login di sini</a>.";
  } else {
    echo "Error: " . mysqli_error($koneksi);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign up Pelanggan</title>
</head>
<body>
  <h2>Form Sign up Pelanggan</h2>
  <form method="POST">
    <label for="nama_pelanggan">Nama Pelanggan:</label>
    <input type="text" id="nama_pelanggan" name="nama_pelanggan" required>
    <br><br>

    <label for="alamat_pelanggan">Alamat:</label>
    <input type="text" id="alamat_pelanggan" name="alamat_pelanggan" required>
    <br><br>

    <label for="no_hp">No HP:</label>
    <input type="text" id="no_hp" name="no_hp" required>
    <br><br>

    <button type="submit">Sign up</button>
</body>
</html>