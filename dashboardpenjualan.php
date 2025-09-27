<?php include "integrasidatabase.php"; ?>

<!DOCTYPE html>
<html lang="id">

<head>
<meta charset="UTF-8">
<title>dashboard-penjualan</title>
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100 font-sans">
<header class="bg-green-600 text-white p-6 text-center">
<h1 class="text-3x1 font-bold">Produk UMKM</h1>
<p>Dukung produk lokal dengan kualitas terbaik</p>
</header>
<main class="container mx-auto mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">

<?php
$query = "SELECT * FROM produk"; $result = mysqli_query($koneksi, $query);
while ($row = mysqli_fetch_assoc ($result)) {
?>

<div class="bg-white rounded-2x1 shadow-lg p-4">
<h2 class="text-x1 font-semibold mb-2"><?php echo $row['nama_produk']; ?></h2>
<p class="text-gray-600 mb-2">Rp <?php echo number_format ($row['harga'], 0,',', '.'); ?></p> <p class="text-sm text-gray-500"><?php echo $row['deskripsi']; ?></p>
<button class="mt-3 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-x1">Beli</button>
<?php } ?>

</main>
<footer class="bg-gray-800 text-white text-center p-4 mt-8"> <p>&copy; <?php echo date("Y"); ?> UMKM Lokal. A11 Rights Reserved.</p>
</footer>
</body>
</html>