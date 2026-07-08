<?php $current_page = basename($_SERVER['PHP_SELF']); ?>

<aside class="w-64 bg-white border-r border-gray-200 flex flex-col h-screen fixed left-0 top-0 shadow-sm z-50">
    
    <div class="p-6 text-center border-b border-gray-100 flex flex-col items-center justify-center h-24">
        <h2 class="text-2xl font-extrabold text-[#FF6200] tracking-wider">ADMIN CMS</h2>
        <p class="text-xs text-gray-400 mt-1 font-medium">Permata di Tondano</p>
    </div>
    
    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        
        <a href="index.php" class="flex items-center gap-3 py-3 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'index.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-home w-5 text-center"></i> Dashboard
        </a>
        
        <div class="pt-4 pb-2">
            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Publikasi</p>
        </div>
        
        <a href="berita.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'berita.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-newspaper w-5 text-center"></i> Berita
        </a>
        
        <a href="informasi.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'informasi.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-bullhorn w-5 text-center"></i> Informasi
        </a>
        
        <a href="dokumentasi.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'dokumentasi.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-camera-retro w-5 text-center"></i> Dokumentasi
        </a>
        
        <div class="pt-4 pb-2">
            <p class="px-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Organisasi</p>
        </div>
        
        <a href="struktur.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'struktur.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-users w-5 text-center"></i> Pengurus
        </a>
        
        <a href="pesan.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'pesan.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-envelope w-5 text-center"></i> Pesan Masuk
        </a>
        
        <a href="settings.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'settings.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-cog w-5 text-center"></i> Pengaturan
        </a>
        
        <a href="ganti-password.php" class="flex items-center gap-3 py-2.5 px-4 rounded-xl font-semibold transition-all duration-200 <?= ($current_page == 'ganti-password.php') ? 'bg-orange-50 text-[#FF6200] border-l-4 border-[#FF6200] shadow-sm' : 'text-gray-600 hover:bg-orange-50 hover:text-[#FF6200]' ?>">
            <i class="fas fa-shield-alt w-5 text-center"></i> Ganti Password
        </a>
        
    </nav>
    
    <div class="p-5 border-t border-gray-100 bg-gray-50">
        <a href="logout.php" onclick="return confirm('Yakin ingin keluar dari panel admin?')" class="flex items-center justify-center gap-2 py-3 px-4 bg-white border border-gray-200 text-red-600 rounded-xl hover:bg-red-50 hover:border-red-200 transition-all font-bold shadow-sm">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </div>
    
</aside>