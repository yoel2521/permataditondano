<?php require_once 'includes/header.php'; ?>

<section class="bg-dark text-white py-20 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Sejarah Kami</h1>
        <p class="text-lg text-gray-300 max-w-2xl mx-auto">Perjalanan dan jejak langkah <?= escape($settings['nama_organisasi']); ?>.</p>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Timeline Container -->
        <div class="relative border-l-4 border-brand/20 ml-3 md:ml-6 space-y-12">
            
            <!-- Item 1 -->
            <div class="relative pl-8 md:pl-12" data-aos="fade-up">
                <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-brand ring-4 ring-white"></div>
                <div class="text-brand font-bold text-sm md:text-base mb-1">Tahun Pendirian</div>
                <h3 class="text-2xl font-bold text-dark mb-3">Langkah Awal PERMATA</h3>
                <p class="text-gray-600 leading-relaxed">
                    Berawal dari kepedulian terhadap masyarakat, organisasi ini didirikan di Tondano dengan tujuan awal merangkul komunitas lokal untuk saling memberdayakan.
                </p>
            </div>

            <!-- Item 2 -->
            <div class="relative pl-8 md:pl-12" data-aos="fade-up" data-aos-delay="100">
                <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-brand ring-4 ring-white"></div>
                <div class="text-brand font-bold text-sm md:text-base mb-1">Perkembangan</div>
                <h3 class="text-2xl font-bold text-dark mb-3">Memperluas Dampak</h3>
                <p class="text-gray-600 leading-relaxed">
                    Kami mulai menjalankan berbagai program sosial dan pendidikan berkelanjutan yang berhasil menjangkau lebih banyak relawan dan donatur dari berbagai kalangan.
                </p>
            </div>

            <!-- Item 3 -->
            <div class="relative pl-8 md:pl-12" data-aos="fade-up" data-aos-delay="200">
                <div class="absolute -left-[11px] top-1 w-5 h-5 rounded-full bg-brand ring-4 ring-white"></div>
                <div class="text-brand font-bold text-sm md:text-base mb-1">Masa Kini</div>
                <h3 class="text-2xl font-bold text-dark mb-3">Transformasi Nonprofit Modern</h3>
                <p class="text-gray-600 leading-relaxed">
                    Hingga hari ini, <?= escape($settings['nama_organisasi']); ?> terus berinovasi menjadi wadah nonprofit profesional yang transparan, berintegritas, dan membawa terang bagi sesama.
                </p>
            </div>

        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>