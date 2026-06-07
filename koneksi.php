<?php

$host = "localhost";
$username = "root";
$password = "";
<<<<<<< HEAD
$database = "praktikum_crud";
=======
$database = "praktikum_login";
>>>>>>> origin/main

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
<<<<<<< HEAD
}

// Pastikan tabel users ada agar login dan registrasi bisa berjalan
$createTableSql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if (!$conn->query($createTableSql)) {
    die("Gagal membuat atau memeriksa tabel users: " . $conn->error);
}

// Buat akun admin default jika belum ada
$adminNama = 'admin';
$adminPasswordPlain = 'admin123';
$stmtAdmin = $conn->prepare("SELECT id FROM users WHERE nama = ?");
$stmtAdmin->bind_param('s', $adminNama);
$stmtAdmin->execute();
$stmtAdmin->store_result();

if ($stmtAdmin->num_rows === 0) {
    $hashedAdminPassword = password_hash($adminPasswordPlain, PASSWORD_BCRYPT);
    $stmtInsertAdmin = $conn->prepare("INSERT INTO users (nama, password) VALUES (?, ?)");
    $stmtInsertAdmin->bind_param('ss', $adminNama, $hashedAdminPassword);
    $stmtInsertAdmin->execute();
    $stmtInsertAdmin->close();
}

$stmtAdmin->close();
=======
}
>>>>>>> origin/main
