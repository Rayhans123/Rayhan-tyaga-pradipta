<?php
session_start();
include '../includes/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM products");
?>

<h2 style="text-align:center;">Katalog Produk</h2>
<div style="text-align:center; margin-bottom: 20px;">
    <a href="pesanan.php">Lihat Pesanan Saya</a> | 
    <a href="../logout.php" style="color:red;">Logout</a>
</div>

<div style="display:flex; flex-wrap:wrap; justify-content:center;">

<?php while($p = mysqli_fetch_assoc($data)): ?>
<div style="border:1px solid #ccc; padding:15px; margin:10px; width:220px; text-align:center; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
    
    <img src="../uploads/<?= $p['gambar']; ?>" 
         style="width:100%; height:150px; object-fit:cover; border-radius:5px;"><br><br>

    <h3 style="margin:5px 0;"><?= $p['nama_produk'] ?></h3>

    <p style="color:orange; font-weight:bold; font-size:1.1em;">
        Rp <?= number_format($p['harga'], 0, ',', '.'); ?>
    </p>

    <p style="font-size:0.9em; color:#666;">Stok tersedia: <?= $p['stok'] ?></p>

    <a href="checkout.php?id=<?= $p['id']; ?>">
        <button style="background-color:#28a745; color:white; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; width:100%;">
            Beli Sekarang
        </button>
    </a>
</div>
<?php endwhile; ?>

</div>