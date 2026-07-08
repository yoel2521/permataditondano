<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';
require_once '../config/functions.php';

// 1. Logika DELETE (Hapus Informasi & File Lampirannya)
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT file_lampiran FROM informasi WHERE id = ?");
    $stmt->execute([$id]);
    $file = $stmt->fetchColumn();
    
    if($file && file_exists("../uploads/informasi/" . $file)) { 
        unlink("../uploads/informasi/" . $file); 
    }
    $pdo->prepare("DELETE FROM informasi WHERE id = ?")->execute([$id]);
    header("Location: informasi.php"); 
    exit;
}

// 2. Logika CREATE & UPDATE (Tambah & Edit Informasi)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $id_info = $_POST['id_info'] ?? '';
    $judul = trim($_POST['judul']);
    $slug = createSlug($judul);
    $isi = $_POST['isi'];
    
    $file_update_query = "";
    $params = [$judul, $slug, $isi];

    // Proses Upload File (Jika ada file baru yang diunggah)
    if(isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'])) {
            $file_lampiran = uniqid('info_') . '.' . $ext;
            move_uploaded_file($_FILES['file']['tmp_name'], '../uploads/informasi/' . $file_lampiran);
            
            $file_update_query = ", file_lampiran = ?";
            $params[] = $file_lampiran;
        }
    }

    if(!empty($id_info)) {
        // Eksekusi Update (Edit)
        $params[] = $id_info;
        $pdo->prepare("UPDATE informasi SET judul = ?, slug = ?, isi = ? $file_update_query WHERE id = ?")->execute($params);
    } else {
        // Eksekusi Insert (Tambah Baru)
        // Jika tidak ada file upload saat insert, isi dengan null
        $file_insert = isset($file_lampiran) ? $file_lampiran : null;
        $pdo->prepare("INSERT INTO informasi (judul, slug, isi, file_lampiran) VALUES (?, ?, ?, ?)")->execute([$judul, $slug, $isi, $file_insert]);
    }
    
    header("Location: informasi.php"); 
    exit;
}

// Ambil semua data informasi
$informasi = $pdo->query("SELECT * FROM informasi ORDER BY tanggal_publikasi DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Informasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>tinymce.init({ selector:'#editor' });</script>
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>
    
    <main class="ml-64 flex-1 p-8 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Papan Informasi</h1>
            <button onclick="bukaModal()" class="bg-[#FF6200] text-white px-5 py-2 rounded-lg font-bold hover:bg-[#FF8C00] shadow-md transition">
                + Tambah Pengumuman
            </button>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="p-4 text-gray-600">Tanggal</th>
                    <th class="p-4 text-gray-600 w-1/2">Judul Informasi</th>
                    <th class="p-4 text-gray-600 text-center">Lampiran</th>
                    <th class="p-4 text-gray-600 text-center">Aksi</th>
                </tr>
                <?php if(empty($informasi)) echo '<tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada informasi.</td></tr>'; ?>
                <?php foreach($informasi as $row): ?>
                <tr class="border-b border-gray-50 hover:bg-orange-50/30 transition">
                    <td class="p-4 text-gray-500 text-sm font-medium"><?= date('d M Y', strtotime($row['tanggal_publikasi'])) ?></td>
                    <td class="p-4 font-bold text-gray-800"><?= escape($row['judul']) ?></td>
                    <td class="p-4 text-center">
                        <?php if($row['file_lampiran']): ?>
                            <a href="../uploads/informasi/<?= escape($row['file_lampiran']) ?>" target="_blank" class="text-brand"><i class="fas fa-file-alt text-xl"></i></a>
                        <?php else: ?>
                            <span class="text-gray-300">-</span>
                        <?php endif; ?>
                    </td>
                    <td class="p-4 text-center space-x-2">
                        <button onclick="editInfo(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['judul'])) ?>')" class="text-blue-500 hover:text-blue-700 bg-blue-50 px-3 py-1 rounded font-semibold text-sm">Edit</button>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus informasi ini?')" class="text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded font-semibold text-sm">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div id="modalInfo" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl w-full max-w-4xl p-6 h-[90vh] flex flex-col shadow-2xl">
                <div class="flex justify-between border-b pb-4 mb-4">
                    <h3 id="modalTitle" class="text-xl font-bold">Tambah Informasi Baru</h3>
                    <button type="button" onclick="tutupModal()" class="text-2xl text-gray-500 hover:text-red-500 font-bold">&times;</button>
                </div>
                
                <form id="formInfo" method="POST" enctype="multipart/form-data" class="space-y-4 overflow-y-auto flex-1">
                    <input type="hidden" name="id_info" id="input_id_info">
                    
                    <div>
                        <label class="block mb-1 font-semibold text-gray-700">Judul Pengumuman/Informasi</label>
                        <input type="text" name="judul" id="input_judul" required class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-[#FF6200] outline-none">
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-semibold text-gray-700">Upload Lampiran Tambahan <span class="text-sm font-normal text-gray-400">(Opsional: PDF / DOCX / Gambar)</span></label>
                        <input type="file" name="file" class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50">
                    </div>
                    
                    <div>
                        <label class="block mb-1 font-semibold text-gray-700">Isi / Detail Informasi</label>
                        <textarea id="editor" name="isi"></textarea>
                    </div>
                    
                    <div class="pt-4 border-t flex justify-end gap-3 mt-4">
                        <button type="button" onclick="tutupModal()" class="px-6 py-2 border rounded-lg hover:bg-gray-100 font-semibold">Batal</button>
                        <button type="submit" name="simpan" class="bg-[#FF6200] text-white px-8 py-2 rounded-lg font-bold hover:bg-[#FF8C00] shadow-md">Simpan Informasi</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const modal = document.getElementById('modalInfo');
        function bukaModal() {
            document.getElementById('modalTitle').innerText = 'Tambah Informasi Baru';
            document.getElementById('formInfo').reset();
            document.getElementById('input_id_info').value = '';
            tinymce.get('editor').setContent('');
            modal.classList.remove('hidden');
        }
        function tutupModal() { modal.classList.add('hidden'); }
        function editInfo(id, judul) {
            document.getElementById('modalTitle').innerText = 'Edit Informasi';
            document.getElementById('input_id_info').value = id;
            document.getElementById('input_judul').value = judul;
            tinymce.get('editor').setContent('<p><i>Silakan ketik ulang atau lengkapi isi informasi di sini...</i></p>');
            modal.classList.remove('hidden');
        }
    </script>
</body>
</html>