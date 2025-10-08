<?php
include "integrasidatabase.php";

session_start(); 

if ($_SESSION['role'] == 'admin') {
    $dashboard = 'dashboardadmin.php';
} else if ($_SESSION['role'] == 'kasir') {
    $dashboard = 'dashboardkasir.php';
} 

if (isset($_POST['simpan'])) {
    $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat_pelanggan']);
    $no_hp  = mysqli_real_escape_string($koneksi, $_POST['no_hp_pelanggan']);

    $query = "INSERT INTO tb_pelanggan (
                nama_pelanggan, 
                alamat_pelanggan, 
                no_hp_pelanggan
              ) VALUES ('$nama','$alamat','$no_hp')";
    if (mysqli_query($koneksi, $query)) {
        $pesan = "<div class='alert alert-success mt-3'>✅ Pelanggan berhasil ditambahkan!</div>";
    } else {
        $pesan = "<div class='alert alert-danger mt-3'>❌ Error: " . mysqli_error($koneksi) . "</div>";
    }
}

// Ambil data pelanggan dari database
$data_pelanggan = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan ORDER BY id_pelanggan DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pendaftaran Pelanggan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body">
            <h3 class="text-center mb-4 text-primary">Form Pendaftaran Pelanggan</h3>

            <form method="post">
              <div class="mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Alamat Pelanggan</label>
                <textarea name="alamat_pelanggan" class="form-control" rows="3"></textarea>
              </div>

              <div class="mb-3">
                <label class="form-label">No HP Pelanggan</label>
                <input type="text" name="no_hp_pelanggan" class="form-control">
              </div>

              <div class="d-grid">
                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
              </div>
            </form>

            <?php if (isset($pesan)) echo $pesan; ?>

            <div class="mt-3 text-center">
              <a href="<?= $dashboard ?>" class="btn btn-outline-secondary btn-sm">⬅ Kembali ke Dashboard</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- tabel pelanggan -->
    <div class="row justify-content-center mt-5">
      <div class="col-md-10">
        <div class="card shadow-lg border-0 rounded-3">
          <div class="card-body">
            <h4 class="mb-3 text-center text-primary">Daftar Pelanggan Terdaftar</h4>

            <table class="table table-hover table-bordered align-middle">
              <thead class="table-success text-center">
                <tr>
                  <th scope="col">No</th>
                  <th scope="col">Nama Pelanggan</th>
                  <th scope="col">Alamat</th>
                  <th scope="col">No HP</th>
                  <th scope="col">Tanggal Daftar</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($data_pelanggan) > 0) {
                  while ($pelanggan = mysqli_fetch_assoc($data_pelanggan)) {
                    echo "<tr>";
                    echo "<td class='text-center'>$no</td>";
                    echo "<td>" . htmlspecialchars($pelanggan['nama_pelanggan']) . "</td>";
                    echo "<td>" . htmlspecialchars($pelanggan['alamat_pelanggan']) . "</td>";
                    echo "<td>" . htmlspecialchars($pelanggan['no_hp_pelanggan']) . "</td>";
                    echo "<td class='text-center'>" . htmlspecialchars($pelanggan['create_at_pelanggan']) . "</td>";
                    echo "</tr>";
                    $no++;
                  }
                } else {
                  echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data pelanggan.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
