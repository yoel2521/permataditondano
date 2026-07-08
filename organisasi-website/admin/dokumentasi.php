<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';
require_once '../config/functions.php';

// 1. Logika DELETE (Hapus Foto)
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT gambar FROM dokumentasi WHERE id = ?");
    $stmt->execute([$id]);
    $file = $stmt->fetchColumn();
    
    if($file && file_exists("../uploads/dokumentasi/" . $file)) { 
        unlink("../uploads/dokumentasi/" . $file); 
    }
    
    $pdo->prepare("DELETE FROM dokumentasi WHERE id = ?")->execute([$id]);
    header("Location: dokumentasi.php"); 
    exit;
}

// 2. Logika CREATE & UPDATE (Upload & Edit Foto)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['simpan'])) {
    $id_dok = $_POST['id_dok'] ?? '';
    $judul = trim($_POST['judul']);
    
    if(!empty($id_dok)) {
        // Mode UPDATE (Edit Judul/Keterangan Foto Saja)
        $pdo->prepare("UPDATE dokumentasi SET judul = ? WHERE id = ?")->execute([$judul, $id_dok]);
    } else {
        // Mode INSERT (Upload Foto Baru)
        if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
            if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $gambar = uniqid('dok_') . '.' . $ext;
                move_uploaded_file($_FILES['gambar']['tmp_name'], '../uploads/dokumentasi/' . $gambar);
                $pdo->prepare("INSERT INTO dokumentasi (judul, gambar) VALUES (?, ?)")->execute([$judul, $gambar]);
            }
        }
    }
    header("Location: dokumentasi.php"); 
    exit;
}

// Ambil semua foto
$dokumentasi = $pdo->query("SELECT * FROM dokumentasi ORDER BY tanggal_publikasi DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Dokumentasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>
    
    <main class="ml-64 flex-1 p-8 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Galeri Dokumentasi</h1>
            <button onclick="bukaModal()" class="bg-[#FF6200] text-white px-5 py-2 rounded-lg font-bold hover:bg-[#FF8C00] shadow-md transition">
                + Upload Foto Baru
            </button>
        </div>
        
        <?php if(empty($dokumentasi)): ?>
            <div class="bg-white rounded-xl shadow-sm p-10 text-center text-gray-500 border border-gray-100">Belum ada dokumentasi foto yang diunggah.</div>
        <?php endif; ?>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
            <?php foreach($dokumentasi as $row): ?>
            <div class="bg-white p-3 rounded-xl shadow-sm border border-gray-100 group relative">
                <div class="aspect-square bg-gray-200 rounded-lg overflow-hidden mb-3 relative">
                    <img src="../uploads/dokumentasi/<?= escape($row['gambar']) ?>" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2 backdrop-blur-sm">
                        <button onclick="editDok(<?= $row['id'] ?>, '<?= htmlspecialchars(addslashes($row['judul'])) ?>')" class="bg-blue-500 text-white w-10 h-10 rounded-full hover:bg-blue-600 transition shadow-md"><i class="fas fa-pen"></i></button>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus foto dokumentasi ini?')" class="bg-red-500 text-white w-10 h-10 rounded-full hover:bg-red-600 transition shadow-md flex items-center justify-center"><i class="fas fa-trash"></i></a>
                    </div>
                </div>
                <p class="text-sm font-bold text-gray-800 truncate text-center" title="<?= escape($row['judul']) ?>"><?= escape($row['judul']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div id="modalDok" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-2xl">
                <div class="flex justify-between border-b pb-4 mb-4">
                    <h3 id="modalTitle" class="text-xl font-bold">Upload Foto Baru</h3>
                    <button type="button" onclick="tutupModal()" class="text-2xl text-gray-500 hover:text-red-500 font-bold">&times;</button>
                </div>
                
                <form id="formDok" method="POST" enctype="multipart/form-data" class="space-y-4">
                    <input type="hidden" name="id_dok" id="input_id_dok">
                    
                    <div>
                        <label class="block mb-1 font-semibold text-gray-700">Keterangan / Judul Foto</label>
                        <input type="text" name="judul" id="input_judul" required placeholder="Cth: Rapat Pleno 2026" class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-[#FF6200] outline-none">
                    </div>
                    
                    <div id="divUploadGambar">
                        <label class="block mb-1 font-semibold text-gray-700">Pilih Foto (JPG/PNG)</label>
                        <input type="file" name="gambar" id="input_gambar" accept="image/*" class="w-full border border-gray-300 p-2.5 rounded-lg bg-gray-50">
                    </div>
                    
                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" onclick="tutupModal()" class="px-5 py-2 border rounded-lg hover:bg-gray-100 font-semibold">Batal</button>
                        <button type="submit" name="simpan" class="bg-[#FF6200] text-white px-6 py-2 rounded-lg font-bold hover:bg-[#FF8C00] shadow-md">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const modal = document.getElementById('modalDok');
        const divGambar = document.getElementById('divUploadGambar');
        const inputGambar = document.getElementById('input_gambar');
        
        function bukaModal() {
            document.getElementById('modalTitle').innerText = 'Upload Foto Baru';
            document.getElementById('formDok').reset();
            document.getElementById('input_id_dok').value = '';
            divGambar.classList.remove('hidden');
            inputGambar.setAttribute('required', 'required');
            modal.classList.remove('hidden');
        }
        
        function tutupModal() { modal.classList.add('hidden'); }
        
        function editDok(id, judul) {
            document.getElementById('modalTitle').innerText = 'Edit Keterangan Foto';
            document.getElementById('input_id_dok').value = id;
            document.getElementById('input_judul').value = judul;
            divGambar.classList.add('hidden'); // Sembunyikan input file saat edit judul saja
            inputGambar.removeAttribute('required');
            modal.classList.remove('hidden');
        }
    </script>
</body>
</html>