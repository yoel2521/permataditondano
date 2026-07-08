<?php
session_start();
if(!isset($_SESSION['admin_id'])) { header("Location: login.php"); exit; }
require_once '../config/db.php';
require_once '../config/functions.php';

$sukses = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Siapkan query dasar
    $query_update = "UPDATE settings SET nama_organisasi=?, deskripsi=?, email=?, telepon=?, alamat=?, ig=?, tiktok=?, facebook=?, youtube=?";
    $params = [
        $_POST['nama'], $_POST['deskripsi'], $_POST['email'], $_POST['telepon'], 
        $_POST['alamat'], $_POST['ig'], $_POST['tiktok'], $_POST['facebook'], $_POST['youtube']
    ];

    // Logika Upload Logo
    if(isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
            $logo_name = 'logo_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['logo']['tmp_name'], '../uploads/settings/' . $logo_name);
            $query_update .= ", logo=?";
            $params[] = $logo_name;
        }
    }

    // Logika Upload Hero Image (Gambar Beranda)
    if(isset($_FILES['hero']) && $_FILES['hero']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['hero']['name'], PATHINFO_EXTENSION));
        if(in_array($ext, ['png', 'jpg', 'jpeg', 'webp'])) {
            $hero_name = 'hero_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['hero']['tmp_name'], '../uploads/settings/' . $hero_name);
            $query_update .= ", hero_image=?";
            $params[] = $hero_name;
        }
    }

    // Selesaikan Query
    $query_update .= " WHERE id=1";
    
    $stmt = $pdo->prepare($query_update);
    if($stmt->execute($params)) {
        $sukses = "Pengaturan & Tampilan berhasil disimpan!";
    }
}

$settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pengaturan Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex">
    
    <?php require_once 'includes/sidebar.php'; ?>

    <main class="ml-64 flex-1 p-8 min-h-screen">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Pengaturan Global Website</h1>
        
        <?php if($sukses): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6 shadow-sm flex items-center">
                <i class="fas fa-check-circle text-xl mr-2"></i> <?= $sukses ?>
            </div>
        <?php endif; ?>

        <!-- TAMBAHKAN enctype multipart/form-data -->
        <form method="POST" enctype="multipart/form-data" class="space-y-8">
            
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
                <!-- Kolom Pengaturan Dasar -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-xl font-bold text-dark mb-6 border-b pb-3">Informasi Utama</h3>
                    <div class="space-y-5">
                        <div>
                            <label class="block mb-2 font-bold text-gray-700">Nama Organisasi</label>
                            <input type="text" name="nama" value="<?= escape($settings['nama_organisasi']) ?>" required class="w-full border p-3 rounded-lg outline-none focus:ring-2 focus:ring-[#FF6200]">
                        </div>
                        <div>
                            <label class="block mb-2 font-bold text-gray-700">Deskripsi Singkat Footer</label>
                            <textarea name="deskripsi" rows="3" class="w-full border p-3 rounded-lg outline-none focus:ring-2 focus:ring-[#FF6200]"><?= escape($settings['deskripsi']) ?></textarea>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block mb-2 font-bold text-gray-700">Email Utama</label>
                                <input type="email" name="email" value="<?= escape($settings['email']) ?>" class="w-full border p-3 rounded-lg outline-none focus:ring-2 focus:ring-[#FF6200]">
                            </div>
                            <div>
                                <label class="block mb-2 font-bold text-gray-700">Nomor Telepon</label>
                                <input type="text" name="telepon" value="<?= escape($settings['telepon']) ?>" class="w-full border p-3 rounded-lg outline-none focus:ring-2 focus:ring-[#FF6200]">
                            </div>
                        </div>
                        <div>
                            <label class="block mb-2 font-bold text-gray-700">Alamat Lengkap</label>
                            <textarea name="alamat" rows="2" class="w-full border p-3 rounded-lg outline-none focus:ring-2 focus:ring-[#FF6200]"><?= escape($settings['alamat']) ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Kolom Visual (Logo & Gambar Beranda) -->
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 h-fit">
                    <h3 class="text-xl font-bold text-dark mb-6 border-b pb-3">Tampilan Visual</h3>
                    
                    <div class="space-y-6">
                        <!-- Upload Logo -->
                        <div>
                            <label class="block mb-2 font-bold text-gray-700">Logo Navbar (Format PNG/Transparan disarankan)</label>
                            <div class="flex items-center gap-4">
                                <?php if(!empty($settings['logo']) && $settings['logo'] != 'default_logo.png'): ?>
                                    <img src="../uploads/settings/<?= escape($settings['logo']) ?>" class="w-16 h-16 object-contain border rounded-lg bg-gray-50">
                                <?php else: ?>
                                    <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">No Logo</div>
                                <?php endif; ?>
                                <input type="file" name="logo" accept="image/*" class="w-full border p-2 rounded-lg bg-gray-50 outline-none focus:ring-2 focus:ring-[#FF6200]">
                            </div>
                        </div>

                        <!-- Upload Hero Image -->
                        <div>
                            <label class="block mb-2 font-bold text-gray-700">Gambar Utama Beranda (Landscape disarankan)</label>
                            <div class="flex items-center gap-4">
                                <?php if(!empty($settings['hero_image']) && $settings['hero_image'] != 'default_hero.jpg'): ?>
                                    <img src="../uploads/settings/<?= escape($settings['hero_image']) ?>" class="w-24 h-16 object-cover border rounded-lg shadow-sm">
                                <?php else: ?>
                                    <div class="w-24 h-16 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-xs">Default</div>
                                <?php endif; ?>
                                <input type="file" name="hero" accept="image/*" class="w-full border p-2 rounded-lg bg-gray-50 outline-none focus:ring-2 focus:ring-[#FF6200]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sosial Media & Tombol Simpan -->
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="text-xl font-bold text-dark mb-6 border-b pb-3">Tautan Sosial Media</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-pink-100 text-pink-600 rounded-l-lg flex items-center justify-center text-xl border border-r-0"><i class="fab fa-instagram"></i></div>
                        <input type="text" name="ig" placeholder="Link Instagram" value="<?= escape($settings['ig']) ?>" class="flex-1 border p-3 rounded-r-lg outline-none">
                    </div>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-black text-white rounded-l-lg flex items-center justify-center text-xl border border-r-0"><i class="fab fa-tiktok"></i></div>
                        <input type="text" name="tiktok" placeholder="Link TikTok" value="<?= escape($settings['tiktok']) ?>" class="flex-1 border p-3 rounded-r-lg outline-none">
                    </div>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-l-lg flex items-center justify-center text-xl border border-r-0"><i class="fab fa-facebook-f"></i></div>
                        <input type="text" name="facebook" placeholder="Link Facebook" value="<?= escape($settings['facebook']) ?>" class="flex-1 border p-3 rounded-r-lg outline-none">
                    </div>
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-red-100 text-red-600 rounded-l-lg flex items-center justify-center text-xl border border-r-0"><i class="fab fa-youtube"></i></div>
                        <input type="text" name="youtube" placeholder="Link YouTube" value="<?= escape($settings['youtube']) ?>" class="flex-1 border p-3 rounded-r-lg outline-none">
                    </div>
                </div>
                
                <div class="mt-8 pt-6 border-t text-right">
                    <button type="submit" class="bg-[#FF6200] text-white px-10 py-4 rounded-xl font-bold hover:bg-[#FF8C00] transition shadow-lg shadow-[#FF6200]/30 text-lg">
                        Simpan Semua Perubahan
                    </button>
                </div>
            </div>

        </form>
    </main>
</body>
</html>