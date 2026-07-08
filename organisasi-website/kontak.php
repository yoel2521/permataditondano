<?php 
require_once 'includes/header.php'; 

// Logika pemrosesan form kontak
$pesan_sukses = '';
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kirim_pesan'])) {
    $stmt = $pdo->prepare("INSERT INTO kontak_messages (nama, email, pesan) VALUES (?, ?, ?)");
    if($stmt->execute([trim($_POST['nama']), trim($_POST['email']), trim($_POST['pesan'])])) {
        $pesan_sukses = "Terima kasih! Pesan Anda telah berhasil dikirim dan akan segera kami proses.";
    }
}
?>

<!-- Bagian Header Halaman -->
<section class="bg-dark text-white py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-lg text-gray-300 max-w-2xl mx-auto">Kami selalu terbuka untuk mendengar, berkolaborasi, dan melayani Anda.</p>
    </div>
</section>

<!-- Bagian Konten Utama -->
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            
            <!-- KOLOM KIRI: Informasi Kontak & Sosial Media (5 Kolom) -->
            <div class="lg:col-span-5 space-y-10" data-aos="fade-right">
                <div>
                    <h2 class="text-3xl font-bold text-dark mb-4">Mari Terhubung</h2>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        Jangan ragu untuk menghubungi tim kami melalui form di samping atau melalui informasi di bawah ini. Kami akan merespons secepat mungkin.
                    </p>
                </div>
                
                <!-- Daftar Kontak (Alamat, Email, Telepon) -->
                <div class="space-y-8">
                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 shrink-0 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-brand text-2xl group hover:bg-brand hover:text-white transition-all duration-300">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-bold text-dark text-lg mb-1">Alamat Kantor</h4>
                            <p class="text-gray-600 leading-relaxed"><?= escape($settings['alamat'] ?? ''); ?></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 shrink-0 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-brand text-2xl group hover:bg-brand hover:text-white transition-all duration-300">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-bold text-dark text-lg mb-1">Alamat Email</h4>
                            <p class="text-gray-600"><?= escape($settings['email'] ?? ''); ?></p>
                        </div>
                    </div>

                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 shrink-0 bg-white rounded-2xl shadow-sm border border-gray-100 flex items-center justify-center text-brand text-2xl group hover:bg-brand hover:text-white transition-all duration-300">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="pt-1">
                            <h4 class="font-bold text-dark text-lg mb-1">Nomor Telepon</h4>
                            <p class="text-gray-600"><?= escape($settings['telepon'] ?? ''); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Bagian Tombol Sosial Media -->
                <div class="pt-8 border-t border-gray-200 mt-8">
                    <h4 class="font-bold text-dark text-lg mb-4">Ikuti Kami</h4>
                    <div class="flex gap-3">
                        <?php if(!empty($settings['ig'])): ?>
                            <a href="<?= escape($settings['ig']) ?>" target="_blank" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-pink-600 text-xl shadow hover:-translate-y-1 hover:shadow-lg transition-all border border-gray-100 hover:bg-gradient-to-tr hover:from-yellow-400 hover:via-pink-500 hover:to-purple-500 hover:text-white">
                                <i class="fab fa-instagram"></i>
                            </a>
                        <?php endif; ?>
                        
                        <?php if(!empty($settings['tiktok'])): ?>
                            <a href="<?= escape($settings['tiktok']) ?>" target="_blank" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-gray-900 text-xl shadow hover:-translate-y-1 hover:shadow-lg transition-all border border-gray-100 hover:bg-black hover:text-white">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        <?php endif; ?>

                        <?php if(!empty($settings['facebook'])): ?>
                            <a href="<?= escape($settings['facebook']) ?>" target="_blank" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-blue-600 text-xl shadow hover:-translate-y-1 hover:shadow-lg transition-all border border-gray-100 hover:bg-blue-600 hover:text-white">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php endif; ?>

                        <?php if(!empty($settings['youtube'])): ?>
                            <a href="<?= escape($settings['youtube']) ?>" target="_blank" class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-red-600 text-xl shadow hover:-translate-y-1 hover:shadow-lg transition-all border border-gray-100 hover:bg-red-600 hover:text-white">
                                <i class="fab fa-youtube"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Form Pengiriman (7 Kolom) -->
            <div class="lg:col-span-7" data-aos="fade-left">
                <div class="bg-white p-8 md:p-12 rounded-3xl shadow-xl shadow-gray-200/60 border border-gray-100">
                    <h3 class="text-2xl font-bold text-dark mb-8">Kirim Pesan Langsung</h3>
                    
                    <?php if($pesan_sukses): ?>
                        <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-8 flex items-center shadow-sm">
                            <i class="fas fa-check-circle text-2xl mr-3"></i>
                            <span class="font-medium"><?= $pesan_sukses ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="nama" placeholder="Masukkan nama Anda" required 
                                class="w-full px-5 py-4 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand/50 focus:border-brand transition-all text-gray-700">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                            <input type="email" name="email" placeholder="contoh@email.com" required 
                                class="w-full px-5 py-4 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand/50 focus:border-brand transition-all text-gray-700">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Pesan Anda</label>
                            <textarea name="pesan" rows="5" placeholder="Tuliskan pesan, pertanyaan, atau ide kolaborasi Anda di sini..." required 
                                class="w-full px-5 py-4 bg-gray-50/50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-brand/50 focus:border-brand transition-all text-gray-700 resize-none"></textarea>
                        </div>
                        
                        <div class="pt-2">
                            <button type="submit" name="kirim_pesan" class="w-full bg-brand text-white font-bold text-lg py-4 px-6 rounded-xl hover:bg-brand-dark transition-all duration-300 shadow-lg shadow-brand/30 flex justify-center items-center gap-2">
                                Kirim Pesan Sekarang <i class="fas fa-paper-plane text-sm"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Peta (Embedded Google Maps) -->
<section class="w-full h-[400px] bg-gray-200 relative z-0">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.5833215897047!2d124.908077514754!3d1.3051010990477145!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x328714eb6110f0f3%3A0x6b107b36f6d65416!2sTondano%2C%20Kabupaten%20Minahasa%2C%20Sulawesi%20Utara!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"
        class="grayscale hover:grayscale-0 transition-all duration-700">
    </iframe>
</section>

<?php require_once 'includes/footer.php'; ?>    