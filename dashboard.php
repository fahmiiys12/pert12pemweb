<?php
session_start();

// Validasi session: Cegah akses jika belum login
if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

require 'koneksi.php';

$isAdmin = ($_SESSION['nama'] === 'admin');
$hapus_msg = "";

if ($isAdmin && isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($delete_id > 0) {
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        if ($stmt->execute()) {
            $hapus_msg = "Data user dengan ID $delete_id berhasil dihapus.";
        } else {
            $hapus_msg = "Gagal menghapus data: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
        header("Location: dashboard.php?msg=" . urlencode($hapus_msg));
        exit();
    }
}

if (isset($_GET['msg'])) {
    $hapus_msg = $_GET['msg'];
}

$users = [];
if ($isAdmin) {
    $stmt = $conn->prepare("SELECT id, nama FROM users ORDER BY id ASC");
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f3f4f6; margin: 0; padding: 20px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); max-width: 900px; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f8fafc; }
        .actions a { margin-right: 8px; padding: 6px 12px; border-radius: 4px; text-decoration: none; color: #fff; }
        .edit-btn { background: #0d6efd; }
        .delete-btn { background: #dc3545; }
        .logout-btn { background: #6c757d; }
        .message { margin-top: 10px; padding: 10px; border-radius: 6px; background: #e2f0d9; color: #264d0d; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Selamat Datang di Dashboard</h2>
        <p>Halo, <strong><?php echo htmlspecialchars($_SESSION['nama']); ?></strong>!</p>
        <p><a href="logout.php"><button class="logout-btn">Logout</button></a></p>

        <?php if (!empty($hapus_msg)): ?>
            <div class="message"><?php echo htmlspecialchars($hapus_msg); ?></div>
        <?php endif; ?>

        <?php if ($isAdmin): ?>
            <h3>Manajemen Pengguna</h3>
            <p>Hanya admin dapat melihat dan mengelola data pengguna.</p>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['nama']); ?></td>
                            <td class="actions">
                                <a class="edit-btn" href="edit.php?id=<?php echo urlencode($user['id']); ?>">Edit</a>
                                <a class="delete-btn" href="dashboard.php?delete_id=<?php echo urlencode($user['id']); ?>" onclick="return confirm('Hapus user ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Ini adalah halaman dashboard reguler. Fitur manajemen data hanya tersedia untuk admin.</p>
        <?php endif; ?>
    </div>
</body>
</html>
