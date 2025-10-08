<?php
include "integrasidatabase.php";

session_start();

if ($_SESSION['role'] == 'admin') {
    $dashboard = 'dashboardadmin.php';
} else if ($_SESSION['role'] == 'kasir') {
    $dashboard = 'dashboardkasir.php';
} 

// Generate ID transaksi baru jika belum ada di session
if (!isset($_SESSION['id_transaksi'])) {
    $_SESSION['id_transaksi'] = date('YmdHis');
}
$id_transaksi = $_SESSION['id_transaksi'];

// Ambil data stok barang
$data_barang = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");

// Generate ID transaksi baru jika belum ada di session
if (!isset($_SESSION['id_transaksi'])) {
    $_SESSION['id_transaksi'] = date('YmdHis');
}
$id_transaksi = $_SESSION['id_transaksi'];

// Ambil data stok produk untuk dropdown
$data_produk = mysqli_query($koneksi, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");

// Simpan data jika form disubmit
if (isset($_POST['simpan'])) {
    $nama_produk = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $jumlah_produk = intval($_POST['jumlah']);

    if (empty($jumlah_produk)) {
        $pesan = "<div class='alert alert-danger'>❌ Jumlah produk harus diisi.</div>";
    } elseif ($jumlah_produk <= 0) {
        $pesan = "<div class='alert alert-danger'>❌ Jumlah harus berupa angka positif.</div>";
    } else {
        // Cek stok produk
        $stok_query = mysqli_query($koneksi, "SELECT stok FROM produk WHERE nama_produk = '$nama_produk'");
        $stok_data = mysqli_fetch_assoc($stok_query);
        $stok_tersedia = $stok_data['stok'];

        if ($stok_tersedia < $jumlah_produk) {
            $pesan = "<div class='alert alert-warning'>⚠️ Stok tidak mencukupi. Tersedia: $stok_tersedia</div>";
        } else {
            // Masukkan transaksi baru
            $query = "INSERT INTO transaksi_penjualan (id_transaksi, nama_produk, jumlah) 
                      VALUES ('$id_transaksi', '$nama_produk', $jumlah_produk)";
            if (mysqli_query($koneksi, $query)) {
                // Update stok produk
                $sisa_stok = $stok_tersedia - $jumlah_produk;
                mysqli_query($koneksi, "UPDATE produk SET stok = $sisa_stok WHERE nama_produk = '$nama_produk'");
                $pesan = "<div class='alert alert-success'>✅ Pesanan berhasil dicatat!</div>";
            } else {
                $pesan = "<div class='alert alert-danger'>❌ Error: " . mysqli_error($koneksi) . "</div>";
            }
        }
    }
}

// Ambil data transaksi untuk ID ini
$data_transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi_penjualan WHERE id_transaksi = '$id_transaksi' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir - Transaksi Penjualan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-4">

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">

      <!-- Form Input Produk -->
      <div class="card shadow-lg border-0 mb-4">
        <div class="card-body">
          <h3 class="text-center text-primary mb-4">🧾 Transaksi Penjualan (Kasir)</h3>
          <?php if (isset($pesan)) echo $pesan; ?>

          <form method="post">
            <div class="mb-3">
              <label class="form-label">Nama Produk</label>
              <select name="nama_produk" class="form-select" required>
                <option value="" disabled selected>-- Pilih Produk --</option>
                <?php while ($produk = mysqli_fetch_assoc($data_produk)) : ?>
                  <option value="<?= htmlspecialchars($produk['nama_produk']) ?>">
                    <?= htmlspecialchars($produk['nama_produk']) ?> (Stok: <?= (int)$produk['stok'] ?>)
                  </option>
                <?php endwhile; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Jumlah</label>
              <input type="number" name="jumlah" class="form-control" placeholder="Masukkan jumlah" min="1" required>
            </div>

            <div class="d-grid">
              <button type="submit" name="simpan" class="btn btn-success">📝 Simpan Pesanan</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Tabel Transaksi -->
      <div class="card shadow-lg border-0">
        <div class="card-body">
          <h4 class="text-center text-primary mb-3">
            Daftar Produk (ID Transaksi: <?= htmlspecialchars($id_transaksi) ?>)
          </h4>

          <table class="table table-striped table-bordered align-middle">
            <thead class="table-success text-center">
              <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              while ($row = mysqli_fetch_assoc($data_transaksi)) {
                  echo "<tr>
                          <td class='text-center'>{$no}</td>
                          <td>" . htmlspecialchars($row['nama_produk']) . "</td>
                          <td class='text-center'>" . (int)$row['jumlah'] . "</td>
                          <td class='text-center'>
                            <a href='transaksi_penjualan.php?delete=" . (int)$row['id'] . "' 
                               class='btn btn-sm btn-outline-danger'
                               onclick='return confirm(\"Hapus item ini?\")'>Hapus</a>
                          </td>
                        </tr>";
                  $no++;
              }
              if ($no == 1) {
                  echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada transaksi.</td></tr>";
              }
              ?>
            </tbody>
          </table>

          <!-- Tombol -->
          <div class="d-flex justify-content-between mt-4">
            <a href="<?= $dashboard ?>" class="btn btn-outline-secondary">⬅ Kembali ke Dashboard</a>
            <form method="post" action="selesai_transaksi.php">
              <input type="hidden" name="id_transaksi" value="<?= htmlspecialchars($id_transaksi) ?>">
              <button type="submit" class="btn btn-primary">✅ Selesai & Cetak Struk</button>
            </form>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
