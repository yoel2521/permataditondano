<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';
require_once '../config/functions.php';

if(isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM kontak_messages WHERE id=?")->execute([(int)$_GET['delete']]);
    header("Location: pesan.php");
    exit;
}

$pesan = $pdo->query("SELECT * FROM kontak_messages ORDER BY tanggal DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pesan Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="ml-64 flex-1 p-8 min-h-screen">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Kotak Masuk</h1>
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="p-4 text-gray-600">Pengirim</th>
                        <th class="p-4 text-gray-600 w-1/2">Isi Pesan</th>
                        <th class="p-4 text-gray-600 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($pesan)) echo '<tr><td colspan="3" class="p-4 text-center text-gray-500">Belum ada pesan.</td></tr>'; ?>
                    <?php foreach($pesan as $row): ?>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="p-4">
                            <div class="font-bold text-gray-800"><?= escape($row['nama']) ?></div>
                            <div class="text-sm text-[#FF6200]"><?= escape($row['email']) ?></div>
                            <div class="text-xs text-gray-400 mt-1"><?= date('d M Y H:i', strtotime($row['tanggal'])) ?></div>
                        </td>
                        <td class="p-4 text-gray-600 text-sm"><?= nl2br(escape($row['pesan'])) ?></td>
                        <td class="p-4 text-center">
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus pesan?')" class="text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>