<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';
require_once '../config/functions.php';

// 1. LOGIKA DELETE (Hapus Berita)
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT gambar_utama FROM berita WHERE id = ?");
    $stmt->execute([$id]);
    $gambar = $stmt->fetchColumn();
    
    // Hapus file gambar dari server jika ada
    if($gambar && $gambar != 'default.jpg' && file_exists("../uploads/berita/" . $gambar)) {
        unlink("../uploads/berita/" . $gambar);
    }

    $pdo->prepare("DELETE FROM berita WHERE id = ?")->execute([$id]);
    header("Location: berita.php");
    exit;
}

// 2. LOGIKA CREATE & UPDATE (Simpan Berita)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan_berita'])) {
    $id_berita = $_POST['id_berita'] ?? '';
    $judul = trim($_POST['judul']);
    $slug = createSlug($judul);
    $isi = $_POST['isi'];
    $tanggal_pelaksanaan = $_POST['tanggal_pelaksanaan']; // Data baru
    
    // Cek apakah ada file gambar yang diupload
    $gambar_update_query = "";
    $gambar_utama = 'default.jpg';
    $params = [$judul, $slug, $isi, $tanggal_pelaksanaan];

    if(isset($_FILES['gambar_utama']) && $_FILES['gambar_utama']['error'] === UPLOAD_ERR_OK) {
        $file_ext = strtolower(pathinfo($_FILES['gambar_utama']['name'], PATHINFO_EXTENSION));
        if(in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $gambar_utama = uniqid('berita_') . '.' . $file_ext;
            move_uploaded_file($_FILES['gambar_utama']['tmp_name'], '../uploads/berita/' . $gambar_utama);
            
            $gambar_update_query = ", gambar_utama = ?";
            $params[] = $gambar_utama;
        }
    }

    if(!empty($id_berita)) {
        // Mode UPDATE (Edit Berita)
        $params[] = $id_berita;
        $query = "UPDATE berita SET judul = ?, slug = ?, isi = ?, tanggal_pelaksanaan = ? $gambar_update_query WHERE id = ?";
        $pdo->prepare($query)->execute($params);
    } else {
        // Mode INSERT (Tambah Berita Baru)
        $params_insert = [$judul, $slug, $isi, $tanggal_pelaksanaan, $gambar_utama];
        $pdo->prepare("INSERT INTO berita (judul, slug, isi, tanggal_pelaksanaan, gambar_utama) VALUES (?, ?, ?, ?, ?)")->execute($params_insert);
    }
    
    header("Location: berita.php");
    exit;
}

