<?php require_once 'includes/header.php'; ?>

<section class="py-24 bg-white min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-bold text-dark mb-4">Galeri Dokumentasi</h1>
            <p class="text-gray-500">Kumpulan momen dan rekaman jejak kegiatan kami.</p>
            <div class="w-24 h-1.5 bg-brand mx-auto rounded-full mt-6"></div>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <?php
            $stmt = $pdo->query("SELECT * FROM dokumentasi ORDER BY tanggal_publikasi DESC");
            while($row = $stmt->fetch()):
            ?>
            <div class="relative group overflow-hidden rounded-2xl shadow-md border border-gray-100 aspect-square bg-gray-200">
                <img src="uploads/dokumentasi/<?= escape($row['gambar']) ?>" alt="<?= escape($row['judul']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition duration-500 flex items-end">
                    <p class="text-white font-bold p-5 truncate w-full text-center text-sm md:text-base"><?= escape($row['judul']) ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php require_once 'includes/footer.php'; ?>