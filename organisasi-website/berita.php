<?php require_once 'includes/header.php'; ?>

<section class="py-24 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-16" data-aos="fade-up">
            <h1 class="text-4xl font-bold text-dark mb-4">Pusat Informasi & Kegiatan</h1>
            <p class="text-gray-500">Berita, artikel, dan dokumentasi program kerja <?= escape($settings['nama_organisasi']); ?>.</p>
            <div class="w-24 h-1.5 bg-brand mx-auto rounded-full mt-6"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php
            $stmt = $pdo->query("SELECT * FROM berita ORDER BY tanggal_publikasi DESC");
            $index = 0;
            while($row = $stmt->fetch()):
            ?>
            <div class="bg-white rounded-3xl shadow-lg shadow-gray-200/50 border border-gray-100 overflow-hidden hover:-translate-y-2 transition duration-500 group flex flex-col" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 100 ?>">
                
                <div class="h-60 bg-gray-200 overflow-hidden relative">
                    <?php $foto_berita = ($row['gambar_utama'] == 'default.jpg') ? 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=600&q=80' : 'uploads/berita/'.escape($row['gambar_utama']); ?>
                    <img src="<?= $foto_berita ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    
                    <?php if(!empty($row['tanggal_pelaksanaan'])): ?>
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm px-4 py-2 rounded-xl text-xs font-bold text-brand shadow-md flex items-center gap-2">
                        <i class="far fa-calendar-alt"></i> <?= date('d M Y', strtotime($row['tanggal_pelaksanaan'])); ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="p-8 flex-1 flex flex-col">
                    <h3 class="text-xl font-bold text-dark mb-3 line-clamp-2">
                        <a href="berita-detail.php?slug=<?= escape($row['slug']); ?>" class="hover:text-brand transition-colors"><?= escape($row['judul']); ?></a>
                    </h3>
                    <p class="text-gray-500 mb-6 line-clamp-3 text-sm leading-relaxed flex-1">
                        <?= strip_tags($row['isi']); ?>
                    </p>
                    
                    <div class="pt-4 border-t border-gray-100 flex justify-between items-center mt-auto">
                        <a href="berita-detail.php?slug=<?= escape($row['slug']); ?>" class="text-brand font-bold text-sm flex items-center gap-2 hover:text-brand-dark transition">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                        <span class="text-xs text-gray-400"><i class="far fa-eye"></i> <?= $row['views'] ?></span>
                    </div>
                </div>
            </div>
            <?php $index++; endwhile; ?>
        </div>
        
        <?php if($index == 0): ?>
            <div class="text-center text-gray-500 py-10 font-medium">Belum ada berita yang dipublikasikan.</div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>