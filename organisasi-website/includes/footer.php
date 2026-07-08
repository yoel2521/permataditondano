<footer class="bg-dark text-white mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Kolom 1: Info Organisasi & Sosmed -->
            <div>
                <h3 class="text-2xl font-bold mb-4 text-brand"><?= escape($settings['nama_organisasi'] ?? ''); ?></h3>
                <p class="text-gray-400 mb-6 leading-relaxed"><?= escape($settings['deskripsi'] ?? ''); ?></p>
                
                <!-- Ikon Sosial Media di Footer -->
                <div class="flex gap-4">
                    <?php if(!empty($settings['ig'])): ?>
                        <a href="<?= escape($settings['ig']) ?>" target="_blank" class="text-gray-400 hover:text-pink-500 transition-colors text-xl"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    
                    <?php if(!empty($settings['tiktok'])): ?>
                        <a href="<?= escape($settings['tiktok']) ?>" target="_blank" class="text-gray-400 hover:text-white transition-colors text-xl"><i class="fab fa-tiktok"></i></a>
                    <?php endif; ?>
                    
                    <?php if(!empty($settings['facebook'])): ?>
                        <a href="<?= escape($settings['facebook']) ?>" target="_blank" class="text-gray-400 hover:text-blue-500 transition-colors text-xl"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    
                    <?php if(!empty($settings['youtube'])): ?>
                        <a href="<?= escape($settings['youtube']) ?>" target="_blank" class="text-gray-400 hover:text-red-500 transition-colors text-xl"><i class="fab fa-youtube"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Kolom 2: Tautan Cepat -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Tautan Cepat</h4>
                <ul class="space-y-3 text-gray-400">
                    <li><a href="sejarah.php" class="hover:text-white transition">Sejarah Organisasi</a></li>
                    <li><a href="visi-misi.php" class="hover:text-white transition">Visi & Misi</a></li>
                    <li><a href="struktur.php" class="hover:text-white transition">Struktur Organisasi</a></li>
                    <li><a href="berita.php" class="hover:text-white transition">Berita Terbaru</a></li>
                </ul>
            </div>
            
            <!-- Kolom 3: Kontak Cepat -->
            <div>
                <h4 class="text-lg font-semibold mb-4 text-white">Kontak</h4>
                <ul class="space-y-4 text-gray-400">
                    <li class="flex items-start gap-3">
                        <i class="fas fa-map-marker-alt mt-1 text-brand w-5 text-center"></i> 
                        <span><?= escape($settings['alamat'] ?? ''); ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-phone mt-0.5 text-brand w-5 text-center"></i> 
                        <span><?= escape($settings['telepon'] ?? ''); ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fas fa-envelope mt-0.5 text-brand w-5 text-center"></i> 
                        <span><?= escape($settings['email'] ?? ''); ?></span>
                    </li>
                </ul>
            </div>
            
        </div>
        
        <!-- Copyright Bawah -->
        <div class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-500 text-sm">
            <p>&copy; <?= date('Y'); ?> <?= escape($settings['nama_organisasi'] ?? ''); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<!-- AOS Animation Script -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ 
        once: true, 
        offset: 80, 
        duration: 800 
    });
</script>
</body>
</html>