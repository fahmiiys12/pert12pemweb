<?php
session_start();

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin') {
    header('Location: dashboard.php');
    exit();
}

require 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: dashboard.php');
    exit();
}

$error = '';

$stmt = $conn->prepare('SELECT id, nama FROM users WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $password === '') {
        $error = 'Nama dan password baru wajib diisi.';
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare('UPDATE users SET nama = ?, password = ? WHERE id = ?');
        $stmt->bind_param('ssi', $nama, $hashed_password, $id);
        if ($stmt->execute()) {
            $stmt->close();
            header('Location: dashboard.php');
            exit();
        }
        $error = 'Gagal memperbarui data: ' . htmlspecialchars($stmt->error);
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 480px; margin: auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { margin-top: 16px; width: 100%; padding: 10px; background-color: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { margin-top: 12px; padding: 10px; background: #f8d7da; color: #842029; border: 1px solid #f5c2c7; border-radius: 4px; }
        .back-link { display: inline-block; margin-top: 16px; text-decoration: none; color: #0d6efd; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Pengguna</h2>
        <?php if ($error !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="edit.php?id=<?php echo urlencode($id); ?>">
            <label for="nama">Nama Lama</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>

            <label for="password">Password Baru</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password baru" required>

            <button type="submit">Simpan Perubahan</button>
        </form>

        <a class="back-link" href="dashboard.php">Kembali ke Dashboard</a>
    </div>
</body>
</html>
