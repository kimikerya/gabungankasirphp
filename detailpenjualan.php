<?php
include "integrasidatabase.php";

session_start();

if ($_SESSION['role'] == 'admin') {
    $dashboard = 'dashboardadmin.php';
} else if ($_SESSION['role'] == 'kasir') {
    $dashboard = 'dashboardkasir.php';
} 

// 🧹 Hapus data
if (isset($_GET['id_hapus'])) {
    $id_hapus = (int) $_GET['id_hapus'];
    $hapus = mysqli_query($koneksi, "DELETE FROM produk WHERE produk_id = $id_hapus");
    if ($hapus) {
        $pesan = "<div class='alert alert-success text-center'>✅ Produk berhasil dihapus!</div>";
    } else {
        $pesan = "<div class='alert alert-danger text-center'>❌ Gagal menghapus: " . mysqli_error($koneksi) . "</div>";
    }
}

// 💾 Tambah produk baru
if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = (int) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    if ($harga <= 0 || $stok < 0) {
        $pesan = "<div class='alert alert-warning text-center'>⚠️ Harga atau stok tidak valid.</div>";
    } else {
        $query = "INSERT INTO produk (nama_produk, harga, stok, tanggal_input)
                  VALUES ('$nama', '$harga', '$stok', NOW())";
        if (mysqli_query($koneksi, $query)) {
            $pesan = "<div class='alert alert-success text-center'>✅ Produk berhasil ditambahkan!</div>";
        } else {
            $pesan = "<div class='alert alert-danger text-center'>❌ Gagal menambahkan: " . mysqli_error($koneksi) . "</div>";
        }
    }
}

// 🧾 Ambil semua produk
$result = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY produk_id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manajemen Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card shadow border-0 mb-4">
        <div class="card-body">
          <h3 class="text-center text-primary mb-3">📦 Tambah Produk Baru</h3>

          <?php if (isset($pesan)) echo $pesan; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Nama Produk</label>
              <input type="text" name="nama_produk" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Harga</label>
              <input type="number" name="harga" class="form-control" min="0" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Stok</label>
              <input type="number" name="stok" class="form-control" min="0" required>
            </div>
            <div class="d-grid">
              <button type="submit" name="simpan" class="btn btn-success">💾 Simpan</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card shadow border-0">
        <div class="card-body">
          <h4 class="text-center text-primary mb-3">📋 Daftar Produk</h4>

          <table class="table table-striped table-bordered align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Tanggal Input</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                  <tr>
                    <td><?= $row['produk_id'] ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                    <td><?= $row['stok'] ?></td>
                    <td><?= $row['tanggal_input'] ?></td>
                    <td>
                      <a href="?id_hapus=<?= $row['produk_id'] ?>" class="btn btn-sm btn-danger"
                         onclick="return confirm('Hapus produk <?= htmlspecialchars($row['nama_produk']) ?>?')">🗑️ Hapus</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="6" class="text-muted">Belum ada produk.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>

          <div class="d-grid">
            <a href="<?= $dashboard ?>" class="btn btn-outline-secondary mt-3">⬅ Kembali ke Dashboard</a>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
