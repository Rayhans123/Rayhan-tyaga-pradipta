<?php
session_start();
include '../includes/koneksi.php';

if ($_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit();
}


$data = mysqli_query($conn, "SELECT * FROM products");
?>

<h2>Dashboard Admin</h2>
<a href="tambah_produk.php">Tambah Produk</a>
<a href="../logout.php" style="float:right; margin:10px;">Logout</a>

<?php while($p = mysqli_fetch_assoc($data)): ?>
<div>
    <h3><?= $p['nama_produk'] ?></h3>
    <p>Rp <?= $p['harga'] ?></p>
    <a href="edit_produk.php?id=<?= $p['id'] ?>">Edit</a>
    <a href="delete_produk.php?id=<?= $p['id'] ?>">Hapus</a>
</div>
<?php endwhile; ?>