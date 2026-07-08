<?php
session_start();
require_once 'config/db.php';
require_once 'config/functions.php';

$stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
$settings = $stmt->fetch();
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escape($settings['nama_organisasi'] ?? 'PERMATA DI TONDANO'); ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: { 
                    colors: { 
                        brand: { light: '#FF8C00', DEFAULT: '#FF6200', dark: '#cc4e00' }, 
                        dark: '#1F2937' 
                    }, 
                    fontFamily: { sans: ['Poppins', 'sans-serif'] } 
                }
            }
        }
    </script>
    
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50 flex flex-col min-h-screen">

<nav class="fixed w-full z-50 bg-white/95 backdrop-blur-md shadow-sm border-b border-gray-100 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-24 items-center">
            
            <div class="flex-shrink-0 flex items-center gap-4 w-3/4 md:w-auto">
                <?php if(!empty($settings['logo']) && $settings['logo'] != 'default_logo.png'): ?>
                    <img src="uploads/settings/<?= escape($settings['logo']) ?>" alt="Logo" class="h-16 md:h-16 w-auto object-contain drop-shadow-sm">
                <?php else: ?>
                    <div class="w-12 h-12 shrink-0 bg-brand rounded-lg flex items-center justify-center text-white font-bold text-2xl shadow-md">
                        <?= substr($settings['nama_organisasi'], 0, 1); ?>
                    </div>
                <?php endif; ?>
                
                <a href="index.php" class="font-extrabold text-base md:text-lg lg:text-xl text-gray-900 tracking-tight leading-tight md:leading-snug hover:text-brand transition">
                    <?= escape($settings['nama_organisasi']); ?>
                </a>
            </div>
            
            <div class="hidden md:flex space-x-8 items-center">
                <a href="index.php" class="text-gray-600 font-semibold hover:text-brand transition">Beranda</a>
                
                <div class="relative group">
                    <button class="text-gray-600 font-semibold group-hover:text-brand transition flex items-center gap-1 py-8">
                        Tentang Kami <i class="fas fa-chevron-down text-xs ml-1 transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute left-0 mt-0 w-56 bg-white border border-gray-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-left z-50 overflow-hidden">
                        <a href="sejarah.php" class="block px-5 py-3 text-sm font-medium text-gray-600 hover:text-brand hover:bg-orange-50 border-b border-gray-50 transition">Sejarah Organisasi</a>
                        <a href="visi-misi.php" class="block px-5 py-3 text-sm font-medium text-gray-600 hover:text-brand hover:bg-orange-50 border-b border-gray-50 transition">Visi & Misi</a>
                        <a href="struktur.php" class="block px-5 py-3 text-sm font-medium text-gray-600 hover:text-brand hover:bg-orange-50 transition">Struktur Organisasi</a>
                    </div>
                </div>

                <div class="relative group">
                    <button class="text-gray-600 font-semibold group-hover:text-brand transition flex items-center gap-1 py-8">
                        Publikasi <i class="fas fa-chevron-down text-xs ml-1 transition-transform group-hover:rotate-180"></i>
                    </button>
                    <div class="absolute left-0 mt-0 w-56 bg-white border border-gray-100 rounded-xl shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top-left z-50 overflow-hidden">
                        <a href="berita.php" class="block px-5 py-3 text-sm font-medium text-gray-600 hover:text-brand hover:bg-orange-50 border-b border-gray-50 transition">Berita Organisasi</a>
                        <a href="informasi.php" class="block px-5 py-3 text-sm font-medium text-gray-600 hover:text-brand hover:bg-orange-50 border-b border-gray-50 transition">Papan Informasi</a>
                        <a href="dokumentasi.php" class="block px-5 py-3 text-sm font-medium text-gray-600 hover:text-brand hover:bg-orange-50 transition">Galeri Dokumentasi</a>
                    </div>
                </div>

                <a href="kontak.php" class="px-7 py-2.5 bg-brand text-white rounded-full hover:bg-brand-dark transition font-bold shadow-lg shadow-brand/30 tracking-wide">
                    Kontak
                </a>
            </div>

            <div class="md:hidden flex items-center">
                <button id="btn-mobile-menu" class="text-gray-600 hover:text-brand focus:outline-none p-2 transition">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </div>
    
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 absolute w-full shadow-2xl h-screen overflow-y-auto pb-24">
        <div class="px-4 pt-2 pb-6 space-y-2">
            <a href="index.php" class="block px-4 py-3 text-base font-semibold text-gray-700 hover:text-brand hover:bg-orange-50 rounded-xl transition">Beranda</a>
            
            <div>
                <button id="btn-mobile-tentang" class="w-full text-left px-4 py-3 text-base font-semibold text-gray-700 hover:text-brand hover:bg-orange-50 rounded-xl flex justify-between items-center transition">
                    Tentang Kami <i class="fas fa-chevron-down text-sm transition-transform duration-300"></i>
                </button>
                <div id="mobile-tentang-menu" class="hidden pl-8 pr-4 py-2 space-y-2 bg-gray-50 rounded-xl mt-1 border border-gray-100">
                    <a href="sejarah.php" class="block py-2 text-sm font-semibold text-gray-600 hover:text-brand">Sejarah Organisasi</a>
                    <a href="visi-misi.php" class="block py-2 text-sm font-semibold text-gray-600 hover:text-brand">Visi & Misi</a>
                    <a href="struktur.php" class="block py-2 text-sm font-semibold text-gray-600 hover:text-brand">Struktur Organisasi</a>
                </div>
            </div>

            <div>
                <button id="btn-mobile-publikasi" class="w-full text-left px-4 py-3 text-base font-semibold text-gray-700 hover:text-brand hover:bg-orange-50 rounded-xl flex justify-between items-center transition">
                    Publikasi <i class="fas fa-chevron-down text-sm transition-transform duration-300"></i>
                </button>
                <div id="mobile-publikasi-menu" class="hidden pl-8 pr-4 py-2 space-y-2 bg-gray-50 rounded-xl mt-1 border border-gray-100">
                    <a href="berita.php" class="block py-2 text-sm font-semibold text-gray-600 hover:text-brand">Berita Organisasi</a>
                    <a href="informasi.php" class="block py-2 text-sm font-semibold text-gray-600 hover:text-brand">Papan Informasi</a>
                    <a href="dokumentasi.php" class="block py-2 text-sm font-semibold text-gray-600 hover:text-brand">Galeri Dokumentasi</a>
                </div>
            </div>

            <a href="kontak.php" class="block px-4 py-3 text-base font-bold text-white bg-brand hover:bg-brand-dark rounded-xl mt-6 text-center shadow-md transition">Kontak Kami</a>
        </div>
    </div>
</nav>

<div class="pt-24"></div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Toggle Menu Utama
        document.getElementById('btn-mobile-menu').addEventListener('click', () => {
            const menu = document.getElementById('mobile-menu');
            const icon = document.querySelector('#btn-mobile-menu i');
            menu.classList.toggle('hidden');
            if(menu.classList.contains('hidden')){
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        });
        
        // Toggle Sub-menu Tentang Kami
        document.getElementById('btn-mobile-tentang').addEventListener('click', () => {
            document.getElementById('mobile-tentang-menu').classList.toggle('hidden');
            document.querySelector('#btn-mobile-tentang i').classList.toggle('rotate-180');
        });

        // Toggle Sub-menu Publikasi
        document.getElementById('btn-mobile-publikasi').addEventListener('click', () => {
            document.getElementById('mobile-publikasi-menu').classList.toggle('hidden');
            document.querySelector('#btn-mobile-publikasi i').classList.toggle('rotate-180');
        });
    });
</script>