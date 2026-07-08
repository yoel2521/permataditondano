<?php 
require_once 'includes/header.php'; 

if(!isset($_GET['slug'])) {
    echo "<script>window.location='berita.php';</script>";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM berita WHERE slug = ? LIMIT 1");
$stmt->execute([trim($_GET['slug'])]);
$berita = $stmt->fetch();

if(!$berita) {
    echo "<div class='text-center py-32 text-2xl font-bold text-gray-600'>Berita tidak ditemukan!</div>";
    require_once 'includes/footer.php';
    exit;
}

// Tambah statistik view
$pdo->prepare("UPDATE berita SET views = views + 1 WHERE id = ?")->execute([$berita['id']]);
?>

<section class="py-24 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Judul Utama -->
        <h1 class="text-3xl md:text-5xl font-extrabold text-dark mb-6 leading-tight"><?= escape($berita['judul']); ?></h1>
        
        <!-- Meta Info (Tanggal Pelaksanaan & Tanggal Publikasi) -->
        <div class="flex flex-wrap items-center gap-6 text-sm text-gray-500 mb-8 border-b border-gray-100 pb-6">
            <?php if(!empty($berita['tanggal_pelaksanaan'])): ?>
            <div class="flex items-center gap-2 font-semibold text-brand bg-brand/10 px-4 py-2 rounded-full">
                <i class="far fa-calendar-check text-lg"></i> 
                Dilaksanakan pada: <?= date('d F Y', strtotime($berita['tanggal_pelaksanaan'])); ?>
            </div>
            <?php endif; ?>
            
            <div class="flex items-center gap-2">
                <i class="fas fa-history"></i>
                Dipublikasikan: <?= date('d M Y, H:i', strtotime($berita['tanggal_publikasi'])); ?>
            </div>
            
            <div class="flex items-center gap-2">
                <i class="far fa-eye text-brand"></i>
                <?= $berita['views']; ?> kali dibaca
            </div>
        </div>
        
        <!-- Gambar Cover Berita -->
        <div class="w-full h-[300px] md:h-[500px] rounded-3xl overflow-hidden mb-12 shadow-xl shadow-gray-200/50 bg-gray-100">
            <?php $foto_berita = ($berita['gambar_utama'] == 'default.jpg') ? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1200&q=80' : 'uploads/berita/'.escape($berita['gambar_utama']); ?>
            <img src="<?= $foto_berita ?>" alt="<?= escape($berita['judul']); ?>" class="w-full h-full object-cover hover:scale-105 transition duration-700">
        </div>

        <!-- Isi Konten Artikel -->
        <article class="prose prose-lg md:prose-xl max-w-none text-gray-700 leading-relaxed marker:text-brand prose-a:text-brand prose-img:rounded-xl">
            <?= $berita['isi']; ?>
        </article>
        
        <!-- Tombol Kembali -->
        <div class="mt-16 pt-8 border-t border-gray-100">
            <a href="berita.php" class="inline-flex items-center gap-2 text-brand font-bold hover:text-brand-dark transition bg-gray-50 px-6 py-3 rounded-full hover:bg-gray-100">
                <i class="fas fa-arrow-left"></i> Kembali ke Pusat Informasi
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>