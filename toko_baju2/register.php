<?php
session_start();
include 'includes/koneksi.php';

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];

    // VALIDASI
    if ($username == "" || $password == "") {
        $error = "Semua field wajib diisi!";
    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password != $confirm) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        // CEK USERNAME
        $cek = $conn->prepare("SELECT id FROM users WHERE username=?");
        $cek->bind_param("s", $username);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // HASH PASSWORD
            $hash = password_hash($password, PASSWORD_BCRYPT);

            // SIMPAN
            $stmt = $conn->prepare("INSERT INTO users(username,password,role) VALUES(?,?, 'user')");
            $stmt->bind_param("ss", $username, $hash);

            if ($stmt->execute()) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan saat registrasi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box {
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
            width:300px;
            text-align:center;
        }

        input {
            width:100%;
            padding:10px;
            margin:10px 0;
        }

        button {
            width:100%;
            padding:10px;
            background:blue;
            color:white;
            border:none;
            cursor:pointer;
        }

        .error { color:red; }
        .success { color:green; }
    </style>
</head>

<body>

<div class="box">
    <h2>Register</h2>

    <?php if($error): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if($success): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="password" name="confirm" placeholder="Konfirmasi Password" required>
        <button type="submit">Daftar</button>
    </form>

    <br>
    <a href="index.php">← Kembali ke Login</a>
</div>

</body>
</html>