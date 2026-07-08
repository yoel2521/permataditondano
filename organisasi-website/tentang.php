<?php require_once 'includes/header.php'; ?>

<section class="bg-dark text-white py-20 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Tentang Kami</h1>
        <p class="text-lg text-gray-300 max-w-2xl mx-auto">Mengenal lebih dekat visi dan misi <?= escape($settings['nama_organisasi']); ?>.</p>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-12">
        <div class="bg-gray-50 p-10 rounded-3xl border border-gray-100 shadow-lg" data-aos="fade-right">
            <h2 class="text-3xl font-bold text-dark mb-4">Visi Kami</h2>
            <p class="text-gray-600 leading-relaxed text-lg">
                Menjadi pionir dalam menciptakan ekosistem teknologi dan pendidikan yang inklusif, inovatif, dan berdampak nyata bagi kemajuan bangsa di kancah global.
            </p>
        </div>
        <div class="bg-brand text-white p-10 rounded-3xl shadow-xl" data-aos="fade-left">
            <h2 class="text-3xl font-bold mb-4">Misi Kami</h2>
            <ul class="space-y-4 text-white/90">
                <li class="flex items-start gap-3"><i class="fas fa-check-circle mt-1"></i> Menyelenggarakan program edukasi teknologi inklusif.</li>
                <li class="flex items-start gap-3"><i class="fas fa-check-circle mt-1"></i> Membangun kolaborasi strategis dengan berbagai institusi.</li>
            </ul>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>