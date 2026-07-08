<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';

$pesan = '';
$tipe = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $user_pass = $stmt->fetchColumn();

    if(password_verify($_POST['plama'], $user_pass)) {
        if($_POST['pbaru'] === $_POST['pkonf']) {
            $hash = password_hash($_POST['pbaru'], PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET password = ? WHERE id = ?")->execute([$hash, $_SESSION['admin_id']]);
            $pesan = "Password berhasil diperbarui!";
            $tipe = "success";
        } else {
            $pesan = "Password baru dan konfirmasi tidak cocok!";
            $tipe = "error";
        }
    } else {
        $pesan = "Password lama salah!";
        $tipe = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ganti Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="ml-64 flex-1 p-8 min-h-screen">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Ubah Kata Sandi</h1>
        <div class="bg-white p-8 rounded-xl shadow max-w-md">
            <?php if($pesan && $tipe == 'success') echo "<div class='bg-green-100 text-green-700 p-3 rounded mb-4'>$pesan</div>"; ?>
            <?php if($pesan && $tipe == 'error') echo "<div class='bg-red-100 text-red-700 p-3 rounded mb-4'>$pesan</div>"; ?>
            
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block mb-1 font-bold text-gray-700 text-sm">Password Lama</label>
                    <input type="password" name="plama" required class="w-full border p-3 rounded outline-none focus:ring-2 focus:ring-[#FF6200]">
                </div>
                <div>
                    <label class="block mb-1 font-bold text-gray-700 text-sm">Password Baru</label>
                    <input type="password" name="pbaru" required class="w-full border p-3 rounded outline-none focus:ring-2 focus:ring-[#FF6200]">
                </div>
                <div>
                    <label class="block mb-1 font-bold text-gray-700 text-sm">Konfirmasi Password Baru</label>
                    <input type="password" name="pkonf" required class="w-full border p-3 rounded outline-none focus:ring-2 focus:ring-[#FF6200]">
                </div>
                <button type="submit" class="w-full bg-[#FF6200] text-white py-3 rounded font-bold hover:bg-[#FF8C00]">Ubah Sandi</button>
            </form>
        </div>
    </main>
</body>
</html>