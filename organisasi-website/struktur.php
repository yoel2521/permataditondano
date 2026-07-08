<?php 
require_once 'includes/header.php'; 

$stmt = $pdo->query("SELECT * FROM struktur_organisasi ORDER BY urutan ASC");
$semua_pengurus = $stmt->fetchAll();

$dewan_pelindung = []; $dewan_penasehat = []; $dewan_pertimbangan = []; $pengurus_inti = []; $bidang = []; 

foreach($semua_pengurus as $p) {
    if($p['kelompok'] == 'Dewan Pelindung') $dewan_pelindung[] = $p;
    elseif($p['kelompok'] == 'Dewan Penasehat') $dewan_penasehat[] = $p;
    elseif($p['kelompok'] == 'Dewan Pertimbangan') $dewan_pertimbangan[] = $p;
    elseif($p['kelompok'] == 'Pengurus Inti') $pengurus_inti[] = $p;
    elseif($p['kelompok'] == 'Bidang') $bidang[$p['nama_bidang']][] = $p; 
}

function renderCard($person) {
    $foto_url = ($person['foto'] == 'default_user.jpg') 
        ? "https://ui-avatars.com/api/?name=".urlencode($person['nama'])."&background=FF6200&color=fff&size=512&bold=true" 
        : "uploads/struktur/".escape($person['foto']);
    return '
    <div class="bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100 text-center group hover:shadow-xl hover:-translate-y-2 transition-all duration-300">
        <div class="h-56 overflow-hidden relative bg-gray-200">
            <img src="'.$foto_url.'" alt="'.escape($person['nama']).'" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
        </div>
        <div class="p-5">
            <h3 class="text-md md:text-lg font-bold text-dark mb-1">'.escape($person['nama']).'</h3>
            <p class="text-brand font-semibold text-sm">'.escape($person['jabatan']).'</p>
        </div>
    </div>';
}
?>

<section class="bg-dark text-white py-24 relative overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center" data-aos="fade-up">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-6">Struktur Organisasi</h1>
        
        <?php if(!empty($settings['periode_struktur'])): ?>
        <div class="inline-flex items-center gap-2 bg-gradient-to-r from-brand to-brand-light text-white font-bold px-6 py-2 rounded-full mb-6 shadow-xl border border-white/20 tracking-wide">
            <i class="fas fa-users-cog"></i> Kepengurusan Periode <?= escape($settings['periode_struktur']); ?>
        </div>
        <?php endif; ?>

        <p class="text-lg text-gray-300 max-w-2xl mx-auto">Mengenal tokoh dan penggerak di balik layar PERMATA DI TONDANO.</p>
    </div>
</section>

    <section class="py-20 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">
        
        <?php if(empty($semua_pengurus)): ?>
            <div class="text-center text-gray-500 py-20 text-xl font-bold">Data Struktur Organisasi belum ditambahkan.</div>
        <?php endif; ?>

        <!-- SECTION: DEWAN PELINDUNG, PENASEHAT, PERTIMBANGAN -->
        <?php if($dewan_pelindung || $dewan_penasehat || $dewan_pertimbangan): ?>
        <div data-aos="fade-up">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-dark uppercase tracking-wide">Majelis & Dewan</h2>
                <div class="w-20 h-1.5 bg-brand mx-auto rounded-full mt-4"></div>
            </div>
            
            <div class="space-y-16">
                <?php if($dewan_pelindung): ?>
                <div>
                    <h3 class="text-xl font-bold text-gray-700 text-center mb-6">Dewan Pelindung</h3>
                    <div class="flex flex-wrap justify-center gap-6">
                        <?php foreach($dewan_pelindung as $p) echo '<div class="w-full sm:w-64">'.renderCard($p).'</div>'; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($dewan_penasehat): ?>
                <div>
                    <h3 class="text-xl font-bold text-gray-700 text-center mb-6">Dewan Penasehat</h3>
                    <div class="flex flex-wrap justify-center gap-6">
                        <?php foreach($dewan_penasehat as $p) echo '<div class="w-full sm:w-64">'.renderCard($p).'</div>'; ?>
                    </div>
                </div>
                <?php endif; ?>

                <?php if($dewan_pertimbangan): ?>
                <div>
                    <h3 class="text-xl font-bold text-gray-700 text-center mb-6">Dewan Pertimbangan Organisasi</h3>
                    <div class="flex flex-wrap justify-center gap-6">
                        <?php foreach($dewan_pertimbangan as $p) echo '<div class="w-full sm:w-64">'.renderCard($p).'</div>'; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- SECTION: BADAN PENGURUS INTI -->
        <?php if($pengurus_inti): ?>
        <div data-aos="fade-up">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-dark uppercase tracking-wide">Badan Pengurus Inti</h2>
                <div class="w-20 h-1.5 bg-brand mx-auto rounded-full mt-4"></div>
            </div>
            <div class="flex flex-wrap justify-center gap-8">
                <?php foreach($pengurus_inti as $p) echo '<div class="w-full sm:w-72">'.renderCard($p).'</div>'; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- SECTION: BIDANG-BIDANG (Dibuat Grid) -->
        <?php if($bidang): ?>
        <div data-aos="fade-up">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-dark uppercase tracking-wide">Bidang - Bidang</h2>
                <div class="w-20 h-1.5 bg-brand mx-auto rounded-full mt-4"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-10">
                <?php foreach($bidang as $nama_bidang => $anggota_bidang): ?>
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-lg">
                    <h3 class="text-xl font-bold text-center text-white bg-dark py-3 rounded-xl mb-6 shadow-md shadow-dark/20">
                        <?= escape($nama_bidang); ?>
                    </h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <?php foreach($anggota_bidang as $p): ?>
                            <!-- Card Versi Kecil Khusus untuk Bidang -->
                            <div class="text-center group">
                                <?php 
                                    $foto_url = ($p['foto'] == 'default_user.jpg') 
                                        ? "https://ui-avatars.com/api/?name=".urlencode($p['nama'])."&background=FF6200&color=fff&size=256&bold=true" 
                                        : "uploads/struktur/".escape($p['foto']);
                                ?>
                                <img src="<?= $foto_url ?>" class="w-24 h-24 mx-auto rounded-full object-cover shadow-md border-4 border-gray-50 mb-3 group-hover:scale-105 transition">
                                <h4 class="font-bold text-gray-800 text-sm leading-tight mb-1"><?= escape($p['nama']) ?></h4>
                                <p class="text-xs font-semibold text-brand"><?= escape($p['jabatan']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>