<?php
session_start();

// Hapus semua variabel session
session_unset();

// Hancurkan session dari server
session_destroy();

// Arahkan kembali ke halaman login
<<<<<<< HEAD
header("Location: index.php");
=======
header("Location: auth.php");
>>>>>>> origin/main
exit();
?>