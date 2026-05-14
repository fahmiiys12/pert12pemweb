<?php
session_start();

// Cek apakah user sudah login
if (isset($_SESSION['nama'])) {
    header("Location: dashboard.php");
    exit();
}

require 'koneksi.php';
$pesan = "";
$tipe_pesan = ""; // Untuk menentukan warna pesan (merah/hijau)

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- Logika Registrasi ---
    if (isset($_POST['register'])) {
        $nama = trim($_POST['nama']);
        $password = $_POST['password'];

        if (empty($nama) || empty($password)) {
            $pesan = "Validasi Gagal: Nama dan password wajib diisi.";
            $tipe_pesan = "error";
        } elseif (strlen($password) < 6) {
            $pesan = "Validasi Gagal: Password minimal 6 karakter.";
            $tipe_pesan = "error";
        } else {
            $stmt_check = $conn->prepare("SELECT id FROM users WHERE nama = ?");
            $stmt_check->bind_param("s", $nama);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows > 0) {
                $pesan = "Registrasi Gagal: Nama sudah terdaftar.";
                $tipe_pesan = "error";
            } else {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $conn->prepare("INSERT INTO users (nama, password) VALUES (?, ?)");
                $stmt->bind_param("ss", $nama, $hashed_password);

                if ($stmt->execute()) {
                    $pesan = "Registrasi Berhasil. Silakan login.";
                    $tipe_pesan = "success";
                } else {
                    $pesan = "Kesalahan Server: " . $stmt->error;
                    $tipe_pesan = "error";
                }
                $stmt->close();
            }
            $stmt_check->close();
        }
    }

    // --- Logika Login ---
    if (isset($_POST['login'])) {
        $nama = trim($_POST['nama']);
        $password = $_POST['password'];

        if (empty($nama) || empty($password)) {
            $pesan = "Validasi Gagal: Nama dan password wajib diisi.";
            $tipe_pesan = "error";
        } else {
            $stmt = $conn->prepare("SELECT password FROM users WHERE nama = ?");
            $stmt->bind_param("s", $nama);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($hashed_password);
                $stmt->fetch();

                if (password_verify($password, $hashed_password)) {
                    $_SESSION['nama'] = $nama;
                    header("Location: dashboard.php");
                    exit();
                } else {
                    $pesan = "Login Gagal: Password salah.";
                    $tipe_pesan = "error";
                }
            } else {
                $pesan = "Login Gagal: Pengguna tidak ditemukan.";
                $tipe_pesan = "error";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Login & Register</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #28a745; border: none; color: white; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button[name="login"] { background-color: #007bff; }
        button:hover { opacity: 0.9; }
        .alert { padding: 10px; border-radius: 4px; margin-bottom: 20px; text-align: center; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        hr { border: 0; border-top: 1px solid #eee; margin: 20px 0; }
    </style>
</head>
<body>

<div class="container">
    <?php if ($pesan != ""): ?>
        <div class="alert <?= $tipe_pesan ?>"><?= $pesan ?></div>
    <?php endif; ?>

    <h2>Registrasi</h2>
    <form method="POST" action="">
        <input type="text" name="nama" placeholder="Nama Pengguna" required>
        <input type="password" name="password" placeholder="Password (Min. 6 Karakter)" required>
        <button type="submit" name="register">Daftar Akun</button>
    </form>

    <hr>

    <h2>Login</h2>
    <form method="POST" action="">
        <input type="text" name="nama" placeholder="Nama Pengguna" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Masuk Sekarang</button>
    </form>
</div>

</body>
</html>