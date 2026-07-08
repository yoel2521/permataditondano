<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';
require_once '../config/functions.php';

// Logika UPDATE Periode Kepengurusan
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_periode'])) {
    $periode = trim($_POST['periode_struktur']);
    $pdo->prepare("UPDATE settings SET periode_struktur = ? WHERE id = 1")->execute([$periode]);
    header("Location: struktur.php?success=periode");
    exit;
}

// Logika DELETE (Hapus Pengurus)
if(isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT foto FROM struktur_organisasi WHERE id = ?");
    $stmt->execute([$id]);
    $foto_lama = $stmt->fetchColumn();
    
    if($foto_lama && $foto_lama != 'default_user.jpg' && file_exists("../uploads/struktur/" . $foto_lama)) {
        unlink("../uploads/struktur/" . $foto_lama);
    }
    $pdo->prepare("DELETE FROM struktur_organisasi WHERE id = ?")->execute([$id]);
    header("Location: struktur.php");
    exit;
}

// Logika CREATE (Tambah Pengurus)
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah'])) {
    $kelompok = $_POST['kelompok'];
    $nama_bidang = ($kelompok == 'Bidang') ? trim($_POST['nama_bidang']) : NULL;
    $nama = trim($_POST['nama']);
    $jabatan = trim($_POST['jabatan']);
    $urutan = (int)$_POST['urutan'];
    $foto = 'default_user.jpg'; 

    if(isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        if(in_array($file_ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $foto = uniqid('user_') . '.' . $file_ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], '../uploads/struktur/' . $foto);
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO struktur_organisasi (kelompok, nama_bidang, nama, jabatan, foto, urutan) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$kelompok, $nama_bidang, $nama, $jabatan, $foto, $urutan]);
    header("Location: struktur.php");
    exit;
}

