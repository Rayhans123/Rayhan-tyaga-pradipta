<?php
session_start();
include '../includes/koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("ID produk tidak ditemukan.");
}

$id_produk = $_GET['id'];

// Ambil data produk untuk cek stok & info
$data = mysqli_query($conn, "SELECT * FROM products WHERE id='$id_produk'");
$p = mysqli_fetch_assoc($data);

if (!$p) { die("Produk tidak ditemukan."); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $jumlah = $_POST['jumlah'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // CEK VALIDASI STOK
    if ($jumlah > $p['stok']) {
        echo "<script>alert('Maaf, stok tidak mencukupi!'); window.location='checkout.php?id=$id_produk';</script>";
    } else {
        // Proses simpan pesanan
        $query = mysqli_query($conn, "INSERT INTO orders(user_id, product_id, jumlah, alamat, status) 
                                     VALUES('$user_id','$id_produk','$jumlah','$alamat', 'Pending')");

        if ($query) {
            // OPTIONAL: Kurangi stok produk secara otomatis
            mysqli_query($conn, "UPDATE products SET stok = stok - $jumlah WHERE id = '$id_produk'");
            
            header("Location:pesanan.php");
            exit();
        } else {
            die("Error: " . mysqli_error($conn));
        }
    }
}
?>

<div style="max-width:400px; margin:auto; border:1px solid #ddd; padding:20px; border-radius:10px;">
    <h2>Checkout</h2>
    <img src="../uploads/<?= $p['gambar']; ?>" width="100%"><br>
    <h3><?= $p['nama_produk']; ?></h3>
    <p>Harga: <b>Rp <?= number_format($p['harga']); ?></b></p>
    <p>Stok tersedia: <?= $p['stok']; ?></p>

    <form method="POST">
        <label>Jumlah Beli:</label><br>
        <input type="number" name="jumlah" min="1" max="<?= $p['stok']; ?>" required style="width:100%; padding:8px; margin:10px 0;"><br>
        
        <label>Alamat Pengiriman:</label><br>
        <textarea name="alamat" required style="width:100%; padding:8px; margin:10px 0;"></textarea><br>
        
        <button type="submit" style="background:#28a745; color:white; border:none; padding:10px; width:100%; border-radius:5px; cursor:pointer;">
            Konfirmasi Pesanan
        </button>
    </form>
    <br>
    <a href="dashboard.php">Kembali ke Katalog</a>
</div>