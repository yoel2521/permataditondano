<?php
require_once '../config/db.php';

// Membuat ulang hash untuk 'admin123'
$password_baru = password_hash('admin123', PASSWORD_BCRYPT);

// Memasukkan paksa ke database
$pdo->query("UPDATE users SET password = '$password_baru' WHERE username = 'admin'");

echo "<h2>Berhasil! Password admin telah direset menjadi: <b>admin123</b></h2>";
echo "<a href='login.php'>Klik di sini untuk Login</a>";
?>