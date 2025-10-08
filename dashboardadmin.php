<?php 
include "integrasidatabase.php";
session_start();

if (!isset($_SESSION['nama_user']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?msg=belum_login");
  exit();
}

if (isset($_GET['logout'])) {
  session_unset();
  session_destroy();
  header("Location: login.php?msg=logout");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body p-4 text-center">
            <h2 class="mb-4">Dashboard Admin</h2>

            <!-- tabel rapi, gak dobel -->
            <table class="table table-borderless mb-0">
              <tr>
                <td><a href="daftarpelanggan.php" class="btn btn-primary rounded-pill w-100">Daftar Pelanggan</a></td>
              </tr>
              <tr>
                <td><a href="transaksipenjualan.php" class="btn btn-success rounded-pill w-100">Transaksi Penjualan</a></td>
              </tr>
              <tr>
                <td><a href="detailpenjualan.php" class="btn btn-primary rounded-pill w-100">Stok Barang</a></td>
              </tr>
              <tr>
                <td><a href="historypembelanjaan.php" class="btn btn-warning rounded-pill w-100">History Penjualan</a></td>
              </tr>
            </table>
          </div>

          <!-- tombol logout -->
          <div class="card-footer text-start bg-white border-0">
            <a href="dashboardadmin.php?logout=true" class="btn btn-danger rounded-pill px-4">Log out</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
