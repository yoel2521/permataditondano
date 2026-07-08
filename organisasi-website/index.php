<?php require_once 'includes/header.php'; ?>

<!-- HERO SECTION -->
<section class="relative bg-gradient-to-br from-brand via-brand-light to-white overflow-hidden text-white min-h-[90vh] flex items-center">
    <!-- Pola Latar Belakang -->
    <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            
            <!-- Teks Hero -->
            <div data-aos="fade-right">
                <span class="inline-block py-1.5 px-4 rounded-full bg-white/20 backdrop-blur-sm text-sm font-semibold mb-6 shadow-sm border border-white/30">
                    Selamat Datang di Portal Resmi
                </span>
                <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold leading-tight mb-6">
                    Membangun <span class="text-dark">Masa Depan</span> Bersama.
                </h1>
                <p class="text-lg md:text-xl text-white/90 mb-10 max-w-lg leading-relaxed">
                    Berdedikasi menciptakan dampak positif melalui inovasi, kolaborasi, dan integritas yang berlandaskan semangat kebersamaan.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="sejarah.php" class="px-8 py-4 bg-dark text-white rounded-full hover:bg-gray-800 transition font-bold shadow-xl shadow-dark/20">
                        Pelajari Lebih Lanjut
                    </a>
                    <a href="kontak.php" class="px-8 py-4 bg-white/10 backdrop-blur-md border border-white/30 text-white rounded-full hover:bg-white hover:text-brand transition font-bold">
                        Hubungi Kami
                    </a>
                </div>
            </div>
            
            <!-- Gambar Hero (Bisa diubah dari Admin) -->
            <div class="hidden lg:block relative" data-aos="fade-left">
                <div class="absolute inset-0 bg-white/20 blur-3xl rounded-full translate-x-10 translate-y-10"></div>
                <?php 
                    $hero_url = (!empty($settings['hero_image']) && $settings['hero_image'] != 'default_hero.jpg') 
                                ? 'uploads/settings/' . escape($settings['hero_image']) 
                                : 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; 
                ?>
                <img src="<?= $hero_url ?>" alt="Kegiatan Organisasi" class="rounded-3xl shadow-2xl border-8 border-white/20 object-cover h-[550px] w-full relative z-10">
            </div>
            
        </div>
    </div>
</section>

<!-- SECTION BERITA / KEGIATAN TERBARU -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-end mb-16" data-aos="fade-up">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-dark mb-4">Kegiatan Terbaru</h2>
                <div class="w-24 h-1.5 bg-brand rounded-full"></div>
            </div>
            <a href="berita.php" class="hidden md:inline-flex items-center gap-2 text-brand font-bold hover:text-brand-dark transition mt-4 md:mt-0">
                Lihat Semua Kegiatan <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <?php
            // Ambil 3 berita terbaru dari database
            $stmt = $pdo->query("SELECT * FROM berita ORDER BY tanggal_publikasi DESC LIMIT 3");
            $index = 0;
            while($row = $stmt->fetch()):
            ?>
            <div class="bg-white rounded-3xl shadow-lg shadow-gray-200/50 border border-gray-100 overflow-hidden hover:-translate-y-2 transition duration-500 group flex flex-col" data-aos="fade-up" data-aos-delay="<?= $index * 100 ?>">
                
                <div class="h-60 bg-gray-200 overflow-hidden relative">
                    <!-- Foto Berita -->
                    <?php $foto_berita = ($row['gambar_utama'] == 'default.jpg') ? 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&q=80' : 'uploads/berita/'.escape($row['gambar_utama']); ?>
                    <img src="<?= $foto_berita ?>" alt="<?= escape($row['judul']) ?>" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    
                    <!-- Label Tanggal Pelaksanaan -->
                    <?php if(!empty($row['tanggal_pelaksanaan'])): ?>
                    <div class="absolute top-4 left-4 bg-white/95 backdrop-blur px-4 py-2 rounded-xl text-xs font-bold text-brand shadow-md flex items-center gap-2">
                        <i class="far fa-calendar-check"></i> <?= date('d M Y', strtotime($row['tanggal_pelaksanaan'])); ?>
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
                    
                    <!-- Tombol Baca -->
                    <a href="berita-detail.php?slug=<?= escape($row['slug']); ?>" class="inline-block mt-auto bg-gray-50 text-center py-3 rounded-xl text-brand font-bold text-sm hover:bg-brand hover:text-white transition-all">
                        Baca Selengkapnya
                    </a>
                </div>
            </div>
            <?php $index++; endwhile; ?>
        </div>
        
        <?php if($index == 0): ?>
            <div class="text-center text-gray-500 py-10 font-medium">Belum ada kegiatan yang dipublikasikan.</div>
        <?php endif; ?>

        <!-- Tombol Mobile untuk Lihat Semua -->
        <div class="mt-10 text-center md:hidden" data-aos="fade-up">
            <a href="berita.php" class="inline-flex items-center gap-2 bg-brand text-white px-8 py-4 rounded-full font-bold hover:bg-brand-dark transition shadow-lg shadow-brand/30">
                Lihat Semua Kegiatan <i class="fas fa-arrow-right"></i>
            </a>
        </div>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>