<?php
session_start();
include "integrasidatabase.php";

// Cek login
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

// Tentuin dashboard sesuai role
if ($_SESSION['role'] === 'admin') {
    $dashboard = 'dashboardadmin.php';
} elseif ($_SESSION['role'] === 'kasir') {
    $dashboard = 'dashboardkasir.php';
} else {
    $dashboard = 'login.php';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>History Transaksi Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">
    <h2 class="text-center mb-4">📄 History Transaksi Penjualan</h2>

    <!-- Tombol -->
    <div class="d-flex justify-content-center mb-3 gap-3">
        <a href="<?php echo $dashboard; ?>" class="btn btn-success">Kembali</a>
        <a href="hapus_transaksi.php?all=true" 
           onclick="return confirm('Yakin ingin menghapus semua transaksi?')" 
           class="btn btn-danger">Hapus Semua</a>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Jumlah</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!$koneksi) {
                            echo "<tr><td colspan='4' class='text-center text-danger'>Koneksi database gagal.</td></tr>";
                        } else {
                            $query = "SELECT * FROM transaksi_penjualan ORDER BY id DESC";
                            $result = mysqli_query($koneksi, $query);

                            if ($result && mysqli_num_rows($result) > 0) {
                                $no = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "
                                    <tr>
                                        <td class='text-center'>{$no}</td>
                                        <td>" . htmlspecialchars($row['nama_barang']) . "</td>
                                        <td class='text-center'>{$row['jumlah']}</td>
                                        <td class='text-center'>
                                            <a href='hapus_transaksi.php?id={$row['id']}' 
                                               onclick='return confirm(\"Yakin ingin menghapus transaksi ini?\")' 
                                               class='btn btn-sm btn-danger'>Hapus</a>
                                        </td>
                                    </tr>";
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted'>Belum ada transaksi.</td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
