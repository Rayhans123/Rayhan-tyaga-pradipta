<?php
session_start();
include '../includes/koneksi.php';

$user_id = $_SESSION['user_id'];

$data = mysqli_query($conn, "
SELECT orders.*, products.nama_produk 
FROM orders 
JOIN products ON orders.product_id = products.id
WHERE user_id='$user_id'
");
?>

<h2>Pesanan Saya</h2>

<?php while($o = mysqli_fetch_assoc($data)): ?>
<div style="border:1px solid #ccc; margin:10px; padding:10px;">
    <h3><?= $o['nama_produk']; ?></h3>
    <p>Jumlah: <?= $o['jumlah']; ?></p>
    <p>Alamat: <?= $o['alamat']; ?></p>
    <p>Status: <?= $o['status']; ?></p>
</div>
<?php endwhile; ?>