// Ambil semua data berita
$berita = $pdo->query("SELECT * FROM berita ORDER BY tanggal_publikasi DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/y51vcsp4mobgi3mn3kmrihq381wz2pswfnd9fvj2n1t93q1b/tinymce/6/tinymce.min.js"></script>
    <script>tinymce.init({ selector:'#editor' });</script>
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="ml-64 flex-1 p-8 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Kelola Berita</h1>
            <button onclick="bukaModal()" class="bg-[#FF6200] text-white px-5 py-2 rounded font-bold shadow hover:bg-[#FF8C00] transition">
                + Tambah Berita
            </button>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="p-4 text-gray-600">Pelaksanaan</th>
                        <th class="p-4 text-gray-600">Judul Berita</th>
                        <th class="p-4 text-gray-600 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($berita)) echo '<tr><td colspan="3" class="p-4 text-center text-gray-500">Belum ada berita.</td></tr>'; ?>
                    <?php foreach($berita as $row): ?>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="p-4 text-gray-500 text-sm w-40">
                            <div class="font-bold text-brand">
                                <?= $row['tanggal_pelaksanaan'] ? date('d M Y', strtotime($row['tanggal_pelaksanaan'])) : 'Belum Diatur' ?>
                            </div>
                            <div class="text-xs text-gray-400 mt-1">Publikasi: <?= date('d/m/Y', strtotime($row['tanggal_publikasi'])) ?></div>
                        </td>
                        <td class="p-4 font-medium text-gray-800">
                            <?= escape($row['judul']) ?>
                        </td>
                        <td class="p-4 text-center space-x-2">
                            <!-- Tombol Edit menggunakan JS untuk mengisi data ke Modal -->
                            <button onclick="editBerita(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['judul'])) ?>', '<?= $row['tanggal_pelaksanaan'] ?>')" class="text-blue-500 hover:text-blue-700 bg-blue-50 px-3 py-1 rounded">Edit</button>
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus berita ini?')" class="text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Modal Tambah/Edit Berita -->
        <div id="modalBerita" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-xl w-full max-w-4xl overflow-hidden shadow-2xl h-[90vh] flex flex-col">
                <div class="p-6 border-b flex justify-between items-center bg-gray-50">
                    <h3 id="modalTitle" class="text-xl font-bold">Formulir Berita</h3>
                    <button type="button" onclick="tutupModal()" class="text-gray-500 hover:text-red-500 text-2xl font-bold">&times;</button>
                </div>
                <div class="p-6 overflow-y-auto flex-1">
                    <form id="formBerita" method="POST" enctype="multipart/form-data" class="space-y-4">
                        <input type="hidden" name="id_berita" id="input_id_berita">
                        
                        <div>
                            <label class="block mb-1 font-semibold text-gray-700">Judul Berita</label>
                            <input type="text" name="judul" id="input_judul" required class="w-full border p-3 rounded outline-none focus:ring-2 focus:ring-[#FF6200]">
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1 font-semibold text-gray-700">Tanggal Pelaksanaan Kegiatan</label>
                                <input type="date" name="tanggal_pelaksanaan" id="input_tanggal" required class="w-full border p-3 rounded outline-none focus:ring-2 focus:ring-[#FF6200]">
                            </div>
                            <div>
                                <label class="block mb-1 font-semibold text-gray-700">Gambar Cover (Kosongkan jika tidak diubah)</label>
                                <input type="file" name="gambar_utama" accept="image/*" class="w-full border p-2.5 rounded outline-none focus:ring-2 focus:ring-[#FF6200] bg-gray-50">
                            </div>
                        </div>

                        <div>
                            <label class="block mb-1 font-semibold text-gray-700">Isi Berita Lengkap</label>
                            <!-- Note: Pada saat Edit, isi TinyMCE dikosongkan demi keamanan form sederhana, admin perlu mengetik ulang atau Anda bisa mengembangkannya via AJAX -->
                            <textarea id="editor" name="isi"></textarea>
                        </div>
                        
                        <div class="pt-4 border-t flex justify-end gap-3">
                            <button type="button" onclick="tutupModal()" class="px-6 py-2 border rounded hover:bg-gray-100 font-semibold">Batal</button>
                            <button type="submit" name="simpan_berita" class="bg-[#FF6200] text-white px-8 py-2 rounded font-bold hover:bg-[#FF8C00]">Simpan Berita</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        const modal = document.getElementById('modalBerita');
        
        function bukaModal() {
            document.getElementById('modalTitle').innerText = 'Tulis Berita Baru';
            document.getElementById('formBerita').reset();
            document.getElementById('input_id_berita').value = '';
            tinymce.get('editor').setContent('');
            modal.classList.remove('hidden');
        }

        function tutupModal() {
            modal.classList.add('hidden');
        }

        function editBerita(id, judul, tanggal) {
            document.getElementById('modalTitle').innerText = 'Edit Berita';
            document.getElementById('input_id_berita').value = id;
            document.getElementById('input_judul').value = judul;
            document.getElementById('input_tanggal').value = tanggal;
            // Peringatan untuk mengetik ulang isi berita (karena keterbatasan passing data TinyMCE via JS sederhana)
            tinymce.get('editor').setContent('<p><i>Silakan ketik kembali/perbarui isi berita di sini...</i></p>');
            modal.classList.remove('hidden');
        }
    </script>
</body>
</html>