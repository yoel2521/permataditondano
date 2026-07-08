<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="ml-64 flex-1 p-8 min-h-screen">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Dashboard Overview</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-[#FF6200]">
                <h3 class="text-gray-500 font-semibold mb-2">Total Berita Dipublikasi</h3>
                <p class="text-4xl font-bold text-gray-800"><?= $pdo->query("SELECT COUNT(*) FROM berita")->fetchColumn(); ?></p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-600">
                <h3 class="text-gray-500 font-semibold mb-2">Pesan Belum Terbaca</h3>
                <p class="text-4xl font-bold text-gray-800"><?= $pdo->query("SELECT COUNT(*) FROM kontak_messages")->fetchColumn(); ?></p>
            </div>
        </div>
    </main>
</body>
</html>