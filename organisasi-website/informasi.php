<?php require_once 'includes/header.php'; ?>

<section class="py-24 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Judul Halaman -->
        <div class="text-center mb-16" data-aos="fade-up">
            <h1 class="text-4xl font-bold text-dark mb-4">Papan Informasi</h1>
            <p class="text-gray-500">Pengumuman, edaran, dan informasi penting lainnya.</p>
            <div class="w-24 h-1.5 bg-brand mx-auto rounded-full mt-6"></div>
        </div>
        
        <?php
        $stmt = $pdo->query("SELECT * FROM informasi ORDER BY tanggal_publikasi DESC");
        $informasi = $stmt->fetchAll();
        
        // CEK JIKA KOSONG
        if(empty($informasi)): 
        ?>
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-16 text-center max-w-3xl mx-auto" data-aos="zoom-in">
                <div class="text-gray-200 mb-6"><i class="fas fa-bullhorn text-6xl"></i></div>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Informasi</h3>
                <p class="text-gray-500">Saat ini belum ada pengumuman atau edaran terbaru yang dipublikasikan oleh organisasi.</p>
            </div>
            
        <?php 
        // JIKA ADA DATA (Tampilan Grid Card seperti Berita)
        else: 
        ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php 
                $index = 0;
                foreach($informasi as $row): 
                ?>
                <div class="bg-white rounded-3xl shadow-lg shadow-gray-200/50 border border-gray-100 p-8 flex flex-col hover:-translate-y-2 transition duration-500 group relative" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 100 ?>">
                    
                    <!-- Ikon & Tanggal di atas -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="w-12 h-12 bg-orange-50 rounded-2xl flex items-center justify-center text-brand text-xl group-hover:bg-brand group-hover:text-white transition-colors duration-300">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <span class="text-sm font-bold text-gray-400 bg-gray-50 px-4 py-1.5 rounded-full border border-gray-100">
                            <?= date('d M Y', strtotime($row['tanggal_publikasi'])) ?>
                        </span>
                    </div>

                    <!-- Judul & Cuplikan Isi -->
                    <h3 class="text-xl font-bold text-dark mb-3 line-clamp-2 leading-tight">
                        <a href="informasi-detail.php?slug=<?= escape($row['slug']); ?>" class="hover:text-brand transition-colors">
                            <?= escape($row['judul']) ?>
                        </a>
                    </h3>
                    <p class="text-gray-500 mb-8 line-clamp-3 text-sm leading-relaxed flex-1">
                        <?= strip_tags($row['isi']); ?>
                    </p>

                    <!-- Bagian Bawah (Tombol Baca & Lampiran) -->
                    <div class="pt-5 border-t border-gray-100 flex items-center justify-between mt-auto">
                        <a href="informasi-detail.php?slug=<?= escape($row['slug']); ?>" class="text-brand font-bold text-sm flex items-center gap-2 hover:text-brand-dark transition">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>

                        <!-- Ikon Download (Hanya muncul jika ada file lampiran) -->
                        <?php if($row['file_lampiran']): ?>
                            <a href="uploads/informasi/<?= escape($row['file_lampiran']) ?>" target="_blank" class="w-10 h-10 bg-gray-50 border border-gray-100 rounded-full flex items-center justify-center text-gray-500 hover:bg-brand hover:text-white hover:border-brand transition shadow-sm" title="Unduh Lampiran">
                                <i class="fas fa-file-download"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                    
                </div>
                <?php $index++; endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>