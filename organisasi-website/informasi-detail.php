<?php 
require_once 'includes/header.php'; 

// Memastikan ada parameter slug di URL
if(!isset($_GET['slug'])) {
    echo "<script>window.location='informasi.php';</script>";
    exit;
}

// Mengambil data informasi berdasarkan slug
$stmt = $pdo->prepare("SELECT * FROM informasi WHERE slug = ? LIMIT 1");
$stmt->execute([trim($_GET['slug'])]);
$info = $stmt->fetch();

// Jika data tidak ditemukan
if(!$info) {
    echo "<div class='text-center py-32 text-2xl font-bold text-gray-600'>Informasi tidak ditemukan!</div>";
    require_once 'includes/footer.php';
    exit;
}

// Menambah jumlah tayangan (views)
$pdo->prepare("UPDATE informasi SET views = views + 1 WHERE id = ?")->execute([$info['id']]);
?>

<section class="py-24 bg-white min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <h1 class="text-3xl md:text-5xl font-extrabold text-dark mb-6 leading-tight"><?= escape($info['judul']); ?></h1>
        
        <div class="flex flex-wrap items-center gap-6 text-sm text-gray-500 mb-10 border-b border-gray-100 pb-6">
            <div class="flex items-center gap-2">
                <i class="far fa-calendar-alt text-brand"></i>
                Dipublikasikan: <?= date('d M Y, H:i', strtotime($info['tanggal_publikasi'])); ?>
            </div>
            
            <div class="flex items-center gap-2">
                <i class="far fa-eye text-brand"></i>
                <?= $info['views']; ?> kali dibaca
            </div>
            
            <?php if($info['file_lampiran']): ?>
            <div class="flex items-center gap-2">
                <a href="uploads/informasi/<?= escape($info['file_lampiran']) ?>" target="_blank" class="bg-brand/10 text-brand px-4 py-1.5 rounded-full font-bold hover:bg-brand hover:text-white transition shadow-sm">
                    <i class="fas fa-file-download mr-1"></i> Unduh Lampiran
                </a>
            </div>
            <?php endif; ?>
        </div>

        <article class="prose prose-lg md:prose-xl max-w-none text-gray-700 leading-relaxed marker:text-brand prose-a:text-brand prose-img:rounded-xl">
            <?= $info['isi']; ?>
        </article>
        
        <div class="mt-16 pt-8 border-t border-gray-100">
            <a href="informasi.php" class="inline-flex items-center gap-2 text-brand font-bold hover:text-brand-dark transition bg-gray-50 px-6 py-3 rounded-full hover:bg-gray-100 shadow-sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Papan Informasi
            </a>
        </div>
        
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>