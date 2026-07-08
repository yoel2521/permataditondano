<?php
session_start();
require_once '../config/db.php';

if(isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([trim($_POST['username'])]);
    $user = $stmt->fetch();

    if($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">Login Sistem</h2>
        <?php if($error): ?>
            <div class="bg-red-100 text-red-600 p-3 rounded mb-4"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 mb-2 font-bold">Username</label>
                <input type="text" name="username" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-[#FF6200] outline-none" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 mb-2 font-bold">Password</label>
                <input type="password" name="password" class="w-full px-3 py-2 border rounded focus:ring-2 focus:ring-[#FF6200] outline-none" required>
            </div>
            <button type="submit" class="w-full bg-[#FF6200] text-white font-bold py-3 rounded hover:bg-[#FF8C00]">Masuk</button>
        </form>
    </div>
</body>
</html>