// Ambil Data Periode & Pengurus
$setting = $pdo->query("SELECT periode_struktur FROM settings LIMIT 1")->fetch();
$periode_aktif = $setting['periode_struktur'] ?? '';
$pengurus = $pdo->query("SELECT * FROM struktur_organisasi ORDER BY kelompok ASC, urutan ASC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Struktur Organisasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="ml-64 flex-1 p-8 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Dewan & Pengurus</h1>
            <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-[#FF6200] text-white px-5 py-2 rounded font-bold shadow hover:bg-[#FF8C00]">
                + Tambah Pengurus
            </button>
        </div>
        
        <?php if(isset($_GET['success']) && $_GET['success'] == 'periode'): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 shadow-sm"><i class="fas fa-check-circle mr-2"></i> Periode berhasil diperbarui!</div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-xl shadow border-l-4 border-[#FF6200] mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h3 class="font-bold text-gray-800 text-lg">Periode Kepengurusan Aktif</h3>
                <p class="text-gray-500 text-sm">Label ini akan ditampilkan di halaman depan website.</p>
            </div>
            <form method="POST" class="flex w-full md:w-auto gap-2">
                <input type="text" name="periode_struktur" value="<?= escape($periode_aktif) ?>" placeholder="Cth: 2026 - 2028" required class="border p-2 rounded outline-none focus:ring-2 focus:ring-[#FF6200] w-full md:w-48 text-center font-bold">
                <button type="submit" name="update_periode" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-900 font-bold whitespace-nowrap">Simpan Periode</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="p-4 text-gray-600 w-16">Foto</th>
                        <th class="p-4 text-gray-600">Nama Lengkap</th>
                        <th class="p-4 text-gray-600">Kelompok & Jabatan</th>
                        <th class="p-4 text-gray-600 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($pengurus)) echo '<tr><td colspan="4" class="p-4 text-center text-gray-500">Belum ada pengurus.</td></tr>'; ?>
                    <?php foreach($pengurus as $row): ?>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="p-4">
                            <img src="<?= ($row['foto'] == 'default_user.jpg') ? 'https://ui-avatars.com/api/?name='.urlencode($row['nama']).'&background=FF6200&color=fff' : '../uploads/struktur/'.escape($row['foto']) ?>" class="w-12 h-12 rounded-full object-cover shadow-sm">
                        </td>
                        <td class="p-4 font-bold text-gray-800"><?= escape($row['nama']) ?></td>
                        <td class="p-4">
                            <span class="inline-block bg-gray-200 text-gray-700 text-xs px-2 py-1 rounded font-bold mb-1">
                                <?= escape($row['kelompok']) ?> <?= ($row['kelompok'] == 'Bidang') ? '- ' . escape($row['nama_bidang']) : '' ?>
                            </span>
                            <div class="text-brand font-semibold text-sm"><?= escape($row['jabatan']) ?></div>
                        </td>
                        <td class="p-4 text-center">
                            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus pengurus ini?')" class="text-red-500 hover:text-red-700 bg-red-50 px-3 py-1 rounded">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div id="modalTambah" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
            <div class="bg-white rounded-xl w-full max-w-lg overflow-hidden shadow-2xl">
                <div class="p-6 border-b flex justify-between items-center bg-gray-50">
                    <h3 class="text-xl font-bold">Tambah Pengurus</h3>
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="text-gray-500 text-2xl font-bold">&times;</button>
                </div>
                <div class="p-6">
                    <form method="POST" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="block mb-1 font-semibold">Kelompok Struktural</label>
                            <select id="kelompok" name="kelompok" required class="w-full border p-2 rounded focus:ring-2 focus:ring-[#FF6200] outline-none bg-white">
                                <option value="Dewan Pelindung">Dewan Pelindung</option>
                                <option value="Dewan Penasehat">Dewan Penasehat</option>
                                <option value="Dewan Pertimbangan">Dewan Pertimbangan Organisasi</option>
                                <option value="Pengurus Inti">Badan Pengurus Inti</option>
                                <option value="Bidang">Bidang-Bidang</option>
                            </select>
                        </div>
                        <div id="div-nama-bidang" class="hidden">
                            <label class="block mb-1 font-semibold">Nama Bidang <span class="text-xs text-gray-500">(Cth: Kerohanian)</span></label>
                            <input type="text" id="input-nama-bidang" name="nama_bidang" class="w-full border p-2 rounded focus:ring-2 focus:ring-[#FF6200] outline-none">
                        </div>
                        <div>
                            <label class="block mb-1 font-semibold">Nama Lengkap</label>
                            <input type="text" name="nama" required class="w-full border p-2 rounded focus:ring-2 focus:ring-[#FF6200] outline-none">
                        </div>
                        <div>
                            <label class="block mb-1 font-semibold">Jabatan <span class="text-xs text-gray-500">(Cth: Ketua Umum / Anggota)</span></label>
                            <input type="text" name="jabatan" required class="w-full border p-2 rounded focus:ring-2 focus:ring-[#FF6200] outline-none">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-1 font-semibold">Urutan Tampil</label>
                                <input type="number" name="urutan" value="1" class="w-full border p-2 rounded focus:ring-2 focus:ring-[#FF6200] outline-none">
                            </div>
                            <div>
                                <label class="block mb-1 font-semibold">Foto Profil</label>
                                <input type="file" name="foto" accept="image/*" class="w-full border p-1.5 rounded bg-gray-50">
                            </div>
                        </div>
                        <div class="pt-4 flex justify-end">
                            <button type="submit" name="tambah" class="bg-[#FF6200] text-white px-6 py-2 rounded font-bold hover:bg-[#FF8C00]">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        const selectKelompok = document.getElementById('kelompok');
        const divNamaBidang = document.getElementById('div-nama-bidang');
        const inputNamaBidang = document.getElementById('input-nama-bidang');

        selectKelompok.addEventListener('change', function() {
            if(this.value === 'Bidang') {
                divNamaBidang.classList.remove('hidden');
                inputNamaBidang.setAttribute('required', 'required');
            } else {
                divNamaBidang.classList.add('hidden');
                inputNamaBidang.removeAttribute('required');
                inputNamaBidang.value = '';
            }
        });
    </script>
</body>
</html>