<?php
include '../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    // 🔥 ambil gambar
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $folder = "../uploads/";
    $path = $folder . $gambar;

    // upload gambar
    move_uploaded_file($tmp, $path);

    // simpan ke database
    mysqli_query($conn, "INSERT INTO products(nama_produk,harga,stok,deskripsi,gambar)
    VALUES('$nama','$harga','$stok','$deskripsi','$gambar')");

    header("Location: dashboard.php");
}
?>

<h2>Tambah Produk</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="nama" placeholder="Nama Produk" required><br>
    <input type="number" name="harga" placeholder="Harga" required><br>
    <input type="number" name="stok" placeholder="Stok" required><br>
    <textarea name="deskripsi" placeholder="Deskripsi"></textarea><br>

    <!-- 🔥 upload gambar -->
    <input type="file" name="gambar" accept="image/*" required><br>

    <button type="submit">Tambah</button>
</form>