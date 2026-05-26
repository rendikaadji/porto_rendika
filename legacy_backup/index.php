<?php
// Dynamic DB Loader
require_once 'admin/db.php';

// Fetch profile configuration
$stmt = $pdo->query("SELECT * FROM `profile` WHERE `id` = 1 LIMIT 1");
$profile = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$profile) {
    $profile = [
        'name' => 'Rendika Adji Putra',
        'short_name' => 'Rendika Adji',
        'role' => 'Software Engineer & AI Enthusiast',
        'email' => 'rendika@dev.io',
        'avatar' => 'assets/pp.jpeg',
        'bio' => 'Rendika adalah mahasiswa Teknik Informatika yang aktif menyelesaikan proyek website dan computer vision berbasis Python & Laravel. Berfokus pada arsitektur kode terstruktur & perlindungan data.',
        'cv_name' => 'CV_Rendika_Adji_Putra.pdf'
    ];
}

// Fetch products from database
$stmt = $pdo->query("SELECT * FROM `products` ORDER BY `created_at` DESC");
$productsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

$storeProducts = [];
foreach ($productsRaw as $p) {
    $storeProducts[$p['id']] = [
        'id' => $p['id'],
        'name' => $p['name'],
        'category' => $p['category'],
        'price' => (int)$p['price'],
        'oldPrice' => (int)$p['old_price'],
        'icon' => $p['icon'],
        'color' => $p['color'],
        'badge' => $p['badge'],
        'description' => $p['description'],
        'image' => $p['image'],
        'media' => json_decode($p['media'] ?? '[]', true) ?: (empty($p['image']) ? [] : [$p['image']]),
        'deliverables' => json_decode($p['deliverables'], true) ?: []
    ];
}

// Fetch projects from database
$stmt = $pdo->query("SELECT * FROM `projects` ORDER BY `created_at` DESC");
$projectsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);

$projectBlueprints = [];
foreach ($projectsRaw as $p) {
    $projectBlueprints[$p['id']] = [
        'id' => $p['id'],
        'title' => $p['title'],
        'tag' => $p['tag'],
        'desc' => $p['desc_text'],
        'icon' => $p['icon'],
        'color' => $p['color'],
        'categoryTag' => $p['category_tag'],
        'badge' => $p['badge'],
        'tech' => json_decode($p['tech'], true) ?: [],
        'specs' => json_decode($p['specs'], true) ?: [],
        'flow' => $p['flow'],
        'media' => json_decode($p['media'] ?? '[]', true) ?: [],
        'glow' => strpos($p['color'], 'secondary') !== false ? 'shadow-glow-secondary' : (strpos($p['color'], 'accent') !== false ? 'shadow-glow-accent' : 'shadow-glow-primary')
    ];
}
?>
<!DOCTYPE html>
<html class="dark scroll-smooth overflow-x-hidden" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?php echo htmlspecialchars($profile['name']); ?> - Premium Interactive Portfolio</title>
    
    <!-- Google Fonts: Outfit for headlines, Plus Jakarta Sans for body, JetBrains Mono for code -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet"/>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Tailwind Custom Configuration mapped to dynamic CSS variables -->
    <script id="tailwind-config">
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                primary: 'var(--theme-primary)',
                secondary: 'var(--theme-secondary)',
                accent: 'var(--theme-accent)',
                'surface-custom': 'var(--color-surface)',
                'surface-border': 'var(--color-surface-border)',
                'bg-custom': 'var(--color-bg)',
              },
              fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                display: ['Outfit', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
              },
              boxShadow: {
                'glow-primary': '0 0 25px rgba(var(--theme-primary-rgb), 0.35)',
                'glow-secondary': '0 0 25px rgba(var(--theme-secondary-rgb), 0.35)',
                'glow-accent': '0 0 25px rgba(var(--theme-accent-rgb), 0.35)',
              }
            }
          }
        }
    </script>

    <!-- Custom High-End Styling for Glassmorphism, Neon Blobs, and Micro-animations -->
    <style>
        :root {
            /* Core Background Elements */
            --color-bg: #070913;
            --color-surface: rgba(13, 17, 33, 0.7);
            --color-surface-border: rgba(255, 255, 255, 0.07);
            
            /* Theme 1: Nebula Dream (Default) */
            --theme-primary: #8b5cf6;
            --theme-primary-rgb: 139, 92, 246;
            --theme-secondary: #3b82f6;
            --theme-secondary-rgb: 59, 130, 246;
            --theme-accent: #ec4899;
            --theme-accent-rgb: 236, 72, 153;
            --theme-glow: rgba(139, 92, 246, 0.35);
        }

        .theme-cyberpunk {
            --theme-primary: #00f0ff;
            --theme-primary-rgb: 0, 240, 255;
            --theme-secondary: #ff007f;
            --theme-secondary-rgb: 255, 0, 127;
            --theme-accent: #9d00ff;
            --theme-accent-rgb: 157, 0, 255;
            --theme-glow: rgba(0, 240, 255, 0.35);
        }

        .theme-emerald {
            --theme-primary: #10b981;
            --theme-primary-rgb: 16, 185, 129;
            --theme-secondary: #06b6d4;
            --theme-secondary-rgb: 6, 182, 212;
            --theme-accent: #84cc16;
            --theme-accent-rgb: 132, 204, 22;
            --theme-glow: rgba(16, 185, 129, 0.35);
        }

        .theme-lava {
            --theme-primary: #f97316;
            --theme-primary-rgb: 249, 115, 22;
            --theme-secondary: #ef4444;
            --theme-secondary-rgb: 239, 68, 68;
            --theme-accent: #eab308;
            --theme-accent-rgb: 234, 179, 8;
            --theme-glow: rgba(249, 115, 22, 0.35);
        }

        @keyframes scan {
            0%, 100% {
                top: 8px;
            }
            50% {
                top: 152px;
            }
        }

        html, body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            background-color: var(--color-bg);
            color: #f3f4f6;
            overflow-x: hidden;
            transition: background-color 0.5s ease;
        }

        /* Ambient Glow Blobs */
        .glow-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
            opacity: 0.45;
            mix-blend-mode: screen;
            pointer-events: none;
            z-index: 0;
            transition: all 0.8s ease-in-out;
        }
        
        .blob-1 {
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, var(--theme-primary) 0%, rgba(0,0,0,0) 70%);
            top: 10%;
            left: -5%;
            animation: float-blob-1 25s infinite alternate ease-in-out;
        }

        .blob-2 {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, var(--theme-secondary) 0%, rgba(0,0,0,0) 70%);
            top: 45%;
            right: -10%;
            animation: float-blob-2 28s infinite alternate ease-in-out;
        }

        .blob-3 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, var(--theme-accent) 0%, rgba(0,0,0,0) 70%);
            bottom: 5%;
            left: 20%;
            animation: float-blob-3 22s infinite alternate ease-in-out;
        }

        @keyframes float-blob-1 {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(80px, 60px) scale(1.1); }
            100% { transform: translate(-40px, 120px) scale(0.95); }
        }
        @keyframes float-blob-2 {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-100px, 80px) scale(0.9); }
            100% { transform: translate(60px, -60px) scale(1.15); }
        }
        @keyframes float-blob-3 {
            0% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(60px, -90px) scale(1.05); }
            100% { transform: translate(-80px, 40px) scale(0.85); }
        }

        /* Tech Mesh Pattern Overlay */
        .tech-mesh {
            background-size: 50px 50px;
            background-image: 
                linear-gradient(to right, rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
        }

        /* Glassmorphic Panel Base */
        .glass-panel {
            background: var(--color-surface);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--color-surface-border);
            transition: border-color 0.4s ease, box-shadow 0.4s ease, transform 0.4s ease;
        }
        
        .glass-panel:hover {
            border-color: rgba(var(--theme-primary-rgb), 0.3);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.5), 0 0 15px rgba(var(--theme-primary-rgb), 0.1);
        }

        /* Dynamic Theme Switcher Circles */
        .theme-circle {
            position: relative;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .theme-circle:hover {
            transform: scale(1.2);
            box-shadow: 0 0 15px currentColor;
        }
        .theme-circle.active::after {
            content: '';
            position: absolute;
            inset: -4px;
            border: 2px solid currentColor;
            border-radius: 50%;
            animation: pulse-ring 1.5s infinite;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.9); opacity: 1; }
            100% { transform: scale(1.3); opacity: 0; }
        }

        /* Dynamic Gradient Text */
        .text-gradient {
            background: linear-gradient(135deg, var(--theme-primary) 0%, var(--theme-secondary) 50%, var(--theme-accent) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: all 0.5s ease;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #070913;
        }
        ::-webkit-scrollbar-thumb {
            background: rgba(var(--theme-primary-rgb), 0.3);
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: rgba(var(--theme-primary-rgb), 0.6);
        }

        /* Reveal Animation Framework */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1.6s cubic-bezier(0.16, 1, 0.3, 1), transform 1.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal-left {
            opacity: 0;
            transform: translateX(-40px);
            transition: opacity 1.6s cubic-bezier(0.16, 1, 0.3, 1), transform 1.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-left.active {
            opacity: 1;
            transform: translateX(0);
        }
        .reveal-right {
            opacity: 0;
            transform: translateX(40px);
            transition: opacity 1.6s cubic-bezier(0.16, 1, 0.3, 1), transform 1.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal-right.active {
            opacity: 1;
            transform: translateX(0);
        }

        /* Prevent horizontal overflow stretching and layout clipping on mobile/tablet */
        @media (max-width: 1023px) {
            .reveal-left {
                transform: translateY(10px);
            }
            .reveal-right {
                transform: translateY(10px);
            }
            .reveal-left.active, .reveal-right.active {
                transform: translateY(0);
            }
        }

        /* Continuous Silky-Smooth Scrolling Marquee Loop */
        .animate-marquee {
            display: inline-flex;
            gap: 2.5rem;
            animation: marquee 25s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }

        /* Coding terminal lines spacing */
        .term-line {
            display: flex;
            align-items: flex-start;
            margin-bottom: 4px;
        }

        /* Toast Container styling */
        #toast-container {
            z-index: 100;
        }

        /* Rotating border effect for developer photo frame */
        .glowing-frame::before {
            content: '';
            position: absolute;
            inset: -4px;
            background: linear-gradient(135deg, var(--theme-primary), var(--theme-secondary), var(--theme-accent));
            border-radius: 50%;
            z-index: -1;
            animation: rotate-frame 6s linear infinite;
        }
        @keyframes rotate-frame {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Digital image alignment correction (restored to normal) */
        .profile-img-straight {
            transform: rotate(0deg) scale(1);
            transition: transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .group:hover .profile-img-straight {
            transform: rotate(0deg) scale(1.1);
        }
        .nav-img-straight {
            transform: rotate(0deg) scale(1);
        }
    </style>
</head>
<body class="bg-bg-custom text-gray-200 font-sans min-h-screen relative antialiased tech-mesh overflow-x-hidden">

    <!-- Isolated Background Layer to prevent any layout overflow-x -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0 max-w-full">
        <!-- Ambient Neon Glowing Background Blobs -->
        <div class="glow-blob blob-1" id="blob-1"></div>
        <div class="glow-blob blob-2" id="blob-2"></div>
        <div class="glow-blob blob-3" id="blob-3"></div>

        <!-- Background Dynamic Particle Canvas -->
        <canvas class="absolute inset-0 pointer-events-none" id="particle-canvas"></canvas>
    </div>

    <!-- TopAppBar Nav Bar -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 backdrop-blur-md border-b border-white/5 bg-black/35 py-4" id="main-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex justify-between items-center">
            
            <!-- Logo badge -->
            <a class="flex items-center gap-3 group cursor-pointer" href="#home">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-accent p-[2px] flex items-center justify-center shadow-glow-primary overflow-hidden">
                    <img src="<?php echo htmlspecialchars($profile['avatar']); ?>" alt="<?php echo htmlspecialchars($profile['short_name']); ?>" class="w-full h-full object-cover rounded-full nav-img-straight" />
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-lg leading-tight tracking-wide text-white group-hover:text-primary transition-colors">
                        <?php echo htmlspecialchars($profile['short_name']); ?>
                    </span>
                    <span class="font-mono text-xs text-accent font-semibold tracking-widest flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span> PORTFOLIO.DEV
                    </span>
                </div>
            </a>

            <!-- Nav Links (Desktop) -->
            <div class="hidden md:flex items-center gap-1 bg-white/5 border border-white/5 rounded-full px-2 py-1.5 backdrop-blur-xl">
                <a class="text-sm font-semibold px-4 py-2 rounded-full text-white bg-primary/20 border border-primary/20 shadow-sm transition-all duration-300 nav-link-btn" href="#home" data-section="home">Home</a>
                <a class="text-sm font-semibold px-4 py-2 rounded-full text-gray-400 hover:text-white transition-all duration-300 nav-link-btn" href="#about" data-section="about">About</a>
                <a class="text-sm font-semibold px-4 py-2 rounded-full text-gray-400 hover:text-white transition-all duration-300 nav-link-btn" href="#projects" data-section="projects">Projects</a>
                <a class="text-sm font-semibold px-4 py-2 rounded-full text-gray-400 hover:text-white transition-all duration-300 nav-link-btn" href="#store" data-section="store">Store</a>
                <a class="text-sm font-semibold px-4 py-2 rounded-full text-gray-400 hover:text-white transition-all duration-300 nav-link-btn" href="#contact" data-section="contact">Contact</a>
            </div>

            <!-- Dynamic Theme Accent Swapper & Actions -->
            <div class="hidden md:flex items-center gap-6">
                <!-- Color switch panel -->
                <div class="flex items-center gap-2.5 bg-white/5 px-3 py-1.5 rounded-full border border-white/5 relative group" title="Ubah Aksen Warna">
                    <span class="material-symbols-outlined text-sm text-gray-400">palette</span>
                    <div class="theme-circle active text-violet-500 w-4 h-4 rounded-full bg-violet-500" onclick="changeTheme('nebula', this)"></div>
                    <div class="theme-circle text-cyan-400 w-4 h-4 rounded-full bg-cyan-400" onclick="changeTheme('cyberpunk', this)"></div>
                    <div class="theme-circle text-emerald-400 w-4 h-4 rounded-full bg-emerald-400" onclick="changeTheme('emerald', this)"></div>
                    <div class="theme-circle text-orange-500 w-4 h-4 rounded-full bg-orange-500" onclick="changeTheme('lava', this)"></div>
                </div>

                <!-- Premium Shopping Cart Trigger -->
                <button onclick="toggleCartDrawer()" class="relative flex items-center justify-center text-white bg-white/5 border border-white/10 hover:border-primary/50 w-11 h-11 rounded-xl cursor-pointer transition-all duration-300 group" title="Buka Keranjang Belanja">
                    <span class="material-symbols-outlined text-xl transition-transform duration-300 group-hover:rotate-12">shopping_cart</span>
                    <span id="cart-badge-count" class="absolute -top-1.5 -right-1.5 bg-accent text-white font-mono text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center border border-[#070913] scale-0 transition-transform duration-300 shadow-glow-accent">0</span>
                </button>

                <!-- Call to Action button -->
                <button onclick="openResumeModal()" class="relative group overflow-hidden bg-gradient-to-r from-primary to-secondary text-white px-5 py-2.5 rounded-xl font-display font-semibold text-sm shadow-md transition-all duration-300 hover:scale-[1.03] active:scale-[0.98] shadow-glow-primary">
                    <span class="relative z-10 flex items-center gap-2">
                        Resume <span class="material-symbols-outlined text-sm">download</span>
                    </span>
                    <span class="absolute inset-0 bg-gradient-to-r from-accent to-primary opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></span>
                </button>
            </div>

            <!-- Mobile Navigation Triggers -->
            <div class="md:hidden flex items-center gap-2">
                <!-- Mobile Cart Button -->
                <button onclick="toggleCartDrawer()" class="relative flex items-center justify-center text-white bg-white/5 border border-white/10 w-10 h-10 rounded-xl cursor-pointer">
                    <span class="material-symbols-outlined text-lg">shopping_cart</span>
                    <span id="cart-badge-count-mobile" class="absolute -top-1.5 -right-1.5 bg-accent text-white font-mono text-[9px] font-black w-5 h-5 rounded-full flex items-center justify-center border border-[#070913] scale-0 transition-transform duration-300 shadow-glow-accent">0</span>
                </button>
                <!-- Mobile Hamburger Toggle -->
                <button class="flex items-center justify-center text-white bg-white/5 border border-white/10 w-10 h-10 rounded-xl" onclick="toggleMobileMenu()">
                    <span class="material-symbols-outlined" id="mobile-menu-icon">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Slider -->
        <div class="hidden absolute top-20 left-4 right-4 bg-[#0d1121]/95 backdrop-blur-2xl border border-white/10 rounded-2xl p-6 shadow-2xl z-40 transition-all duration-300 md:hidden flex flex-col gap-6" id="mobile-menu-panel">
            <div class="flex flex-col gap-4">
                <a class="text-lg font-display font-bold py-2 border-b border-white/5 text-primary flex justify-between items-center mobile-nav-link" href="#home" data-section="home">Home <span class="material-symbols-outlined text-sm">chevron_right</span></a>
                <a class="text-lg font-display font-bold py-2 border-b border-white/5 text-gray-300 hover:text-white flex justify-between items-center mobile-nav-link" href="#about" data-section="about">About <span class="material-symbols-outlined text-sm">chevron_right</span></a>
                <a class="text-lg font-display font-bold py-2 border-b border-white/5 text-gray-300 hover:text-white flex justify-between items-center mobile-nav-link" href="#projects" data-section="projects">Projects <span class="material-symbols-outlined text-sm">chevron_right</span></a>
                <a class="text-lg font-display font-bold py-2 border-b border-white/5 text-gray-300 hover:text-white flex justify-between items-center mobile-nav-link" href="#store" data-section="store">Store <span class="material-symbols-outlined text-sm">chevron_right</span></a>
                <a class="text-lg font-display font-bold py-2 border-b border-white/5 text-gray-300 hover:text-white flex justify-between items-center mobile-nav-link" href="#contact" data-section="contact">Contact <span class="material-symbols-outlined text-sm">chevron_right</span></a>
            </div>
            
            <div class="flex flex-col gap-4 pt-4 border-t border-white/5">
                <span class="font-mono text-xs text-gray-400 uppercase tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined text-xs">palette</span> Pilih Aksen Warna
                </span>
                <div class="flex items-center gap-4 bg-white/5 p-3 rounded-xl justify-around border border-white/5">
                    <div class="flex flex-col items-center gap-1 cursor-pointer" onclick="changeTheme('nebula', null); toggleMobileMenu();">
                        <div class="w-7 h-7 rounded-full bg-violet-600 border-2 border-white/20"></div>
                        <span class="text-[10px] font-mono">Nebula</span>
                    </div>
                    <div class="flex flex-col items-center gap-1 cursor-pointer" onclick="changeTheme('cyberpunk', null); toggleMobileMenu();">
                        <div class="w-7 h-7 rounded-full bg-cyan-400 border-2 border-white/20"></div>
                        <span class="text-[10px] font-mono">Cyber</span>
                    </div>
                    <div class="flex flex-col items-center gap-1 cursor-pointer" onclick="changeTheme('emerald', null); toggleMobileMenu();">
                        <div class="w-7 h-7 rounded-full bg-emerald-500 border-2 border-white/20"></div>
                        <span class="text-[10px] font-mono">Emerald</span>
                    </div>
                    <div class="flex flex-col items-center gap-1 cursor-pointer" onclick="changeTheme('lava', null); toggleMobileMenu();">
                        <div class="w-7 h-7 rounded-full bg-orange-500 border-2 border-white/20"></div>
                        <span class="text-[10px] font-mono">Lava</span>
                    </div>
                </div>
            </div>

            <button onclick="openResumeModal(); toggleMobileMenu();" class="w-full bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-display font-semibold shadow-lg shadow-glow-primary flex justify-center items-center gap-2">
                Resume <span class="material-symbols-outlined text-sm">download</span>
            </button>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 pt-36 pb-24 relative z-10 w-full overflow-hidden">
        
        <!-- Hero Section -->
        <section class="min-h-[80vh] flex flex-col justify-center lg:grid lg:grid-cols-12 gap-12 items-center mb-28" id="home">
            
            <!-- Left Side: Hero Bio & Intro -->
            <div class="col-span-12 lg:col-span-7 flex flex-col justify-center space-y-8 text-left reveal-left active">
                
                <!-- Open for Freelance Glowing Badge -->
                <div class="inline-flex self-start items-center gap-2.5 bg-gradient-to-r from-primary/15 to-accent/15 border border-primary/20 px-4 py-2 rounded-full backdrop-blur-md">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                    </span>
                    <span class="font-mono text-xs text-white tracking-wide font-medium flex items-center gap-1.5 uppercase">
                        <span class="hidden sm:inline">Aktif mengeksekusi proyek berbayar</span>
                        <span class="inline sm:hidden">Proyek Aktif</span>
                        <span class="material-symbols-outlined text-xs text-accent">verified</span>
                    </span>
                </div>

                <div class="space-y-4">
                    <h1 class="font-display font-extrabold text-4xl sm:text-5xl md:text-6xl text-white leading-tight tracking-tight">
                        Halo, saya <br />
                        <span class="text-gradient drop-shadow-xl" id="hero-name"><?php echo htmlspecialchars($profile['name']); ?>.</span>
                    </h1>
                    
                    <!-- Dynamic Typing Text Subtitle -->
                    <div class="font-mono text-sm sm:text-base text-secondary flex items-center gap-2 bg-white/5 border border-white/5 py-2.5 px-4 rounded-xl max-w-lg shadow-sm">
                        <span class="material-symbols-outlined text-lg text-primary animate-bounce">terminal</span>
                        <span id="typing-text"><?php echo htmlspecialchars($profile['role']); ?></span><span class="animate-pulse font-bold text-primary">|</span>
                    </div>
                </div>

                <p class="font-sans text-gray-400 text-base sm:text-lg leading-relaxed max-w-xl">
                    Sebagai mahasiswa IT yang berdedikasi menciptakan solusi digital yang aman, efisien, dan berdampak nyata. Saya menjembatani teori akademis dan implementasi industri profesional.
                </p>

                <!-- Dual Calls to Action -->
                <div class="flex flex-wrap gap-4 pt-4">
                    <a class="group relative overflow-hidden bg-gradient-to-r from-primary to-secondary text-white px-8 py-4 rounded-xl font-display font-semibold tracking-wide shadow-lg shadow-glow-primary transition-all duration-300 hover:scale-[1.04] active:scale-[0.98] flex items-center gap-2.5" href="#projects">
                        Lihat Karya Saya 
                        <span class="material-symbols-outlined text-sm font-bold group-hover:translate-x-1.5 transition-transform duration-300">arrow_forward</span>
                    </a>
                    
                    <a class="relative group bg-white/5 hover:bg-white/10 text-white border border-white/10 px-8 py-4 rounded-xl font-display font-semibold tracking-wide backdrop-blur-md transition-all duration-300 hover:scale-[1.04] active:scale-[0.98] hover:border-secondary shadow-md flex items-center gap-2" href="#contact">
                        Hubungi Saya
                        <span class="material-symbols-outlined text-sm text-secondary animate-pulse">mail</span>
                    </a>
                </div>
            </div>

            <!-- Right Side: VS Code Editor & Interactive CLI Terminal -->
            <div class="col-span-12 lg:col-span-5 w-full reveal-right active">
                
                <!-- Mockup VS Code Editor Frame -->
                <div class="glass-panel rounded-2xl overflow-hidden shadow-2xl border border-white/10 w-full relative">
                    
                    <!-- Title Bar / Window Actions -->
                    <div class="bg-black/40 px-4 py-3 flex items-center justify-between border-b border-white/5">
                        <div class="flex gap-2">
                            <div class="w-3.5 h-3.5 rounded-full bg-red-500/80 cursor-pointer hover:bg-red-600 transition-colors"></div>
                            <div class="w-3.5 h-3.5 rounded-full bg-yellow-500/80 cursor-pointer hover:bg-yellow-600 transition-colors"></div>
                            <div class="w-3.5 h-3.5 rounded-full bg-green-500/80 cursor-pointer hover:bg-green-600 transition-colors"></div>
                        </div>
                        <div class="font-mono text-xs text-gray-400 font-medium flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-xs text-blue-400">code_blocks</span> profile.json — Visual Studio Code
                        </div>
                        <div class="w-10"></div>
                    </div>

                    <!-- Editor Tabs -->
                    <div class="bg-black/25 flex border-b border-white/5 font-mono text-[10px] sm:text-xs">
                        <div id="tab-btn-json" class="bg-[#0b0e1b] text-primary px-2.5 sm:px-4 py-2 border-t border-primary flex items-center gap-1 sm:gap-1.5 border-r border-white/5 font-semibold cursor-pointer" onclick="switchEditorTab('json')">
                            <span class="material-symbols-outlined text-[11px] sm:text-xs text-yellow-500">javascript</span> profile.json
                        </div>
                        <div id="tab-btn-skills" class="text-gray-400 px-2.5 sm:px-4 py-2 hover:bg-white/5 flex items-center gap-1 sm:gap-1.5 border-r border-white/5 cursor-pointer" onclick="switchEditorTab('skills')">
                            <span class="material-symbols-outlined text-[11px] sm:text-xs text-blue-400">terminal</span> skills.py
                        </div>
                        <div id="tab-btn-terminal" class="text-gray-400 px-2.5 sm:px-4 py-2 hover:bg-white/5 flex items-center gap-1 sm:gap-1.5 cursor-pointer" onclick="switchEditorTab('terminal')">
                            <span class="material-symbols-outlined text-[11px] sm:text-xs text-accent">terminal</span> interactive.sh
                        </div>
                    </div>

                    <!-- Editor Content Panel -->
                    <div class="p-4 sm:p-6 font-mono text-xs sm:text-sm text-gray-300 min-h-[220px] bg-black/15 overflow-auto leading-relaxed relative" id="editor-content-area">
                        <!-- JSON Editor Tab (Default) -->
                        <div class="space-y-1 select-text" id="tab-json-content">
                            <div><span class="text-pink-500">{</span></div>
                            <div class="pl-4"><span class="text-cyan-400">"nama"</span>: <span class="text-yellow-300">"<?php echo htmlspecialchars($profile['name']); ?>"</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"role"</span>: <span class="text-yellow-300">"<?php echo htmlspecialchars($profile['role']); ?>"</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"status"</span>: <span class="text-yellow-300">"Mahasiswa IT Aktif"</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"keahlian"</span>: <span class="text-pink-500">[</span><span class="text-yellow-300">"Laravel"</span>, <span class="text-yellow-300">"PHP"</span>, <span class="text-yellow-300">"Python"</span>, <span class="text-yellow-300">"Java"</span><span class="text-pink-500">]</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"fokus"</span>: <span class="text-yellow-300">"Sistem Aman, Cepat & Efisien"</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"lokasi"</span>: <span class="text-yellow-300">"Indonesia"</span></div>
                            <div><span class="text-pink-500">}</span></div>
                        </div>
                    </div>

                    <!-- Embedded Interactive Terminal Console Area -->
                    <div class="bg-black/60 border-t border-white/5 p-4 font-mono text-xs">
                        <div class="flex items-center justify-between text-gray-500 pb-2 border-b border-white/5 mb-2.5">
                            <span class="flex items-center gap-1.5 text-accent font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-accent animate-ping"></span> LIVE INTERACTIVE SHELL</span>
                            <span class="text-[10px] text-gray-400 hover:text-white cursor-pointer" onclick="clearConsole()">Hapus Layar [clear]</span>
                        </div>
                        
                        <!-- Terminal Output Stream -->
                        <div class="h-36 overflow-auto space-y-1.5 text-gray-300 pr-1.5" id="terminal-history">
                            <div class="text-gray-400 italic">Selamat datang di Terminal Interaktif <?php echo htmlspecialchars($profile['short_name']); ?>! Ketik perintah dan tekan Enter.</div>
                            <div class="text-yellow-400">Ketik <span class="underline font-bold">help</span> untuk daftar perintah yang tersedia.</div>
                        </div>

                        <!-- Terminal Command Input Line -->
                        <form class="flex items-center gap-2 mt-2 pt-2 border-t border-white/5" onsubmit="executeCommand(event)">
                            <span class="text-primary font-bold"><?php echo htmlspecialchars(strtolower(str_replace(' ', '', $profile['short_name']))); ?>@dev:~$</span>
                            <input type="text" id="terminal-input" autocomplete="off" class="flex-grow bg-transparent outline-none border-none focus:ring-0 text-white font-mono p-0" placeholder="Type a command..." />
                        </form>
                    </div>

                </div>
            </div>
        </section>

        <!-- Stats counter metrics Section -->
        <section class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-28 reveal">
            <!-- Metric 1 -->
            <div class="glass-panel p-3.5 sm:p-6 rounded-2xl border border-white/10 text-center relative group overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-primary/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="font-display font-black text-3xl sm:text-4xl text-white mb-1 group-hover:scale-110 transition-transform duration-300" id="stat-projects">0</div>
                <div class="font-mono text-xs uppercase tracking-widest text-primary font-semibold">Proyek Selesai</div>
            </div>
            <!-- Metric 2 -->
            <div class="glass-panel p-3.5 sm:p-6 rounded-2xl border border-white/10 text-center relative group overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-secondary/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="font-display font-black text-3xl sm:text-4xl text-white mb-1 group-hover:scale-110 transition-transform duration-300">99.9%</div>
                <div class="font-mono text-xs uppercase tracking-widest text-secondary font-semibold">Uptime Keamanan</div>
            </div>
            <!-- Metric 3 -->
            <div class="glass-panel p-3.5 sm:p-6 rounded-2xl border border-white/10 text-center relative group overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-accent/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="font-display font-black text-3xl sm:text-4xl text-white mb-1 group-hover:scale-110 transition-transform duration-300" id="stat-languages">0</div>
                <div class="font-mono text-xs uppercase tracking-widest text-accent font-semibold">Bahasa & Frame</div>
            </div>
            <!-- Metric 4 -->
            <div class="glass-panel p-3.5 sm:p-6 rounded-2xl border border-white/10 text-center relative group overflow-hidden">
                <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-primary/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                <div class="font-display font-black text-3xl sm:text-4xl text-white mb-1 group-hover:scale-110 transition-transform duration-300">100%</div>
                <div class="font-mono text-xs uppercase tracking-widest text-primary font-semibold">Klien Puas</div>
            </div>
        </section>

        <!-- About Section -->
        <section class="mb-28 flex flex-col lg:grid lg:grid-cols-12 gap-12 items-center" id="about">
            
            <!-- Left Side Portrait Frame (Interactive Glass Photo Frame) -->
            <div class="col-span-12 lg:col-span-5 flex justify-center reveal-left">
                <div class="relative group cursor-pointer" onclick="triggerPhotoInteraction()">
                    
                    <!-- Decorative floating orbital rings -->
                    <div class="hidden sm:block absolute -inset-4 rounded-full border border-dashed border-primary/25 animate-[spin_40s_linear_infinite] pointer-events-none"></div>
                    <div class="hidden sm:block absolute -inset-8 rounded-full border border-dotted border-accent/20 animate-[spin_25s_linear_reverse_infinite] pointer-events-none"></div>
                    
                    <!-- Photo Container with double pulsing gradient frames -->
                    <div class="w-64 h-64 sm:w-80 sm:h-80 rounded-full glowing-frame relative overflow-hidden flex items-center justify-center p-1.5 shadow-2xl transition-all duration-700 hover:scale-[1.03] active:scale-[0.98]">
                        <div class="w-full h-full rounded-full bg-[#0d1121] overflow-hidden relative">
                            <!-- Premium Cyberpunk Avatar -->
                            <img src="<?php echo htmlspecialchars($profile['avatar']); ?>" alt="<?php echo htmlspecialchars($profile['name']); ?>" class="w-full h-full object-cover profile-img-straight select-none pointer-events-none" />
                            
                            <!-- Scanner Overlay line -->
                            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-primary to-transparent opacity-0 group-hover:opacity-100 group-hover:animate-[scan_2s_infinite] pointer-events-none shadow-glow-primary"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <style>
                @keyframes scan {
                    0% { top: 0%; }
                    50% { top: 100%; }
                    100% { top: 0%; }
                }
            </style>

            <!-- Right Side About Content & Bio -->
            <div class="col-span-12 lg:col-span-7 space-y-6 reveal-right">
                
                <!-- Section Title Header -->
                <div class="space-y-2">
                    <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary text-3xl bg-primary/10 p-2 rounded-xl">person</span> 
                        About Me
                    </h2>
                    <div class="h-1 w-20 bg-gradient-to-r from-primary to-secondary rounded-full"></div>
                </div>

                <!-- Story description inside beautiful code sheet glass container -->
                <div class="glass-panel p-6 rounded-2xl space-y-4">
                    <p class="font-sans text-gray-300 leading-relaxed text-sm sm:text-base">
                        Sebagai mahasiswa Teknik Informatika yang aktif mengeksekusi proyek digital profesional, saya berdedikasi tinggi mengembangkan perangkat lunak berkualitas. Saya fokus menciptakan ekosistem kode yang <strong class="text-primary font-semibold">aman, terstruktur rapi, dan mudah dirawat</strong> untuk jangka panjang.
                    </p>
                    <p class="font-sans text-gray-300 leading-relaxed text-sm sm:text-base">
                        Saya menggabungkan konsep teori akademis dari studi saya dengan praktik industri modern untuk memecahkan masalah kompleks dan mengotomatiskan proses bisnis digital secara optimal.
                    </p>
                </div>

                <!-- Keahlian Pendidikan Filosofi Interactive Tabs -->
                <div class="glass-panel rounded-2xl overflow-hidden border border-white/10">
                    <div class="flex border-b border-white/5 font-mono text-[11px] sm:text-xs bg-black/15">
                        <button class="flex-1 py-3 px-2 sm:px-4 font-semibold text-primary border-b-2 border-primary bg-[#0d1121]/50 text-center transition-all cursor-pointer" id="btn-tab-edu" onclick="switchAboutTab('edu')">Pendidikan</button>
                        <button class="flex-1 py-3 px-2 sm:px-4 font-semibold text-gray-400 hover:text-white text-center transition-all cursor-pointer" id="btn-tab-philosophy" onclick="switchAboutTab('philosophy')">Filosofi Kerja</button>
                    </div>
                    <div class="p-6 min-h-[120px] text-sm text-gray-300" id="about-tab-content">
                        <!-- Education content (Default) -->
                        <div class="space-y-3">
                            <div class="flex gap-4">
                                <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center flex-shrink-0">
                                    <span class="material-symbols-outlined text-primary text-lg">school</span>
                                </div>
                                <div class="flex-grow">
                                    <h4 class="font-display font-bold text-white text-base">S1 - Teknik Informatika</h4>
                                    <p class="text-xs text-gray-400 font-mono">Mahasiswa Aktif | Fokus pada Software Engineering, Cybersecurity</p>
                                    <p class="text-xs text-violet-400 font-semibold mt-1">IPK Kumulatif yang memuaskan dan aktif dalam riset.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Core Stack Chips Panel -->
                <div class="space-y-3">
                    <h3 class="font-mono text-xs uppercase tracking-widest text-gray-400 font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-xs text-accent">view_cozy</span> Klik Teknologi Inti Untuk Detail
                    </h3>
                    <div class="flex flex-wrap gap-2.5">
                        
                        <div onclick="showSkillDetail('laravel', this)" class="group flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 hover:border-primary/50 text-white font-mono text-xs rounded-xl cursor-pointer transition-all duration-300 hover:scale-[1.03] active:scale-[0.97] hover:shadow-md hover:bg-white/10">
                            <span class="w-2 h-2 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.8)]"></span> Laravel
                            <span class="material-symbols-outlined text-[10px] text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity">info</span>
                        </div>
                        
                        <div onclick="showSkillDetail('php', this)" class="group flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 hover:border-secondary/50 text-white font-mono text-xs rounded-xl cursor-pointer transition-all duration-300 hover:scale-[1.03] active:scale-[0.97] hover:shadow-md hover:bg-white/10">
                            <span class="w-2 h-2 rounded-full bg-blue-500 shadow-[0_0_8px_rgba(59,130,246,0.8)]"></span> PHP
                            <span class="material-symbols-outlined text-[10px] text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity">info</span>
                        </div>

                        <div onclick="showSkillDetail('python', this)" class="group flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 hover:border-yellow-400/50 text-white font-mono text-xs rounded-xl cursor-pointer transition-all duration-300 hover:scale-[1.03] active:scale-[0.97] hover:shadow-md hover:bg-white/10">
                            <span class="w-2 h-2 rounded-full bg-yellow-400 shadow-[0_0_8px_rgba(250,204,21,0.8)]"></span> Python
                            <span class="material-symbols-outlined text-[10px] text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity">info</span>
                        </div>

                        <div onclick="showSkillDetail('java', this)" class="group flex items-center gap-2 px-4 py-2 bg-white/5 border border-white/10 hover:border-orange-500/50 text-white font-mono text-xs rounded-xl cursor-pointer transition-all duration-300 hover:scale-[1.03] active:scale-[0.97] hover:shadow-md hover:bg-white/10">
                            <span class="w-2 h-2 rounded-full bg-orange-500 shadow-[0_0_8px_rgba(249,115,22,0.8)]"></span> Java
                            <span class="material-symbols-outlined text-[10px] text-gray-400 opacity-0 group-hover:opacity-100 transition-opacity">info</span>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        <!-- Skill Depth meters & visual graph section -->
        <section class="mb-28 reveal">
            <div class="glass-panel p-8 rounded-3xl border border-white/10 relative">
                <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-full pointer-events-none"></div>
                
                <h3 class="font-display font-extrabold text-2xl text-white mb-8 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary text-2xl bg-secondary/10 p-2 rounded-xl">monitoring</span> Level Penguasaan Stack & Tools
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Progress meter column 1 -->
                    <div class="space-y-5">
                        <!-- Skill meter 1 -->
                        <div class="space-y-1">
                            <div class="flex justify-between font-mono text-xs text-gray-300">
                                <span>Laravel / PHP Framework</span>
                                <span class="text-primary font-bold">90%</span>
                            </div>
                            <div class="w-full bg-white/5 rounded-full h-2 overflow-hidden border border-white/5">
                                <div class="bg-gradient-to-r from-primary to-secondary h-full rounded-full w-[90%] transition-all duration-1000"></div>
                            </div>
                        </div>

                        <!-- Skill meter 2 -->
                        <div class="space-y-1">
                            <div class="flex justify-between font-mono text-xs text-gray-300">
                                <span>Python Core & Automation</span>
                                <span class="text-secondary font-bold">85%</span>
                            </div>
                            <div class="w-full bg-white/5 rounded-full h-2 overflow-hidden border border-white/5">
                                <div class="bg-gradient-to-r from-secondary to-accent h-full rounded-full w-[85%] transition-all duration-1000"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Progress meter column 2 -->
                    <div class="space-y-5">
                        <!-- Skill meter 3 -->
                        <div class="space-y-1">
                            <div class="flex justify-between font-mono text-xs text-gray-300">
                                <span>Sistem Basis Data (MySQL / SQLite / PostgreSQL)</span>
                                <span class="text-accent font-bold">88%</span>
                            </div>
                            <div class="w-full bg-white/5 rounded-full h-2 overflow-hidden border border-white/5">
                                <div class="bg-gradient-to-r from-accent to-primary h-full rounded-full w-[88%] transition-all duration-1000"></div>
                            </div>
                        </div>

                        <!-- Skill meter 4 -->
                        <div class="space-y-1">
                            <div class="flex justify-between font-mono text-xs text-gray-300">
                                <span>Computer Vision (OpenCV) & API Integrations</span>
                                <span class="text-primary font-bold">80%</span>
                            </div>
                            <div class="w-full bg-white/5 rounded-full h-2 overflow-hidden border border-white/5">
                                <div class="bg-gradient-to-r from-primary to-accent h-full rounded-full w-[80%] transition-all duration-1000"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Projects Section -->
        <section class="mb-28" id="projects">
            
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal">
                <div class="space-y-2">
                    <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary text-3xl bg-primary/10 p-2 rounded-xl">work</span> 
                        Featured Projects
                    </h2>
                    <div class="h-1 w-20 bg-gradient-to-r from-primary to-secondary rounded-full"></div>
                </div>
                
                <!-- Category Filters -->
                <div class="flex gap-1.5 sm:gap-2.5 bg-white/5 border border-white/5 rounded-xl p-1 backdrop-blur-md self-start font-mono text-[10px] sm:text-xs">
                    <button class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg bg-primary text-white font-semibold cursor-pointer shadow-sm transition-all duration-300 filter-btn shadow-glow-primary" onclick="filterProjects('all', this)">Semua</button>
                    <button class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg text-gray-400 hover:text-white font-semibold cursor-pointer transition-all duration-300 filter-btn" onclick="filterProjects('web', this)">Web App</button>
                    <button class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg text-gray-400 hover:text-white font-semibold cursor-pointer transition-all duration-300 filter-btn" onclick="filterProjects('ai', this)">AI & Python</button>
                </div>
            </div>

            <!-- Projects Grid Cards (Dynamically Rendered) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="projects-grid">
                <!-- Injected dynamically via JS -->
            </div>
        </section>

        <!-- Store / Premium Products Section -->
        <section class="mb-28 scroll-mt-24" id="store">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12 reveal">
                <div class="space-y-2">
                    <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary text-3xl bg-primary/10 p-2 rounded-xl">shopping_bag</span> 
                        Premium Store
                    </h2>
                    <div class="h-1 w-20 bg-gradient-to-r from-primary to-secondary rounded-full"></div>
                </div>
                <div class="text-sm font-mono text-gray-400 max-w-md md:text-right">
                    Koleksi source code premium, template siap pakai, dan layanan kustom software bergaransi.
                </div>
            </div>            <!-- Products Grid Cards (Dynamically Rendered) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="products-grid">
                <!-- Injected dynamically via JS -->
            </div>
        </section>v>
        </section>

        <!-- Product Detail Modal Popup Framework -->
        <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="product-detail-modal">
            <div class="flex items-center justify-center min-h-screen px-4 py-8 relative">
                <!-- Modal backdrop blur -->
                <div class="absolute inset-0 bg-black/85 backdrop-blur-md cursor-pointer" onclick="closeProductDetailModal()"></div>
                
                <!-- Modal Box Card Panel -->
                <div class="glass-panel w-full max-w-3xl rounded-3xl overflow-hidden relative z-10 shadow-2xl border border-white/10 scale-95 transition-transform duration-300" id="product-detail-card">
                    <!-- Title Bar -->
                    <div class="bg-black/40 px-6 py-4 flex items-center justify-between border-b border-white/5">
                        <h4 class="font-display font-bold text-white text-lg flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-base">info</span> Detail Produk Premium
                        </h4>
                        <button class="w-8 h-8 rounded-xl bg-white/5 hover:bg-red-500/20 hover:text-red-400 flex items-center justify-center text-gray-400 cursor-pointer transition-colors" onclick="closeProductDetailModal()">
                            <span class="material-symbols-outlined text-base">close</span>
                        </button>
                    </div>

                    <!-- Detail Body Content -->
                    <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-2 gap-6 overflow-y-auto max-h-[75vh]">
                        <!-- Left Column: Image / Preview Display -->
                        <div class="space-y-4">
                            <!-- Product Media Carousel Wrapper Container -->
                            <div id="product-media-carousel-wrapper" class="aspect-video relative rounded-2xl overflow-hidden border border-white/10 bg-black/90 group/carousel shadow-inner">
                                <!-- Injected dynamically via JS -->
                            </div>
                            
                            <!-- Custom Badges Info -->
                            <div class="bg-white/5 border border-white/5 rounded-2xl p-4 space-y-2 text-xs">
                                <h5 class="font-mono text-[9px] text-primary uppercase font-bold tracking-widest">Informasi Penting</h5>
                                <div class="space-y-1.5 font-sans text-gray-300">
                                    <p class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[10px] text-green-400">check</span> File berbentuk ZIP/RAR &amp; Tautan Git</p>
                                    <p class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[10px] text-green-400">check</span> Bebas Hak Cipta untuk Penggunaan Komersial</p>
                                    <p class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[10px] text-green-400">check</span> Support Setup Awal dari Developer</p>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Specs & Features -->
                        <div class="space-y-5 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div>
                                    <span class="text-accent font-mono text-[9px] uppercase font-bold tracking-widest" id="detail-product-category">Laravel Backend</span>
                                    <h3 class="font-display font-extrabold text-xl sm:text-2xl text-white mt-1 leading-snug" id="detail-product-title">
                                        Laravel Premium Boilerplate
                                    </h3>
                                </div>

                                <p class="font-sans text-gray-300 text-xs leading-relaxed" id="detail-product-description">
                                    Boilerplate Laravel terstruktur dengan arsitektur Repository-Service, standar keamanan tinggi, dan integrasi API siap pakai.
                                </p>

                                <!-- What You Get Section -->
                                <div class="space-y-2 pt-2">
                                    <h4 class="font-mono text-[9px] text-gray-400 uppercase font-black tracking-widest">Yang Anda Dapatkan:</h4>
                                    <ul class="space-y-1.5" id="detail-product-deliverables">
                                        <!-- Injected dynamically -->
                                    </ul>
                                </div>
                            </div>

                            <!-- Bottom Action & Price Block -->
                            <div class="pt-4 border-t border-white/5 space-y-4">
                                <div class="flex items-baseline justify-between font-mono">
                                    <span class="text-xs text-gray-400">Harga Spesial:</span>
                                    <div class="flex items-baseline gap-2">
                                        <span class="font-display font-extrabold text-xl text-white" id="detail-product-price">Rp 249.000</span>
                                        <span class="text-xs text-gray-500 line-through" id="detail-product-old-price">Rp 399.000</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <button id="detail-btn-cart" class="py-3 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-xl font-display font-semibold text-xs flex justify-center items-center gap-1.5 transition-all duration-300 cursor-pointer">
                                        Keranjang <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                                    </button>
                                    <button id="detail-btn-buy" class="py-3 bg-gradient-to-r from-primary to-secondary hover:from-accent hover:to-primary text-white rounded-xl font-display font-bold text-xs shadow-glow-primary flex justify-center items-center gap-1.5 transition-all duration-300 cursor-pointer">
                                        Beli Sekarang <span class="material-symbols-outlined text-xs">arrow_forward</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </section>

        <!-- Project Detail Modal Popup Framework -->
        <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="project-detail-modal">
            <div class="flex items-center justify-center min-h-screen px-4 py-12 relative">
                <!-- Modal backdrop blur -->
                <div class="absolute inset-0 bg-black/85 backdrop-blur-md cursor-pointer" onclick="closeProjectModal()"></div>
                
                <!-- Modal Box Card Panel -->
                <div class="glass-panel w-full max-w-2xl rounded-3xl overflow-hidden relative z-10 shadow-2xl border border-white/10 scale-95 transition-transform duration-300" id="modal-panel-card">
                    <!-- Title Bar -->
                    <div class="bg-black/40 px-6 py-4 flex items-center justify-between border-b border-white/5">
                        <h4 class="font-display font-bold text-white text-lg flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-base">architecture</span> Detail Cetak Biru Arsitektur
                        </h4>
                        <button class="w-8 h-8 rounded-xl bg-white/5 hover:bg-red-500/20 hover:text-red-400 flex items-center justify-center text-gray-400 cursor-pointer transition-colors" onclick="closeProjectModal()">
                            <span class="material-symbols-outlined text-base">close</span>
                        </button>
                    </div>

                    <!-- Detail Body Content -->
                    <div class="p-6 md:p-8 space-y-6 overflow-y-auto max-h-[75vh]" id="modal-detail-content">
                        <!-- Dynamic Content Inject Area -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Section -->
        <section class="max-w-2xl mx-auto mb-16 reveal" id="contact">
            <div class="glass-panel p-8 sm:p-10 rounded-3xl border border-white/10 relative overflow-hidden">
                <!-- Ambient glow inside contact card -->
                <div class="absolute -right-12 -bottom-12 w-40 h-40 bg-primary/10 rounded-full filter blur-xl pointer-events-none"></div>
                <div class="absolute -left-12 -top-12 w-40 h-40 bg-accent/10 rounded-full filter blur-xl pointer-events-none"></div>

                <div class="space-y-8 flex flex-col items-center text-center">
                    
                    <!-- Section Title Header -->
                    <div class="space-y-3 flex flex-col items-center">
                        <h2 class="font-display font-extrabold text-3xl text-white flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary text-3xl bg-primary/10 p-2 rounded-xl">mail</span> 
                            Get In Touch
                        </h2>
                        <div class="h-1 w-20 bg-gradient-to-r from-primary to-accent rounded-full"></div>
                    </div>

                    <p class="font-sans text-gray-400 text-sm sm:text-base leading-relaxed max-w-lg">
                        Punya ide proyek, kebutuhan integrasi API, migrasi framework, atau sekadar ingin berdiskusi? Jangan ragu menghubungi saya. Mari kolaborasi menciptakan solusi digital!
                    </p>

                    <!-- Interactive clipboard email card -->
                    <div class="glass-panel p-4 rounded-2xl flex items-center justify-between gap-3 border border-white/5 w-full max-w-md mx-auto relative group cursor-pointer hover:border-accent/40" onclick="copyEmailToClipboard()">
                        <div class="flex items-center gap-3 text-left">
                            <div class="w-10 h-10 rounded-xl bg-accent/10 flex items-center justify-center text-accent">
                                <span class="material-symbols-outlined text-lg">content_copy</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-mono text-[10px] text-gray-400 uppercase tracking-widest font-bold">Salin Alamat Email</span>
                                <span class="font-mono text-sm text-white font-bold group-hover:text-accent transition-colors" id="email-address"><?php echo htmlspecialchars($profile['email']); ?></span>
                            </div>
                        </div>
                        <span class="material-symbols-outlined text-sm text-gray-500 group-hover:translate-x-1 transition-all">chevron_right</span>
                    </div>

                    <!-- Social accounts glowing grid buttons -->
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 font-mono text-[10px] w-full">
                        <a href="https://www.linkedin.com/in/rendika-adji-124815379/" target="_blank" class="glass-panel py-3 rounded-xl text-center text-gray-300 hover:text-primary hover:border-primary/50 flex flex-col items-center justify-center gap-1.5 transition-all">
                            <span class="material-symbols-outlined text-lg text-primary">link</span> LinkedIn
                        </a>
                        <a href="https://github.com/rendikaadji" target="_blank" class="glass-panel py-3 rounded-xl text-center text-gray-300 hover:text-accent hover:border-accent/50 flex flex-col items-center justify-center gap-1.5 transition-all">
                            <span class="material-symbols-outlined text-lg text-accent">code</span> GitHub
                        </a>
                        <a href="https://www.instagram.com/rendikaadji.p/" target="_blank" class="glass-panel py-3 rounded-xl text-center text-gray-300 hover:text-pink-400 hover:border-pink-500/50 flex flex-col items-center justify-center gap-1.5 transition-all">
                            <svg class="w-5 h-5 text-pink-500 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg> Instagram
                        </a>
                        <a href="https://wa.me/6285782890360" target="_blank" class="glass-panel py-3 rounded-xl text-center text-gray-300 hover:text-emerald-400 hover:border-emerald-500/50 flex flex-col items-center justify-center gap-1.5 transition-all">
                            <svg class="w-5 h-5 text-emerald-500 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.456L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.59 1.977 14.113.953 11.487.953c-5.441 0-9.866 4.372-9.87 9.802 0 1.714.463 3.39 1.337 4.888L1.933 22l6.714-1.746c-.958-.387-.958-.387 0 0zM17.13 14.34c-.3-.15-1.77-.875-2.04-.975-.27-.1-.465-.15-.66.15-.195.3-.755.95-.925 1.15-.17.2-.34.225-.64.075-.3-.15-1.265-.465-2.41-1.485-.89-.795-1.49-1.77-1.665-2.07-.17-.3-.02-.46.13-.61.135-.13.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.66-1.59-.9-2.175-.235-.565-.475-.485-.66-.495-.17-.01-.365-.01-.56-.01-.17-.01-.365-.01-.56-.01-.195 0-.515.075-.78.365-.265.29-1.01 1.01-1.01 2.46s1.05 2.855 1.195 3.05c.145.195 2.065 3.15 5.005 4.42.7.3 1.245.48 1.67.615.705.225 1.345.195 1.85.12.565-.085 1.77-.725 2.02-1.39.25-.665.25-1.235.175-1.39-.075-.15-.27-.25-.57-.4z"/></svg> WhatsApp
                        </a>
                        <a href="mailto:<?php echo htmlspecialchars($profile['email']); ?>" class="glass-panel py-3 rounded-xl text-center text-gray-300 hover:text-secondary hover:border-secondary/50 flex flex-col items-center justify-center gap-1.5 transition-all col-span-2 sm:col-span-1">
                            <span class="material-symbols-outlined text-lg text-secondary">alternate_email</span> Email
                        </a>
                    </div>
                    
                </div>
            </div>
        </section>

        <!-- Beautiful Glowing Footer -->
        <footer class="border-t border-white/5 py-8 mt-16 text-center reveal">
            <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="font-mono text-[10px] text-gray-500">
                    &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($profile['name']); ?>. All rights reserved.
                </p>
            </div>
        </footer>

    </main>

    <!-- Interactive Resume Modal Popup Frame -->
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="resume-download-modal">
        <div class="flex items-center justify-center min-h-screen px-4 py-8 relative">
            <div class="absolute inset-0 bg-black/85 backdrop-blur-md cursor-pointer" onclick="closeResumeModal()"></div>
            
            <div class="glass-panel w-full max-w-md rounded-3xl overflow-hidden relative z-10 border border-white/10 shadow-2xl p-6 text-center space-y-6">
                <!-- Modal Close -->
                <div class="flex justify-end">
                    <button class="w-8 h-8 rounded-xl bg-white/5 hover:bg-red-500/20 hover:text-red-400 flex items-center justify-center text-gray-400 cursor-pointer" onclick="closeResumeModal()">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>
                
                <!-- Graphic element -->
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-accent flex items-center justify-center text-white mx-auto shadow-glow-primary">
                    <span class="material-symbols-outlined text-3xl">download_for_offline</span>
                </div>

                <div class="space-y-2">
                    <h4 class="font-display font-bold text-white text-xl">Unduh Curriculum Vitae</h4>
                    <p class="font-sans text-xs text-gray-400 leading-relaxed">
                        Dapatkan detail kualifikasi akademis lengkap, riwayat portofolio proyek berbayar, dan lembar sertifikasi keahlian <?php echo htmlspecialchars($profile['name']); ?>.
                    </p>
                </div>

                <div class="bg-black/35 p-4 rounded-2xl text-left border border-white/5 font-mono text-[10px] space-y-2.5">
                    <div class="flex justify-between border-b border-white/5 pb-1.5"><span class="text-gray-400">Nama Berkas:</span> <span class="text-white font-bold"><?php echo htmlspecialchars($profile['cv_name']); ?></span></div>
                    <div class="flex justify-between border-b border-white/5 pb-1.5"><span class="text-gray-400">Ukuran:</span> <span class="text-white font-bold">1.2 MB</span></div>
                    <div class="flex justify-between"><span class="text-gray-400">Format:</span> <span class="text-white font-bold">PDF Document</span></div>
                </div>

                <div class="flex gap-3">
                    <button class="flex-1 bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 py-3 rounded-xl font-display font-semibold text-xs cursor-pointer" onclick="closeResumeModal()">Batal</button>
                    
                    <a href="<?php echo htmlspecialchars($profile['cv_name']); ?>" download class="flex-1 bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-display font-semibold text-xs cursor-pointer shadow-glow-primary block flex items-center justify-center gap-1.5" onclick="triggerFakeDownload(event)">
                        Unduh PDF <span class="material-symbols-outlined text-xs">arrow_downward</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Shopping Cart Drawer (Right Side Slide-out Panel) -->
    <div class="fixed inset-y-0 right-0 z-50 w-full sm:w-[450px] bg-[#0d1121]/95 backdrop-blur-2xl border-l border-white/10 shadow-2xl flex flex-col justify-between translate-x-full transition-transform duration-500 ease-out" id="cart-drawer">
        <!-- Drawer Header -->
        <div class="bg-black/40 px-6 py-5 flex items-center justify-between border-b border-white/5">
            <h4 class="font-display font-bold text-white text-lg flex items-center gap-2.5">
                <span class="material-symbols-outlined text-primary text-xl">shopping_cart</span> Keranjang Belanja
            </h4>
            <button class="w-9 h-9 rounded-xl bg-white/5 hover:bg-red-500/20 hover:text-red-400 flex items-center justify-center text-gray-400 cursor-pointer transition-colors" onclick="toggleCartDrawer()">
                <span class="material-symbols-outlined text-base">close</span>
            </button>
        </div>

        <!-- Drawer Content (Items List) -->
        <div class="flex-grow p-6 overflow-y-auto space-y-4" id="cart-items-container">
            <!-- Empty state layout (Default) -->
            <div class="h-full flex flex-col justify-center items-center text-center space-y-4 py-12">
                <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center text-gray-500 border border-white/5">
                    <span class="material-symbols-outlined text-3xl">remove_shopping_cart</span>
                </div>
                <div class="space-y-1">
                    <h5 class="font-display font-bold text-white text-sm">Keranjang Anda Kosong</h5>
                    <p class="text-xs text-gray-400 leading-relaxed max-w-[240px]">
                        Jelajahi toko premium kami dan tambahkan source code atau layanan impian Anda di sini!
                    </p>
                </div>
                <button onclick="toggleCartDrawer(); window.location.hash = '#store';" class="px-5 py-2 bg-gradient-to-r from-primary to-secondary text-white rounded-xl text-xs font-semibold shadow-glow-primary">Mulai Belanja</button>
            </div>
        </div>

        <!-- Drawer Footer (Total & Checkout Action) -->
        <div class="bg-black/50 p-6 border-t border-white/5 space-y-4" id="cart-footer">
            <div class="flex justify-between items-center font-mono">
                <span class="text-xs text-gray-400">Total Belanja:</span>
                <span class="text-lg text-white font-extrabold" id="cart-total-price">Rp 0</span>
            </div>
            
            <div class="grid grid-cols-2 gap-3">
                <button onclick="clearCart()" class="py-3 bg-white/5 hover:bg-red-500/10 hover:text-red-400 border border-white/10 hover:border-red-500/20 rounded-xl font-display font-semibold text-xs text-gray-400 cursor-pointer transition-all duration-300">
                    Kosongkan
                </button>
                <button onclick="openCheckoutModal()" class="py-3 bg-gradient-to-r from-primary to-secondary text-white rounded-xl font-display font-bold text-xs shadow-glow-primary cursor-pointer transition-all duration-300 hover:scale-[1.02] flex justify-center items-center gap-1.5" id="checkout-btn">
                    Checkout <span class="material-symbols-outlined text-xs">credit_card</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Premium Checkout & Payment Simulation Modal -->
    <div class="fixed inset-0 z-50 overflow-y-auto hidden" id="checkout-modal">
        <div class="flex items-center justify-center min-h-screen px-4 py-8 relative">
            <div class="absolute inset-0 bg-black/85 backdrop-blur-md cursor-pointer" onclick="closeCheckoutModal()"></div>
            
            <div class="glass-panel w-full max-w-lg rounded-3xl overflow-hidden relative z-10 border border-white/10 shadow-2xl p-6 sm:p-8 space-y-6 transition-all duration-300" id="checkout-modal-card">
                
                <!-- Modal Close -->
                <div class="flex justify-between items-center border-b border-white/5 pb-4">
                    <h4 class="font-display font-bold text-white text-lg flex items-center gap-2" id="checkout-modal-title">
                        <span class="material-symbols-outlined text-primary text-base">shopping_cart_checkout</span> Form Pembelian
                    </h4>
                    <button class="w-8 h-8 rounded-xl bg-white/5 hover:bg-red-500/20 hover:text-red-400 flex items-center justify-center text-gray-400 cursor-pointer" onclick="closeCheckoutModal()">
                        <span class="material-symbols-outlined text-base">close</span>
                    </button>
                </div>

                <!-- Custom SVG Flow Indicator -->
                <div class="flex items-center justify-between text-[10px] font-mono border-b border-white/5 pb-4 max-w-sm mx-auto">
                    <div class="flex items-center gap-1.5" id="step-1-label">
                        <span class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center font-bold text-[9px]">1</span>
                        <span class="text-white font-bold">Data</span>
                    </div>
                    <div class="h-0.5 w-10 bg-white/10" id="step-line-1"></div>
                    <div class="flex items-center gap-1.5 opacity-40" id="step-2-label">
                        <span class="w-5 h-5 rounded-full bg-white/10 text-gray-400 flex items-center justify-center font-bold text-[9px]" id="step-2-badge">2</span>
                        <span class="text-gray-400" id="step-2-text">QRIS</span>
                    </div>
                    <div class="h-0.5 w-10 bg-white/10" id="step-line-2"></div>
                    <div class="flex items-center gap-1.5 opacity-40" id="step-3-label">
                        <span class="w-5 h-5 rounded-full bg-white/10 text-gray-400 flex items-center justify-center font-bold text-[9px]" id="step-3-badge">3</span>
                        <span class="text-gray-400" id="step-3-text">Selesai</span>
                    </div>
                </div>

                <!-- Step 1 Container: Customer Details -->
                <div class="space-y-4" id="checkout-step-1">
                    <form onsubmit="handleCheckoutSubmit(event)" class="space-y-4">
                        <!-- Items Summary -->
                        <div class="bg-black/30 border border-white/5 rounded-2xl p-4 space-y-2">
                            <h5 class="font-mono text-[10px] text-gray-400 uppercase tracking-widest font-bold">Ringkasan Pesanan</h5>
                            <div class="max-h-24 overflow-y-auto space-y-1.5 pr-1" id="checkout-items-summary">
                                <!-- Injected dynamically -->
                            </div>
                            <div class="flex justify-between border-t border-white/5 pt-2 mt-2 font-mono text-xs">
                                <span class="text-gray-400">Total Harga:</span>
                                <span class="text-white font-bold" id="checkout-summary-total">Rp 0</span>
                            </div>
                        </div>

                        <!-- Customer Form Fields -->
                        <div class="space-y-3">
                            <div class="flex flex-col gap-1.5 relative group">
                                <label class="font-mono text-[9px] text-gray-400 uppercase tracking-widest font-bold" for="checkout-name">Nama Lengkap</label>
                                <input required class="w-full bg-black/35 border border-white/10 rounded-xl px-4 py-2.5 text-white text-xs outline-none focus:border-primary/70 transition-all font-sans placeholder-gray-600" id="checkout-name" placeholder="John Doe" type="text"/>
                            </div>

                            <div class="flex flex-col gap-1.5 relative group">
                                <label class="font-mono text-[9px] text-gray-400 uppercase tracking-widest font-bold" for="checkout-phone">Nomor WhatsApp (Aktif)</label>
                                <input required class="w-full bg-black/35 border border-white/10 rounded-xl px-4 py-2.5 text-white text-xs outline-none focus:border-secondary/70 transition-all font-mono placeholder-gray-600" id="checkout-phone" placeholder="085752890360" type="tel"/>
                            </div>

                            <div class="flex flex-col gap-1.5 relative group">
                                <label class="font-mono text-[9px] text-gray-400 uppercase tracking-widest font-bold" for="checkout-notes">Catatan Pembelian (Opsional)</label>
                                <textarea class="w-full bg-black/35 border border-white/10 rounded-xl px-4 py-2 text-white text-xs outline-none focus:border-accent/70 transition-all font-sans placeholder-gray-600 resize-none h-16" id="checkout-notes" placeholder="Catatan tambahan, e.g. email pengiriman..."></textarea>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 pt-2">
                            <button type="button" class="flex-1 bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 py-3 rounded-xl font-display font-semibold text-xs cursor-pointer" onclick="closeCheckoutModal()">Batal</button>
                            <button type="submit" class="flex-1 bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-display font-bold text-xs shadow-glow-primary cursor-pointer flex justify-center items-center gap-1.5">
                                Bayar &amp; Kirim WA <span class="material-symbols-outlined text-xs">send</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Step 2 Container: QRIS Simulated Payment Card -->
                <div class="space-y-6 hidden" id="checkout-step-2">
                    <!-- Elegant Custom QRIS Card Visual -->
                    <div class="w-full max-w-[340px] mx-auto bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden relative text-gray-900 p-5 flex flex-col items-center space-y-4">
                        
                        <!-- Top Banner with QRIS and GPN logo -->
                        <div class="w-full flex justify-between items-center border-b border-gray-100 pb-3">
                            <div class="flex flex-col items-start leading-none">
                                <span class="text-sm font-black tracking-tighter text-blue-900 flex items-center gap-0.5">
                                    <span class="bg-red-500 text-white font-mono px-1 py-0.5 rounded text-[8px] font-bold">QRIS</span>
                                    <span>GPN</span>
                                </span>
                                <span class="text-[6px] text-gray-400 font-mono tracking-widest uppercase">Quick Response Code Indonesian Standard</span>
                            </div>
                            <div class="text-[8px] font-mono text-right text-gray-500 font-semibold">
                                ID: NM-2026-REND
                            </div>
                        </div>

                        <!-- Merchant Name -->
                        <div class="text-center">
                            <h6 class="font-display font-black text-sm text-gray-800 tracking-wide uppercase"><?php echo strtoupper(htmlspecialchars($profile['name'])); ?> STORE</h6>
                            <p class="text-[7px] text-gray-500 font-mono uppercase tracking-widest">Surabaya, Indonesia</p>
                        </div>

                        <!-- Styled Mockup QR Code -->
                        <div class="w-40 h-40 bg-gray-50 border border-gray-200 p-2.5 rounded-xl flex items-center justify-center relative shadow-inner flex-shrink-0 aspect-square">
                            <!-- Premium SVG structured mock QR pattern -->
                            <svg class="w-full h-full text-gray-800 flex-shrink-0 aspect-square" viewBox="0 0 100 100" fill="currentColor" preserveAspectRatio="xMidYMid meet">
                                <!-- Outer corners squares -->
                                <rect x="5" y="5" width="20" height="20" rx="2" fill="none" stroke="currentColor" stroke-width="4"/>
                                <rect x="9" y="9" width="12" height="12" rx="1"/>
                                
                                <rect x="75" y="5" width="20" height="20" rx="2" fill="none" stroke="currentColor" stroke-width="4"/>
                                <rect x="79" y="9" width="12" height="12" rx="1"/>

                                <rect x="5" y="75" width="20" height="20" rx="2" fill="none" stroke="currentColor" stroke-width="4"/>
                                <rect x="9" y="79" width="12" height="12" rx="1"/>
                                
                                <!-- Mock noise grids using patterns -->
                                <rect x="30" y="5" width="6" height="10"/>
                                <rect x="40" y="8" width="10" height="4"/>
                                <rect x="60" y="5" width="8" height="12"/>
                                <rect x="35" y="20" width="12" height="5"/>
                                <rect x="5" y="30" width="8" height="6"/>
                                <rect x="20" y="32" width="15" height="10"/>
                                <rect x="45" y="28" width="20" height="8"/>
                                <rect x="70" y="28" width="6" height="15"/>
                                <rect x="85" y="32" width="10" height="8"/>
                                <rect x="5" y="45" width="18" height="8"/>
                                <rect x="28" y="48" width="22" height="6"/>
                                <rect x="55" y="42" width="12" height="16"/>
                                <rect x="72" y="48" width="10" height="12"/>
                                <rect x="88" y="45" width="7" height="16"/>
                                <rect x="5" y="60" width="10" height="10"/>
                                <rect x="20" y="62" width="16" height="6"/>
                                <rect x="40" y="60" width="10" height="14"/>
                                <rect x="55" y="65" width="20" height="6"/>
                                <rect x="80" y="65" width="15" height="4"/>
                                <rect x="30" y="78" width="12" height="8"/>
                                <rect x="48" y="80" width="8" height="15"/>
                                <rect x="62" y="76" width="6" height="12"/>
                                <rect x="72" y="82" width="14" height="10"/>
                                <rect x="90" y="80" width="5" height="15"/>
                                
                                <!-- Center small branding circle -->
                                <circle cx="50" cy="50" r="10" fill="white" stroke="currentColor" stroke-width="1.5"/>
                                <text x="50" y="52" font-family="Outfit" font-weight="black" font-size="7" fill="currentColor" text-anchor="middle">R</text>
                            </svg>
                            <!-- Mini scanner glowing line animation overlay -->
                            <div class="absolute inset-x-2 h-0.5 bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.8)] animate-[scan_2s_infinite] pointer-events-none"></div>
                        </div>

                        <!-- Amount Display -->
                        <div class="text-center font-mono leading-none border-t border-gray-100 pt-3 w-full">
                            <span class="text-[8px] text-gray-400 uppercase tracking-widest font-semibold block mb-0.5">Jumlah Bayar:</span>
                            <span class="text-base font-black text-gray-800" id="qris-total-price">Rp 0</span>
                        </div>
                    </div>

                    <!-- Payment instructions & countdown timer -->
                    <div class="text-center space-y-4">
                        <div class="space-y-1">
                            <p class="text-xs text-gray-300">Scan QRIS di atas dengan aplikasi E-Wallet atau Bank Anda</p>
                            <p class="text-[10px] text-gray-400 font-mono flex items-center justify-center gap-1.5">
                                <span class="material-symbols-outlined text-xs animate-spin text-accent">schedule</span>
                                Batas waktu pembayaran: <span class="text-accent font-bold" id="qris-countdown">05:00</span>
                            </p>
                        </div>

                        <!-- Simulated actions -->
                        <div class="flex gap-3 max-w-xs mx-auto pt-2">
                            <button onclick="goBackToStep1()" class="flex-1 bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 py-2.5 rounded-xl font-display font-semibold text-xs cursor-pointer">
                                Kembali
                            </button>
                            <button onclick="simulatePaymentSuccess()" class="flex-grow bg-gradient-to-r from-green-500 to-emerald-600 text-white py-2.5 rounded-xl font-display font-bold text-xs shadow-[0_0_15px_rgba(16,185,129,0.3)] hover:scale-[1.02] transition-transform cursor-pointer flex justify-center items-center gap-1">
                                Konfirmasi Bayar <span class="material-symbols-outlined text-xs">check_circle</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 3 Container: Payment Invoice Receipt Success -->
                <div class="space-y-6 hidden" id="checkout-step-3">
                    <div class="text-center space-y-3">
                        <div class="w-14 h-14 rounded-full bg-emerald-500/10 border-2 border-emerald-500 text-emerald-400 flex items-center justify-center mx-auto shadow-[0_0_20px_rgba(16,185,129,0.2)]">
                            <span class="material-symbols-outlined text-3xl animate-bounce">check</span>
                        </div>
                        <div class="space-y-1">
                            <h5 class="font-display font-black text-xl text-white">Pembelian Sukses!</h5>
                            <p class="text-xs text-gray-400">Terima kasih, pembayaran Anda telah diverifikasi oleh sistem.</p>
                        </div>
                    </div>

                    <!-- Digital Invoice Receipt Card -->
                    <div class="bg-black/35 border border-white/5 p-5 rounded-2xl font-mono text-[10px] space-y-3 relative overflow-hidden">
                        <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-emerald-500/5 rounded-full pointer-events-none"></div>
                        
                        <div class="flex justify-between border-b border-dashed border-white/10 pb-2 mb-2">
                            <span class="text-gray-400">NO INVOICE:</span>
                            <span class="text-white font-bold" id="receipt-invoice-id">INV/2026/0518/001</span>
                        </div>
                        
                        <div class="space-y-1.5">
                            <div class="flex justify-between"><span class="text-gray-400">NAMA PEMBELI:</span> <span class="text-white font-semibold" id="receipt-name">John Doe</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">WHATSAPP:</span> <span class="text-white font-semibold" id="receipt-phone">085782890360</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">TANGGAL:</span> <span class="text-white font-semibold" id="receipt-date">18 Mei 2026</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">STATUS ORDER:</span> <span class="text-green-400 font-bold bg-green-500/10 border border-green-500/20 px-2 py-0.5 rounded-full">LUNAS</span></div>
                        </div>

                        <div class="border-t border-dashed border-white/10 pt-2.5 mt-2.5">
                            <span class="text-gray-400 block mb-1">Rincian Pembelian:</span>
                            <div class="space-y-1 text-gray-300" id="receipt-items-list">
                                <!-- Injected dynamically -->
                            </div>
                        </div>

                        <div class="border-t border-white/5 pt-2.5 mt-2.5 flex justify-between font-bold text-xs text-white">
                            <span>TOTAL BAYAR:</span>
                            <span id="receipt-total-price">Rp 0</span>
                        </div>
                        
                        <div class="text-[9px] text-gray-500 leading-snug pt-2 text-center italic border-t border-dashed border-white/10">
                            * Tautan unduhan berkas source code / panduan kustomisasi telah dikirimkan ke nomor WhatsApp Anda secara otomatis.
                        </div>
                    </div>

                    <!-- Action Actions -->
                    <div class="flex gap-3">
                        <button onclick="downloadReceiptFake()" class="flex-1 bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 py-3 rounded-xl font-display font-semibold text-xs cursor-pointer flex justify-center items-center gap-1">
                            Unduh Nota <span class="material-symbols-outlined text-xs">download</span>
                        </button>
                        <button onclick="closeCheckoutModal()" class="flex-1 bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-display font-bold text-xs shadow-glow-primary cursor-pointer">
                            Selesai &amp; Kembali
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Core Toast Notification Slide-in Container -->
    <div class="fixed bottom-6 right-6 flex flex-col gap-3 max-w-sm w-full" id="toast-container">
        <!-- Toast elements inject here via JS -->
    </div>

    <!-- Footer -->
    <footer class="bg-black/50 backdrop-blur-md w-full py-12 border-t border-white/5 relative z-10 font-mono text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-gray-400 text-center md:text-left flex items-center gap-2">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($profile['name']); ?>. Built with precision &amp; 
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-accent"></span>
                </span>
                Passion.
            </div>
            
            <!-- Infinite Premium Sliding Marquee for Social Links -->
            <div class="w-full md:w-auto max-w-xs md:max-w-md overflow-hidden relative [mask-image:_linear-gradient(to_right,transparent_0,_black_15px,_black_calc(100%-15px),transparent_100%)]">
                <div class="animate-marquee whitespace-nowrap py-1">
                    <!-- Original Set -->
                    <a class="text-gray-400 hover:text-primary transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://www.linkedin.com/in/rendika-adji-124815379/" target="_blank">
                        <span class="material-symbols-outlined text-[11px]">link</span> LinkedIn
                    </a>
                    <a class="text-gray-400 hover:text-accent transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://github.com/rendikaadji" target="_blank">
                        <span class="material-symbols-outlined text-[11px]">code</span> GitHub
                    </a>
                    <a class="text-gray-400 hover:text-pink-400 transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://www.instagram.com/rendikaadji.p/" target="_blank">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg> Instagram
                    </a>
                    <a class="text-gray-400 hover:text-emerald-400 transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://wa.me/6285782890360" target="_blank">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.456L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.59 1.977 14.113.953 11.487.953c-5.441 0-9.866 4.372-9.87 9.802 0 1.714.463 3.39 1.337 4.888L1.933 22l6.714-1.746c-.958-.387-.958-.387 0 0zM17.13 14.34c-.3-.15-1.77-.875-2.04-.975-.27-.1-.465-.15-.66.15-.195.3-.755.95-.925 1.15-.17.2-.34.225-.64.075-.3-.15-1.265-.465-2.41-1.485-.89-.795-1.49-1.77-1.665-2.07-.17-.3-.02-.46.13-.61.135-.13.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.66-1.59-.9-2.175-.235-.565-.475-.485-.66-.495-.17-.01-.365-.01-.56-.01-.17-.01-.365-.01-.56-.01-.195 0-.515.075-.78.365-.265.29-1.01 1.01-1.01 2.46s1.05 2.855 1.195 3.05c.145.195 2.065 3.15 5.005 4.42.7.3 1.245.48 1.67.615.705.225 1.345.195 1.85.12.565-.085 1.77-.725 2.02-1.39.25-.665.25-1.235.175-1.39-.075-.15-.27-.25-.57-.4z"/></svg> WhatsApp
                    </a>
                    <a class="text-gray-400 hover:text-secondary transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="mailto:<?php echo htmlspecialchars($profile['email']); ?>">
                        <span class="material-symbols-outlined text-[11px]">mail</span> Email
                    </a>

                    <!-- Duplicated Set for Seamless Looping -->
                    <a class="text-gray-400 hover:text-primary transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://www.linkedin.com/in/rendika-adji-124815379/" target="_blank">
                        <span class="material-symbols-outlined text-[11px]">link</span> LinkedIn
                    </a>
                    <a class="text-gray-400 hover:text-accent transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://github.com/rendikaadji" target="_blank">
                        <span class="material-symbols-outlined text-[11px]">code</span> GitHub
                    </a>
                    <a class="text-gray-400 hover:text-pink-400 transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://www.instagram.com/rendikaadji.p/" target="_blank">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg> Instagram
                    </a>
                    <a class="text-gray-400 hover:text-emerald-400 transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="https://wa.me/6285782890360" target="_blank">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.456L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.59 1.977 14.113.953 11.487.953c-5.441 0-9.866 4.372-9.87 9.802 0 1.714.463 3.39 1.337 4.888L1.933 22l6.714-1.746c-.958-.387-.958-.387 0 0zM17.13 14.34c-.3-.15-1.77-.875-2.04-.975-.27-.1-.465-.15-.66.15-.195.3-.755.95-.925 1.15-.17.2-.34.225-.64.075-.3-.15-1.265-.465-2.41-1.485-.89-.795-1.49-1.77-1.665-2.07-.17-.3-.02-.46.13-.61.135-.13.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.66-1.59-.9-2.175-.235-.565-.475-.485-.66-.495-.17-.01-.365-.01-.56-.01-.17-.01-.365-.01-.56-.01-.195 0-.515.075-.78.365-.265.29-1.01 1.01-1.01 2.46s1.05 2.855 1.195 3.05c.145.195 2.065 3.15 5.005 4.42.7.3 1.245.48 1.67.615.705.225 1.345.195 1.85.12.565-.085 1.77-.725 2.02-1.39.25-.665.25-1.235.175-1.39-.075-.15-.27-.25-.57-.4z"/></svg> WhatsApp
                    </a>
                    <a class="text-gray-400 hover:text-secondary transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="mailto:<?php echo htmlspecialchars($profile['email']); ?>">
                        <span class="material-symbols-outlined text-[11px]">mail</span> Email
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript Interactive Core -->
    <script>
        // Active Theme state (Default: nebula)
        let activeTheme = 'nebula';

        // Theme Shift Custom Variables Map
        const themeConfig = {
            nebula: {
                className: '',
                primary: '#8b5cf6',
                secondary: '#3b82f6',
                accent: '#ec4899',
                glow: 'rgba(139, 92, 246, 0.35)',
                badge: 'Mahasiswa IT Aktif',
                focus: 'Sistem Aman, Cepat & Efisien'
            },
            cyberpunk: {
                className: 'theme-cyberpunk',
                primary: '#00f0ff',
                secondary: '#ff007f',
                accent: '#9d00ff',
                glow: 'rgba(0, 240, 255, 0.35)',
                badge: 'Cybersecurity Enthusiast',
                focus: 'Hacking, Securing & Building APIs'
            },
            emerald: {
                className: 'theme-emerald',
                primary: '#10b981',
                secondary: '#06b6d4',
                accent: '#84cc16',
                glow: 'rgba(16, 185, 129, 0.35)',
                badge: 'Performance Optimizer',
                focus: 'Clean Code, Microservices & Database Integrity'
            },
            lava: {
                className: 'theme-lava',
                primary: '#f97316',
                secondary: '#ef4444',
                accent: '#eab308',
                glow: 'rgba(249, 115, 22, 0.35)',
                badge: 'Full-Stack Creator',
                focus: 'Automated Operations & QRIS Tracking Systems'
            }
        };

        // Theme Switch Action Handler
        function changeTheme(themeName, element) {
            const body = document.body;
            const html = document.documentElement;
            
            // Remove previous theme class names
            Object.values(themeConfig).forEach(t => {
                if (t.className) {
                    body.classList.remove(t.className);
                    html.classList.remove(t.className);
                }
            });

            // Set New Active States
            activeTheme = themeName;
            const current = themeConfig[themeName];
            if (current.className) {
                body.classList.add(current.className);
                html.classList.add(current.className);
            }

            // Update UI selectors
            if (element) {
                document.querySelectorAll('.theme-circle').forEach(c => c.classList.remove('active'));
                element.classList.add('active');
            }

            // Play ambient glow transitions on floating blobs
            document.getElementById('blob-1').style.background = `radial-gradient(circle, ${current.primary} 0%, rgba(0,0,0,0) 70%)`;
            document.getElementById('blob-2').style.background = `radial-gradient(circle, ${current.secondary} 0%, rgba(0,0,0,0) 70%)`;
            document.getElementById('blob-3').style.background = `radial-gradient(circle, ${current.accent} 0%, rgba(0,0,0,0) 70%)`;

            // Update terminal text representation details based on active vibe if active tab is json
            if (activeTab === 'json') {
                updateEditorJsonDetails(current.badge, current.focus);
            }
            
            // Push dynamic toast notice
            showToast(`Tema berganti ke <strong>${themeName.toUpperCase()}</strong>!`, 'palette', 'success');
        }

        // VS Code Mockup Tab switcher
        let activeTab = 'json';
        let tabCycleInterval = null;
        const tabsOrder = ['json', 'skills', 'terminal'];
        let currentTabIndex = 0;
        
        function switchEditorTab(tabName, isAuto = false) {
            if (!isAuto) {
                stopTabCycle();
            }
            activeTab = tabName;
            currentTabIndex = tabsOrder.indexOf(tabName);
            const contentArea = document.getElementById('editor-content-area');
            
            // Get the tab elements
            const tabJson = document.getElementById('tab-btn-json');
            const tabSkills = document.getElementById('tab-btn-skills');
            const tabTerminal = document.getElementById('tab-btn-terminal');
            
            // Reset tab styles
            [tabJson, tabSkills, tabTerminal].forEach(tab => {
                if (tab) {
                    tab.className = "text-gray-400 px-2.5 sm:px-4 py-2 hover:bg-white/5 flex items-center gap-1 sm:gap-1.5 border-r border-white/5 cursor-pointer border-t border-transparent";
                }
            });
            
            // Set active style for selected tab
            const activeTabEl = document.getElementById(`tab-btn-${tabName}`);
            if (activeTabEl) {
                activeTabEl.className = "bg-[#0b0e1b] text-primary px-2.5 sm:px-4 py-2 border-t border-primary flex items-center gap-1 sm:gap-1.5 border-r border-white/5 font-semibold cursor-pointer";
            }
            
            // Apply quick fade transition
            contentArea.style.opacity = '0.3';
            
            setTimeout(() => {
                if (tabName === 'json') {
                    const current = themeConfig[activeTheme];
                    updateEditorJsonDetails(current.badge, current.focus);
                } else if (tabName === 'skills') {
                    contentArea.innerHTML = `
                        <div class="space-y-1 select-text text-green-400">
                            <div><span class="text-purple-400">class</span> <span class="text-blue-400">Developer</span>:</div>
                            <div class="pl-4"><span class="text-purple-400">def</span> <span class="text-blue-300">__init__</span>(<span class="text-orange-400">self</span>):</div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.name = <?php echo json_encode($profile['name']); ?></div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.languages = [<span class="text-yellow-300">"PHP"</span>, <span class="text-yellow-300">"Python"</span>, <span class="text-yellow-300">"Java"</span>]</div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.frameworks = [<span class="text-yellow-300">"Laravel"</span>, <span class="text-yellow-300">"Flask"</span>]</div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.vision_iot = [<span class="text-yellow-300">"OpenCV"</span>, <span class="text-yellow-300">"QRIS"</span>]</div>
                        </div>
                    `;
                } else if (tabName === 'terminal') {
                    contentArea.innerHTML = `
                        <div class="space-y-1 font-mono text-blue-300">
                            <div># interactive.sh - Mini automation tool</div>
                            <div><span class="text-orange-400">export</span> DEV_STATUS=<span class="text-yellow-300">"ready"</span></div>
                            <div><span class="text-orange-400">echo</span> <span class="text-yellow-300">"Loading <?php echo htmlspecialchars($profile['short_name']); ?> shell environment..."</span></div>
                            <div class="text-green-400">System check: 100% SECURE. 0 vulnerabilities.</div>
                            <div class="text-gray-400 mt-2">Ketik perintah pada panel terminal di bawah untuk demo otomatisasi.</div>
                        </div>
                    `;
                }
                contentArea.style.opacity = '1';
            }, 100);
        }

        function startTabCycle() {
            stopTabCycle();
            tabCycleInterval = setInterval(() => {
                currentTabIndex = (currentTabIndex + 1) % tabsOrder.length;
                switchEditorTab(tabsOrder[currentTabIndex], true);
            }, 6000);
        }
        
        function stopTabCycle() {
            if (tabCycleInterval) {
                clearInterval(tabCycleInterval);
                tabCycleInterval = null;
            }
        }

        // Live editor update
        function updateEditorJsonDetails(badge, focus) {
            const contentArea = document.getElementById('editor-content-area');
            contentArea.innerHTML = `
                <div class="space-y-1 select-text">
                    <div><span class="text-pink-500">{</span></div>
                    <div class="pl-4"><span class="text-cyan-400">"nama"</span>: <span class="text-yellow-300">"<?php echo htmlspecialchars($profile['name']); ?>"</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"role"</span>: <span class="text-yellow-300">"<?php echo htmlspecialchars($profile['role']); ?>"</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"status"</span>: <span class="text-yellow-300">"\${badge}"</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"keahlian"</span>: <span class="text-pink-500">[</span><span class="text-yellow-300">"Laravel"</span>, <span class="text-yellow-300">"PHP"</span>, <span class="text-yellow-300">"Python"</span>, <span class="text-yellow-300">"Java"</span><span class="text-pink-500">]</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"fokus"</span>: <span class="text-yellow-300">"\${focus}"</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"lokasi"</span>: <span class="text-yellow-300">"Indonesia"</span></div>
                    <div><span class="text-pink-500">}</span></div>
                </div>
            `;
        }

        // Core Typing Subtitle Animation
        const roles = [
            "Software Engineer",
            "AI Enthusiast & OpenCV Visionary",
            "Web & Mobile Laravel Developer",
            "Sistem Otomasi Aman & Cepat"
        ];
        let roleIndex = 0;
        let charIndex = 0;
        let isDeleting = false;
        let typingSpeed = 100;

        function typeEffect() {
            const currentRole = roles[roleIndex];
            const displayElement = document.getElementById('typing-text');
            
            if (isDeleting) {
                displayElement.textContent = currentRole.substring(0, charIndex - 1);
                charIndex--;
                typingSpeed = 50;
            } else {
                displayElement.textContent = currentRole.substring(0, charIndex + 1);
                charIndex++;
                typingSpeed = 100;
            }

            if (!isDeleting && charIndex === currentRole.length) {
                isDeleting = true;
                typingSpeed = 2000; // Hold role name
            } else if (isDeleting && charIndex === 0) {
                isDeleting = false;
                roleIndex = (roleIndex + 1) % roles.length;
                typingSpeed = 500; // Delay before typing next role
            }

            setTimeout(typeEffect, typingSpeed);
        }

        // Terminal Interactive Shell Commands Handler
        function executeCommand(e) {
            e.preventDefault();
            const input = document.getElementById('terminal-input');
            const command = input.value.trim().toLowerCase();
            if (!command) return;

            const history = document.getElementById('terminal-history');
            
            // Append typed command
            const lineCmd = document.createElement('div');
            lineCmd.className = 'term-line';
            lineCmd.innerHTML = `<span class="text-primary font-bold"><?php echo htmlspecialchars(strtolower(str_replace(' ', '', $profile['short_name']))); ?>@dev:~$</span> <span class="text-white ml-2">${input.value}</span>`;
            history.appendChild(lineCmd);

            // Execute command result
            const lineRes = document.createElement('div');
            lineRes.className = 'pl-4 text-xs';
            
            switch (command) {
                case 'help':
                    lineRes.innerHTML = `
                        <div class="text-yellow-400">Kumpulan Perintah Konsol:</div>
                        <div class="grid grid-cols-2 gap-x-4 max-w-sm mt-1">
                            <div><span class="text-accent font-bold">about</span> - Info biodata developer</div>
                            <div><span class="text-accent font-bold">skills</span> - Rincian teknologi backend</div>
                            <div><span class="text-accent font-bold">projects</span> - Daftar cetak biru proyek</div>
                            <div><span class="text-accent font-bold">contact</span> - Cara kolaborasi aktif</div>
                            <div><span class="text-accent font-bold">clear</span> - Kosongkan panel layar</div>
                        </div>
                    `;
                    break;
                case 'about':
                    lineRes.innerHTML = `<span class="text-gray-300"><?php echo htmlspecialchars($profile['bio']); ?></span>`;
                    break;
                case 'skills':
                    lineRes.innerHTML = `<span class="text-green-400">✓ Laravel Backend (90%)<br>✓ OpenCV Computer Vision (80%)<br>✓ API Integration Microservices (88%)<br>✓ PHP/Python/Java/JavaScript Automation</span>`;
                    break;
                case 'projects':
                    lineRes.innerHTML = `
                        <div class="text-blue-400 font-semibold">Portofolio Unggulan:</div>
                        <div>1. Migrasi PHP ke Laravel [MVC modern &amp; Keamanan Data]</div>
                        <div>2. Sistem Absensi Berbasis QRIS [OpenCV Computer Vision]</div>
                        <div>3. AI-Powered Smart Chatbot API [NLP &amp; FastAPI Stream]</div>
                    `;
                    break;
                case 'contact':
                    lineRes.innerHTML = `<span class="text-accent">Hubungi langsung via Email di <span class="underline"><?php echo htmlspecialchars($profile['email']); ?></span> atau hubungkan jaringan LinkedIn. Form kirim pesan tersedia di bawah!</span>`;
                    break;
                case 'clear':
                    history.innerHTML = '<div class="text-gray-400 italic">Terminal dibersihkan. Silakan ketik perintah baru.</div>';
                    input.value = '';
                    return;
                default:
                    lineRes.innerHTML = `<span class="text-red-400">⚠ Perintah "${command}" tidak dikenali. Ketik <span class="underline font-bold">help</span> untuk panduan.</span>`;
            }

            history.appendChild(lineRes);
            input.value = '';
            
            // Auto scroll console to bottom
            history.scrollTop = history.scrollHeight;
        }

        // Clear Terminal
        function clearConsole() {
            document.getElementById('terminal-history').innerHTML = '<div class="text-gray-400 italic">Terminal dibersihkan. Silakan ketik perintah baru.</div>';
        }

        // About interactive tabs controller
        const aboutTabs = {
            edu: `
                <div class="space-y-3">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-primary text-lg">school</span>
                        </div>
                        <div class="flex-grow">
                            <h4 class="font-display font-bold text-white text-base">S1 - Teknik Informatika</h4>
                            <p class="text-xs text-gray-400 font-mono">Mahasiswa Aktif | Fokus pada Software Engineering & Cyber Security</p>
                            <p class="text-xs text-primary font-semibold mt-1">IPK Kumulatif yang memuaskan dan aktif dalam riset praktis.</p>
                        </div>
                    </div>
                </div>
            `,
            philosophy: `
                <div class="space-y-3">
                    <div class="flex gap-4">
                        <div class="w-10 h-10 rounded-xl bg-accent/10 border border-accent/20 flex items-center justify-center flex-shrink-0">
                            <span class="material-symbols-outlined text-accent text-lg">psychology</span>
                        </div>
                        <div class="flex-grow">
                            <h4 class="font-display font-bold text-white text-base">Prinsip Kerja &amp; Kualitas Kode</h4>
                            <p class="text-xs text-gray-400 font-sans leading-relaxed">
                                "Menulis kode yang berjalan saja tidak cukup. Perangkat lunak harus dirawat dengan baik, aman dari celah eksploitasi, terstruktur modular, serta efisien dalam penggunaan resource memori."
                            </p>
                        </div>
                    </div>
                </div>
            `
        };

        function switchAboutTab(tabName) {
            document.getElementById('about-tab-content').innerHTML = aboutTabs[tabName];
            
            // Adjust highlights
            const eduBtn = document.getElementById('btn-tab-edu');
            const philBtn = document.getElementById('btn-tab-philosophy');
            
            if (tabName === 'edu') {
                eduBtn.className = "flex-1 py-3 px-2 sm:px-4 font-semibold text-primary border-b-2 border-primary bg-[#0d1121]/50 text-center transition-all cursor-pointer";
                philBtn.className = "flex-1 py-3 px-2 sm:px-4 font-semibold text-gray-400 hover:text-white text-center transition-all cursor-pointer";
            } else {
                philBtn.className = "flex-1 py-3 px-2 sm:px-4 font-semibold text-primary border-b-2 border-primary bg-[#0d1121]/50 text-center transition-all cursor-pointer";
                eduBtn.className = "flex-1 py-3 px-2 sm:px-4 font-semibold text-gray-400 hover:text-white text-center transition-all cursor-pointer";
            }
        }

        // Skills details dynamic metrics card
        const skillDetails = {
            laravel: {
                title: 'Laravel MVC Architecture',
                level: '90%',
                description: 'Berpengalaman membangun Web Apps terstruktur dengan Service Providers, Controllers, Repositories Pattern, Middleware, Custom Eloquent Relations, serta Migration Engine.',
                color: 'text-red-500'
            },
            php: {
                title: 'PHP Core Modern',
                level: '90%',
                description: 'Menguasai paradigma OOP (Object Oriented Programming), penanganan exception, optimasi runtime, sanitasi sanitization input, keamanan routing, dan konektivitas database aman PDO.',
                color: 'text-blue-500'
            },
            python: {
                title: 'Python & Vision Automation',
                level: '85%',
                description: 'Automasi skrip pengolahan data, integrasi computer vision OpenCV (QR Code recognition), API microservices menggunakan FastAPI, serta implementasi deep learning fundamental TensorFlow.',
                color: 'text-yellow-400'
            },
            java: {
                title: 'Java Object Paradigm',
                level: '80%',
                description: 'Penguasaan struktur data modular, static typing, penanganan konkurensi thread terstruktur, dan pembuatan aplikasi desktop berbasis Swing maupun Spring MVC fundamental.',
                color: 'text-orange-500'
            }
        };

        function showSkillDetail(tech, element) {
            const data = skillDetails[tech];
            showToast(`
                <div class="space-y-1">
                    <div class="font-bold flex justify-between items-center text-sm ${data.color}">
                        <span>${data.title}</span> <span>${data.level}</span>
                    </div>
                    <div class="text-[11px] text-gray-300 font-sans leading-snug">${data.description}</div>
                </div>
            `, 'analytics', 'info');
        }

        // Featured Projects category filters
        function filterProjects(category, btn) {
            // Update active button highlights
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.className = "px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg text-gray-400 hover:text-white font-semibold cursor-pointer transition-all duration-300 filter-btn";
            });
            btn.className = "px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg bg-primary text-white font-semibold cursor-pointer shadow-sm transition-all duration-300 filter-btn shadow-glow-primary";

            // Grid cards animations
            const cards = document.querySelectorAll('article[data-category]');
            cards.forEach(card => {
                const itemCat = card.getAttribute('data-category');
                if (category === 'all' || itemCat === category) {
                    card.style.display = 'flex';
                    setTimeout(() => card.style.opacity = '1', 50);
                } else {
                    card.style.opacity = '0';
                    setTimeout(() => card.style.display = 'none', 300);
                }
            });
        }

        // projectBlueprints state is dynamically initialized and fetched from LocalStorage in the Store & Admin controllers block below.

        // Global variables for project detail modal carousel
        let currentProjectSlideIndex = 0;
        let projectSlidesLength = 0;

        function switchProjectSlide(direction) {
            const slidesContainer = document.getElementById('project-slides-container');
            if (!slidesContainer) return;
            
            currentProjectSlideIndex += direction;
            if (currentProjectSlideIndex < 0) {
                currentProjectSlideIndex = projectSlidesLength - 1;
            } else if (currentProjectSlideIndex >= projectSlidesLength) {
                currentProjectSlideIndex = 0;
            }
            
            slidesContainer.style.transform = `translateX(-${currentProjectSlideIndex * 100}%)`;
            
            // Update indicator dots active state
            document.querySelectorAll('.carousel-dot').forEach((dot, index) => {
                if (index === currentProjectSlideIndex) {
                    dot.className = "carousel-dot h-1.5 rounded-full transition-all duration-300 bg-primary w-4";
                } else {
                    dot.className = "carousel-dot h-1.5 rounded-full transition-all duration-300 bg-white/30 w-1.5";
                }
            });
        }

        function setProjectSlide(index) {
            const slidesContainer = document.getElementById('project-slides-container');
            if (!slidesContainer) return;
            
            currentProjectSlideIndex = index;
            slidesContainer.style.transform = `translateX(-${currentProjectSlideIndex * 100}%)`;
            
            // Update indicator dots active state
            document.querySelectorAll('.carousel-dot').forEach((dot, idx) => {
                if (idx === currentProjectSlideIndex) {
                    dot.className = "carousel-dot h-1.5 rounded-full transition-all duration-300 bg-primary w-4";
                } else {
                    dot.className = "carousel-dot h-1.5 rounded-full transition-all duration-300 bg-white/30 w-1.5";
                }
            });
        }

        // Open blueprint modal
        function openProjectModal(projectId) {
            const data = projectBlueprints[projectId];
            const content = document.getElementById('modal-detail-content');
            
            // Initialize slide index and length
            currentProjectSlideIndex = 0;
            projectSlidesLength = data.media ? data.media.length : 0;
            
            // Build carousel HTML
            let mediaCarouselHtml = '';
            if (data.media && data.media.length > 0) {
                let slidesHtml = '';
                let dotsHtml = '';
                
                data.media.forEach((path, idx) => {
                    const isVideo = path.endsWith('.mp4') || path.endsWith('.webm') || path.endsWith('.ogg');
                    slidesHtml += `
                        <div class="w-full h-full flex-shrink-0 relative flex items-center justify-center bg-black/85">
                            ${isVideo ? `
                                <video src="${path}" class="w-full h-full object-contain" controls playsinline loop muted autoplay></video>
                            ` : `
                                <img src="${path}" class="w-full h-full object-contain" loading="lazy">
                            `}
                        </div>
                    `;
                    
                    dotsHtml += `
                        <button onclick="setProjectSlide(${idx})" class="carousel-dot h-1.5 rounded-full transition-all duration-300 ${idx === 0 ? 'bg-primary w-4' : 'bg-white/30 w-1.5'}" title="Slide ${idx + 1}"></button>
                    `;
                });
                
                mediaCarouselHtml = `
                    <div class="relative w-full aspect-video rounded-2xl overflow-hidden border border-white/10 bg-black/90 group/carousel mb-6">
                        <!-- Slides Container -->
                        <div id="project-slides-container" class="flex h-full w-full transition-transform duration-500 ease-out" style="transform: translateX(0%);">
                            ${slidesHtml}
                        </div>
                        
                        ${data.media.length > 1 ? `
                            <!-- Prev Arrow -->
                            <button onclick="switchProjectSlide(-1)" class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl bg-black/60 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md border border-white/10 opacity-0 group-hover/carousel:opacity-100 transition-all duration-300 cursor-pointer shadow-lg hover:scale-110 active:scale-95" title="Sebelumnya">
                                <span class="material-symbols-outlined text-sm font-bold">chevron_left</span>
                            </button>
                            
                            <!-- Next Arrow -->
                            <button onclick="switchProjectSlide(1)" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl bg-black/60 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md border border-white/10 opacity-0 group-hover/carousel:opacity-100 transition-all duration-300 cursor-pointer shadow-lg hover:scale-110 active:scale-95" title="Berikutnya">
                                <span class="material-symbols-outlined text-sm font-bold">chevron_right</span>
                            </button>
                            
                            <!-- Indicator Dots -->
                            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-1.5 bg-black/55 px-3 py-1.5 rounded-full border border-white/5 backdrop-blur-sm">
                                ${dotsHtml}
                            </div>
                        ` : ''}
                    </div>
                `;
            } else {
                mediaCarouselHtml = `
                    <div class="h-44 w-full rounded-2xl bg-gradient-to-br from-primary/10 via-secondary/5 to-transparent relative flex items-center justify-center p-6 border border-white/5 overflow-hidden mb-6">
                        <div class="absolute w-28 h-28 rounded-full bg-primary/10 filter blur-xl animate-pulse"></div>
                        <span class="material-symbols-outlined ${data.color} text-6xl relative z-10 animate-bounce">${data.icon}</span>
                    </div>
                `;
            }

            // Build modal specs rows
            let specsRows = '';
            data.specs.forEach(s => {
                specsRows += `
                    <div class="flex justify-between border-b border-white/5 pb-2">
                        <span class="text-xs text-gray-400 font-mono font-medium">${s.k}:</span>
                        <span class="text-xs text-white font-mono font-bold text-right">${s.v}</span>
                    </div>
                `;
            });

            // Inject modal details
            content.innerHTML = `
                ${mediaCarouselHtml}

                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white ${data.glow}">
                        <span class="material-symbols-outlined text-3xl">${data.icon}</span>
                    </div>
                    <div>
                        <span class="font-mono text-xs text-accent font-bold uppercase tracking-wider">${data.tag}</span>
                        <h5 class="font-display font-black text-2xl text-white">${data.title}</h5>
                    </div>
                </div>

                <p class="font-sans text-gray-300 text-sm sm:text-base leading-relaxed pt-2">
                    ${data.desc}
                </p>

                <div class="space-y-3 pt-4 border-t border-white/5">
                    <h6 class="font-mono text-[10px] uppercase text-gray-400 tracking-wider font-bold">Spesifikasi Cetak Biru Sistem:</h6>
                    <div class="space-y-2 bg-black/35 p-4 rounded-2xl border border-white/5">
                        ${specsRows}
                    </div>
                </div>

                <div class="space-y-2.5 pt-4 border-t border-white/5">
                    <h6 class="font-mono text-[10px] uppercase text-gray-400 tracking-wider font-bold">Alur Pipa Data (Flow Diagram):</h6>
                    <div class="bg-black/45 p-4 rounded-xl border border-white/5 text-center font-mono text-[10px] text-primary tracking-wide leading-snug">
                        ${data.flow}
                    </div>
                </div>

                <div class="flex gap-4 pt-6">
                    <button class="flex-grow bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-display font-bold text-xs shadow-md ${data.glow} cursor-pointer transition-all hover:scale-[1.02] flex justify-center items-center gap-2">
                        Simulasi Sistem <span class="material-symbols-outlined text-xs">play_arrow</span>
                    </button>
                    <button class="px-5 bg-white/5 hover:bg-white/10 text-gray-300 border border-white/10 py-3 rounded-xl font-display font-semibold text-xs cursor-pointer transition-all" onclick="closeProjectModal()">Tutup</button>
                </div>
            `;

            // Display Modal
            const modal = document.getElementById('project-detail-modal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('modal-panel-card').classList.remove('scale-95');
                document.getElementById('modal-panel-card').classList.add('scale-100');
            }, 50);
        }

        // Close project modal
        function closeProjectModal() {
            document.getElementById('modal-panel-card').classList.remove('scale-100');
            document.getElementById('modal-panel-card').classList.add('scale-95');
            setTimeout(() => {
                document.getElementById('project-detail-modal').classList.add('hidden');
            }, 250);
        }

        // Photo pulse radar interaction
        function triggerPhotoInteraction() {
            const scanner = document.querySelector('#about .profile-img-straight').nextElementSibling;
            if (scanner) {
                scanner.style.opacity = '1';
                scanner.style.animation = 'scan 1.5s ease-in-out 2';
                setTimeout(() => {
                    scanner.style.opacity = '';
                    scanner.style.animation = '';
                }, 3000);
            }
        }

        // Resume modal
        function openResumeModal() {
            const modal = document.getElementById('resume-download-modal');
            modal.classList.remove('hidden');
        }

        function closeResumeModal() {
            document.getElementById('resume-download-modal').classList.add('hidden');
        }

        function triggerFakeDownload(e) {
            const href = e.currentTarget.getAttribute('href');
            if (href === '#' || !href || href.indexOf('.') === -1) {
                e.preventDefault();
            }
            showToast("Memulai pengunduhan <strong><?php echo htmlspecialchars(basename($profile['cv_name'])); ?></strong>...", "downloading", "success");
            closeResumeModal();
            
            setTimeout(() => {
                showToast("Pengunduhan Curriculum Vitae SELESAI!", "check_circle", "success");
            }, 2500);
        }

        // Copy Email to Clipboard Action
        function copyEmailToClipboard() {
            const email = <?php echo json_encode($profile['email']); ?>;
            navigator.clipboard.writeText(email).then(() => {
                showToast("Alamat email <strong><?php echo htmlspecialchars($profile['email']); ?></strong> disalin ke clipboard!", "content_copy", "success");
            }).catch(err => {
                showToast("Gagal menyalin email ke clipboard.", "error", "error");
            });
        }

        // Form submit integration with sending animations
        function handleFormSubmission(e) {
            e.preventDefault();
            const form = document.getElementById('contact-form-main');
            const submitBtn = document.getElementById('form-submit-btn');
            const submitText = document.getElementById('submit-text-span');

            // Set sending animation state
            submitBtn.disabled = true;
            submitText.innerHTML = `Mengirim Pesan... <span class="material-symbols-outlined text-sm animate-spin">autorenew</span>`;

            setTimeout(() => {
                // Success trigger
                showToast("Pesan Berhasil Terkirim! <?php echo htmlspecialchars($profile['short_name']); ?> akan segera membalas email Anda.", "done_all", "success");
                form.reset();
                submitBtn.disabled = false;
                submitText.innerHTML = `Kirim Pesan <span class="material-symbols-outlined text-sm font-bold animate-pulse">send</span>`;
            }, 2200);
        }

        // High-fidelity Toast Notification system
        function showToast(message, icon, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            let accentBg = 'border-primary bg-[#0d1121]';
            let iconColor = 'text-primary';
            if (type === 'error') {
                accentBg = 'border-red-500 bg-red-950/20';
                iconColor = 'text-red-400';
            } else if (type === 'info') {
                accentBg = 'border-secondary bg-[#0a1526]';
                iconColor = 'text-secondary';
            }

            toast.className = `glass-panel px-4 py-3 rounded-2xl border-l-4 ${accentBg} flex items-center justify-between gap-3 shadow-xl transform translate-y-6 opacity-0 transition-all duration-500`;
            toast.innerHTML = `
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined ${iconColor} text-lg flex-shrink-0 animate-pulse">${icon}</span>
                    <span class="text-xs text-gray-200 font-sans font-medium leading-normal">${message}</span>
                </div>
                <button class="text-gray-500 hover:text-white flex-shrink-0 cursor-pointer" onclick="this.parentElement.remove()">
                    <span class="material-symbols-outlined text-xs">close</span>
                </button>
            `;

            container.appendChild(toast);
            
            // Slide in animation
            setTimeout(() => {
                toast.classList.remove('translate-y-6', 'opacity-0');
            }, 50);

            // Auto dismiss toast
            setTimeout(() => {
                toast.classList.add('translate-y-6', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 2500);
        }

        // Mobile Nav Panel Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu-panel');
            const icon = document.getElementById('mobile-menu-icon');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                icon.textContent = 'close';
            } else {
                menu.classList.add('hidden');
                icon.textContent = 'menu';
            }
        }

        // Canvas Particle Mesh System
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        let width = canvas.width = window.innerWidth;
        let height = canvas.height = window.innerHeight;
        const particles = [];
        const maxParticles = 65;

        // Track cursor coordinates
        let mouse = { x: null, y: null };
        window.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX + window.scrollX;
            mouse.y = e.clientY + window.scrollY;
        });

        // Handle page resize
        window.addEventListener('resize', () => {
            width = canvas.width = window.innerWidth;
            height = canvas.height = document.documentElement.scrollHeight;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * width;
                this.y = Math.random() * height;
                this.size = Math.random() * 1.5 + 0.5;
                this.vx = Math.random() * 0.4 - 0.2;
                this.vy = Math.random() * 0.4 - 0.2;
            }
            update() {
                this.x += this.vx;
                this.y += this.vy;

                // Loop borders
                if (this.x < 0) this.x = width;
                if (this.x > width) this.x = 0;
                if (this.y < 0) this.y = height;
                if (this.y > height) this.y = 0;
            }
            draw() {
                ctx.fillStyle = activeTheme === 'nebula' ? 'rgba(139, 92, 246, 0.45)' : 
                                activeTheme === 'cyberpunk' ? 'rgba(0, 240, 255, 0.45)' :
                                activeTheme === 'emerald' ? 'rgba(16, 185, 129, 0.45)' : 'rgba(249, 115, 22, 0.45)';
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function initParticles() {
            // Adjust canvas height to fully match scroll height
            canvas.height = document.documentElement.scrollHeight;
            height = canvas.height;

            for (let i = 0; i < maxParticles; i++) {
                particles.push(new Particle());
            }
        }

        function drawParticles() {
            ctx.clearRect(0, 0, width, height);
            
            // Render grid lines dynamically or link particles
            particles.forEach((p, idx) => {
                p.update();
                p.draw();

                // Draw lines between proximate particles
                for (let j = idx + 1; j < particles.length; j++) {
                    const p2 = particles[j];
                    const dx = p.x - p2.x;
                    const dy = p.y - p2.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < 100) {
                        ctx.strokeStyle = activeTheme === 'nebula' ? `rgba(139, 92, 246, ${0.15 - dist / 1000})` : 
                                          activeTheme === 'cyberpunk' ? `rgba(0, 240, 255, ${0.15 - dist / 1000})` :
                                          activeTheme === 'emerald' ? `rgba(16, 185, 129, ${0.15 - dist / 1000})` : `rgba(249, 115, 22, ${0.15 - dist / 1000})`;
                        ctx.lineWidth = 0.5;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(p2.x, p2.y);
                        ctx.stroke();
                    }
                }
            });

            requestAnimationFrame(drawParticles);
        }

        // Stats Counters animations
        function animateStats() {
            const startValProj = 0;
            const endValProj = 18;
            const duration = 2500;
            const statProjEl = document.getElementById('stat-projects');
            const statLangEl = document.getElementById('stat-languages');
            
            let startTime = null;

            function step(timestamp) {
                if (!startTime) startTime = timestamp;
                const progress = timestamp - startTime;
                const percent = Math.min(progress / duration, 1);
                
                statProjEl.textContent = Math.floor(percent * (endValProj - startValProj) + startValProj) + "+";
                statLangEl.textContent = Math.floor(percent * (8 - 0) + 0) + "+";

                if (percent < 1) {
                    requestAnimationFrame(step);
                }
            }
            requestAnimationFrame(step);
        }

        // Scroll reveal controller using IntersectionObserver
        const observerOptions = {
            threshold: 0.12,
            rootMargin: "0px 0px -50px 0px"
        };

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Update both Desktop & Mobile Navigation highlights dynamically
        function updateActiveNav(sectionId) {
            // Update Desktop links
            document.querySelectorAll('.nav-link-btn').forEach(btn => {
                const section = btn.getAttribute('data-section');
                if (section === sectionId) {
                    btn.className = "text-sm font-semibold px-4 py-2 rounded-full text-white bg-primary/20 border border-primary/20 shadow-sm transition-all duration-300 nav-link-btn";
                } else {
                    btn.className = "text-sm font-semibold px-4 py-2 rounded-full text-gray-400 hover:text-white transition-all duration-300 nav-link-btn";
                }
            });

            // Update Mobile links
            document.querySelectorAll('.mobile-nav-link').forEach(btn => {
                const section = btn.getAttribute('data-section');
                if (section === sectionId) {
                    btn.classList.add('text-primary');
                    btn.classList.remove('text-gray-300');
                } else {
                    btn.classList.remove('text-primary');
                    btn.classList.add('text-gray-300');
                }
            });
        }

        // ============================================
        // STATE STORAGE & RENDERING MODULES
        // ============================================
        
        // Dynamic products and projects parsed directly from our secure PHP PDO connection
        let storeProducts = <?php echo json_encode($storeProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        let projectBlueprints = <?php echo json_encode($projectBlueprints, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

        // Expose observer globally
        window.revealObserver = revealObserver;

        // Render Premium Store Catalog Cards
        function renderStoreProducts() {
            const grid = document.getElementById('products-grid');
            if (!grid) return;
            
            let html = '';
            Object.values(storeProducts).forEach(product => {
                let glowClass = 'hover:shadow-glow-primary border-white/10';
                if (product.color.includes('secondary')) {
                    glowClass = 'hover:shadow-glow-secondary border-white/10';
                } else if (product.color.includes('accent')) {
                    glowClass = 'hover:shadow-glow-accent border-white/10';
                }

                let badgeGradient = 'from-violet-600 to-accent shadow-glow-accent';
                if (product.badge.toLowerCase().includes('new')) {
                    badgeGradient = 'from-cyan-500 to-blue-600 shadow-glow-secondary';
                } else if (product.badge.toLowerCase().includes('recommend')) {
                    badgeGradient = 'from-pink-500 to-purple-600 shadow-glow-accent';
                } else if (product.badge.toLowerCase().includes('limit')) {
                    badgeGradient = 'from-orange-500 to-amber-500 shadow-glow-primary';
                }

                html += `
                    <article class="glass-panel rounded-2xl overflow-hidden flex flex-col h-full group reveal transition-all duration-500 ${glowClass} relative">
                        <span class="absolute top-4 right-4 bg-gradient-to-r ${badgeGradient} text-white font-mono text-[9px] uppercase font-black tracking-widest px-2.5 py-1 rounded-lg z-10">${product.badge}</span>
                        
                        <div onclick="openProductDetailModal('${product.id}')" class="h-44 bg-gradient-to-br from-primary/10 via-secondary/5 to-transparent relative flex items-center justify-center p-6 border-b border-white/5 overflow-hidden cursor-pointer group/header">
                            <div class="absolute w-20 h-20 rounded-full bg-primary/15 filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                            <span class="material-symbols-outlined ${product.color} text-5xl relative z-10 transition-transform duration-500 group-hover/header:scale-110 group-hover/header:opacity-10 transition-all duration-300">${product.icon}</span>
                            <div class="absolute inset-0 bg-black/60 flex flex-col items-center justify-center opacity-0 group-hover/header:opacity-100 transition-opacity duration-300 z-20 space-y-1">
                                <span class="material-symbols-outlined text-white text-2xl">visibility</span>
                                <span class="text-[9px] font-mono text-gray-300 uppercase tracking-wider font-bold">Lihat Detail</span>
                            </div>
                        </div>

                        <div class="p-5 flex-grow flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <span class="text-accent font-mono text-[10px] uppercase font-bold tracking-widest">${product.category}</span>
                                <h3 onclick="openProductDetailModal('${product.id}')" class="font-display font-bold text-lg text-white hover:${product.color} transition-colors cursor-pointer leading-snug line-clamp-1">
                                    ${product.name}
                                </h3>
                                <p class="font-sans text-gray-400 text-xs leading-relaxed line-clamp-3">
                                    ${product.description}
                                </p>
                            </div>

                            <div class="space-y-3.5 pt-4 border-t border-white/5">
                                <div class="flex items-baseline gap-2">
                                    <span class="font-display font-extrabold text-lg text-white">${formatRupiah(product.price)}</span>
                                    ${product.oldPrice ? `<span class="font-mono text-xs text-gray-500 line-through">${formatRupiah(product.oldPrice)}</span>` : ''}
                                </div>

                                <div class="flex flex-col gap-2">
                                    <button onclick="openProductDetailModal('${product.id}')" class="w-full bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white border border-white/10 font-display font-semibold text-xs py-2 rounded-xl transition-all duration-300 cursor-pointer flex justify-center items-center gap-1.5 hover:scale-[1.01]" title="Lihat Detail Produk, Spesifikasi & Media">
                                        <span class="material-symbols-outlined text-xs">info</span> Detail Produk
                                    </button>
                                    <div class="flex gap-2">
                                        <button onclick="buyNow('${product.id}')" class="flex-grow bg-gradient-to-r from-primary to-secondary hover:from-accent hover:to-primary text-white font-display font-bold text-xs py-2 rounded-xl transition-all duration-300 hover:scale-[1.03] active:scale-[0.98] shadow-glow-primary cursor-pointer flex justify-center items-center gap-1">
                                            Beli <span class="material-symbols-outlined text-xs">arrow_forward</span>
                                        </button>
                                        <button onclick="addToCart('${product.id}')" class="px-3 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-xl transition-all duration-300 cursor-pointer flex items-center justify-center" title="Tambah ke Keranjang">
                                            <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>
                `;
            });
            grid.innerHTML = html;

            if (window.revealObserver) {
                grid.querySelectorAll('.reveal').forEach(el => window.revealObserver.observe(el));
            }
        }

        // Render Featured Projects Cards
        function renderFeaturedProjects() {
            const grid = document.getElementById('projects-grid');
            if (!grid) return;
            
            let html = '';
            Object.keys(projectBlueprints).forEach(id => {
                const proj = projectBlueprints[id];
                
                let glowClass = 'hover:shadow-glow-primary';
                let hoverBg = 'primary';
                let bgGrad = 'from-primary/20 via-secondary/15 to-transparent';
                let glowBlob = 'bg-primary/20';
                let rotateClass = 'group-hover:rotate-6';
                
                if (proj.color.includes('secondary')) {
                    glowClass = 'hover:shadow-glow-secondary';
                    hoverBg = 'secondary';
                    bgGrad = 'from-secondary/20 via-accent/15 to-transparent';
                    glowBlob = 'bg-secondary/20';
                    rotateClass = 'group-hover:-rotate-6';
                } else if (proj.color.includes('accent')) {
                    glowClass = 'hover:shadow-glow-accent';
                    hoverBg = 'accent';
                    bgGrad = 'from-accent/20 via-primary/15 to-transparent';
                    glowBlob = 'bg-accent/20';
                    rotateClass = 'group-hover:rotate-12';
                }

                let techChipsHtml = '';
                if (Array.isArray(proj.tech)) {
                    proj.tech.forEach(t => {
                        techChipsHtml += `<span class="px-2.5 py-1 bg-white/5 border border-white/5 text-gray-300 font-mono text-[10px] rounded-lg">${t}</span>`;
                    });
                } else if (typeof proj.tech === 'string') {
                    proj.tech.split(',').forEach(t => {
                        techChipsHtml += `<span class="px-2.5 py-1 bg-white/5 border border-white/5 text-gray-300 font-mono text-[10px] rounded-lg">${t.trim()}</span>`;
                    });
                }

                let statusBadgeClass = 'bg-green-500/10 border border-green-500/30 text-green-400';
                let dotClass = 'bg-green-500 animate-ping';
                let statusLabel = 'Live & Secure';
                
                if (proj.badge) {
                    statusLabel = proj.badge;
                    if (proj.badge.toLowerCase().includes('open')) {
                        statusBadgeClass = 'bg-blue-500/10 border border-blue-500/30 text-blue-400';
                        dotClass = 'bg-blue-400';
                    } else if (proj.badge.toLowerCase().includes('fast')) {
                        statusBadgeClass = 'bg-purple-500/10 border border-purple-500/30 text-purple-400';
                        dotClass = 'bg-purple-500';
                    }
                }

                html += `
                    <article class="glass-panel rounded-2xl overflow-hidden flex flex-col h-full group reveal transition-all duration-500 ${glowClass} border-white/10" data-category="${proj.categoryTag || 'web'}">
                        <div class="h-48 bg-gradient-to-br ${bgGrad} relative flex items-center justify-center p-6 border-b border-white/5 overflow-hidden">
                            <div class="absolute w-28 h-28 rounded-full ${glowBlob} filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                            <span class="material-symbols-outlined ${proj.color} text-6xl relative z-10 transition-transform duration-500 group-hover:scale-110 ${rotateClass}">${proj.icon}</span>
                            
                            <span class="absolute top-4 left-4 ${statusBadgeClass} font-mono text-[9px] uppercase font-bold tracking-widest px-2 py-0.5 rounded-full flex items-center gap-1">
                                <span class="w-1 h-1 rounded-full ${dotClass}"></span> ${statusLabel}
                            </span>
                        </div>

                        <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <span class="text-accent font-mono text-xs uppercase font-bold tracking-widest">${proj.tag}</span>
                                <h3 class="font-display font-bold text-xl text-white group-hover:${proj.color} transition-colors cursor-pointer line-clamp-1" onclick="openProjectModal('${id}')">
                                    ${proj.title}
                                </h3>
                                <p class="font-sans text-gray-400 text-sm leading-relaxed line-clamp-3">
                                    ${proj.desc}
                                </p>
                            </div>

                            <div class="space-y-4 pt-4 border-t border-white/5">
                                <div class="flex flex-wrap gap-2">
                                    ${techChipsHtml}
                                </div>

                                <button onclick="openProjectModal('${id}')" class="w-full flex items-center justify-center gap-2 bg-white/5 hover:bg-${hoverBg} text-white border border-white/10 group-hover:border-${hoverBg}/30 font-display font-semibold text-xs py-2.5 rounded-xl cursor-pointer transition-all duration-300">
                                    Detail Arsitektur <span class="material-symbols-outlined text-sm group-hover:translate-x-1 transition-transform">open_in_new</span>
                                </button>
                            </div>
                        </div>
                    </article>
                `;
            });
            grid.innerHTML = html;

            if (window.revealObserver) {
                grid.querySelectorAll('.reveal').forEach(el => window.revealObserver.observe(el));
            }
        }




        // Global variables for product detail modal carousel
        let currentProductSlideIndex = 0;
        let productSlidesLength = 0;

        function switchProductSlide(direction) {
            const slidesContainer = document.getElementById('product-slides-container');
            if (!slidesContainer) return;
            
            currentProductSlideIndex += direction;
            if (currentProductSlideIndex < 0) {
                currentProductSlideIndex = productSlidesLength - 1;
            } else if (currentProductSlideIndex >= productSlidesLength) {
                currentProductSlideIndex = 0;
            }
            
            slidesContainer.style.transform = `translateX(-${currentProductSlideIndex * 100}%)`;
            
            // Update indicator dots active state
            document.querySelectorAll('.product-carousel-dot').forEach((dot, index) => {
                if (index === currentProductSlideIndex) {
                    dot.className = "product-carousel-dot h-1.5 rounded-full transition-all duration-300 bg-primary w-4";
                } else {
                    dot.className = "product-carousel-dot h-1.5 rounded-full transition-all duration-300 bg-white/30 w-1.5";
                }
            });
        }

        function setProductSlide(index) {
            const slidesContainer = document.getElementById('product-slides-container');
            if (!slidesContainer) return;
            
            currentProductSlideIndex = index;
            slidesContainer.style.transform = `translateX(-${currentProductSlideIndex * 100}%)`;
            
            // Update indicator dots active state
            document.querySelectorAll('.product-carousel-dot').forEach((dot, idx) => {
                if (idx === currentProductSlideIndex) {
                    dot.className = "product-carousel-dot h-1.5 rounded-full transition-all duration-300 bg-primary w-4";
                } else {
                    dot.className = "product-carousel-dot h-1.5 rounded-full transition-all duration-300 bg-white/30 w-1.5";
                }
            });
        }

        // Open Product Detail Modal
        function openProductDetailModal(productId) {
            const product = storeProducts[productId];
            if (!product) return;

            // Set Title, Category, Description
            document.getElementById('detail-product-title').textContent = product.name;
            document.getElementById('detail-product-category').textContent = product.category;
            document.getElementById('detail-product-description').textContent = product.description;
            
            // Set Prices
            document.getElementById('detail-product-price').textContent = formatRupiah(product.price);
            document.getElementById('detail-product-old-price').textContent = formatRupiah(product.oldPrice);

            // Global variables for product detail modal carousel
            currentProductSlideIndex = 0;
            productSlidesLength = product.media ? product.media.length : 0;
            
            // Build carousel HTML
            let mediaCarouselHtml = '';
            if (product.media && product.media.length > 0) {
                let slidesHtml = '';
                let dotsHtml = '';
                
                product.media.forEach((path, idx) => {
                    const isVideo = path.endsWith('.mp4') || path.endsWith('.webm') || path.endsWith('.ogg');
                    slidesHtml += `
                        <div class="w-full h-full flex-shrink-0 relative flex items-center justify-center bg-black/85">
                            ${isVideo ? `
                                <video src="${path}" class="w-full h-full object-contain" controls playsinline loop muted autoplay></video>
                            ` : `
                                <img src="${path}" class="w-full h-full object-contain" loading="lazy">
                            `}
                        </div>
                    `;
                    
                    dotsHtml += `
                        <button onclick="setProductSlide(${idx})" class="product-carousel-dot h-1.5 rounded-full transition-all duration-300 ${idx === 0 ? 'bg-primary w-4' : 'bg-white/30 w-1.5'}" title="Slide ${idx + 1}"></button>
                    `;
                });
                
                mediaCarouselHtml = `
                    <!-- Slides Container -->
                    <div id="product-slides-container" class="flex h-full w-full transition-transform duration-500 ease-out" style="transform: translateX(0%);">
                        ${slidesHtml}
                    </div>
                    
                    ${product.media.length > 1 ? `
                        <!-- Prev Arrow -->
                        <button onclick="switchProductSlide(-1)" class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl bg-black/60 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md border border-white/10 opacity-0 group-hover/carousel:opacity-100 transition-all duration-300 cursor-pointer shadow-lg hover:scale-110 active:scale-95 z-20" title="Sebelumnya">
                            <span class="material-symbols-outlined text-sm font-bold">chevron_left</span>
                        </button>
                        
                        <!-- Next Arrow -->
                        <button onclick="switchProductSlide(1)" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 rounded-xl bg-black/60 hover:bg-black/80 text-white flex items-center justify-center backdrop-blur-md border border-white/10 opacity-0 group-hover/carousel:opacity-100 transition-all duration-300 cursor-pointer shadow-lg hover:scale-110 active:scale-95 z-20" title="Berikutnya">
                            <span class="material-symbols-outlined text-sm font-bold">chevron_right</span>
                        </button>
                        
                        <!-- Indicator Dots -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-1.5 bg-black/55 px-3 py-1.5 rounded-full border border-white/5 backdrop-blur-sm z-20">
                            ${dotsHtml}
                        </div>
                    ` : ''}
                `;
            } else {
                mediaCarouselHtml = `
                    <div class="h-full w-full bg-black/45 flex flex-col justify-center items-center text-gray-400 p-6 text-center select-none">
                        <div class="w-14 h-14 rounded-2xl bg-white/5 flex items-center justify-center text-primary mb-3 border border-white/5 shadow-inner">
                            <span class="material-symbols-outlined text-3xl">${product.icon}</span>
                        </div>
                        <span class="text-xs font-display font-bold text-white mb-1">Pratinjau Tangkapan Layar</span>
                        <span class="text-[10px] font-mono text-gray-500 max-w-[200px] leading-relaxed">Belum ada gambar/video untuk produk ini.</span>
                    </div>
                `;
            }

            document.getElementById('product-media-carousel-wrapper').innerHTML = mediaCarouselHtml;

            // Populate Deliverables list
            const listEl = document.getElementById('detail-product-deliverables');
            let listHtml = '';
            product.deliverables.forEach(item => {
                listHtml += `
                    <li class="flex items-start gap-2 text-xs text-gray-300">
                        <span class="material-symbols-outlined text-[14px] text-primary flex-shrink-0 mt-0.5 shadow-glow-primary">verified</span>
                        <span>${item}</span>
                    </li>
                `;
            });
            listEl.innerHTML = listHtml;

            // Setup buttons click triggers
            document.getElementById('detail-btn-cart').onclick = () => {
                addToCart(product.id);
            };
            document.getElementById('detail-btn-buy').onclick = () => {
                buyNow(product.id);
                closeProductDetailModal();
            };

            // Open Modal
            const modal = document.getElementById('product-detail-modal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('product-detail-card').classList.remove('scale-95');
                document.getElementById('product-detail-card').classList.add('scale-100');
            }, 50);
        }

        // Close Product Detail Modal
        function closeProductDetailModal() {
            document.getElementById('product-detail-card').classList.remove('scale-100');
            document.getElementById('product-detail-card').classList.add('scale-95');
            setTimeout(() => {
                document.getElementById('product-detail-modal').classList.add('hidden');
            }, 250);
        }

        let cart = [];
        let qrisTimerInterval = null;

        // Toggle Drawer
        function toggleCartDrawer() {
            const drawer = document.getElementById('cart-drawer');
            if (drawer.classList.contains('translate-x-full')) {
                drawer.classList.remove('translate-x-full');
                drawer.classList.add('translate-x-0');
            } else {
                drawer.classList.remove('translate-x-0');
                drawer.classList.add('translate-x-full');
            }
        }

        // Add to Cart
        function addToCart(productId, silent = false) {
            const product = storeProducts[productId];
            if (!product) return;

            const existingItem = cart.find(item => item.id === productId);
            if (existingItem) {
                existingItem.qty++;
            } else {
                cart.push({ ...product, qty: 1 });
            }

            updateCartUI();
            if (!silent) {
                showToast(`<strong>${product.name}</strong> ditambahkan ke keranjang belanja!`, 'shopping_cart', 'success');
            }
        }

        // Remove from Cart
        function removeFromCart(productId) {
            cart = cart.filter(item => item.id !== productId);
            updateCartUI();
            showToast("Item berhasil dihapus dari keranjang.", "delete", "info");
        }

        // Update Qty
        function updateQty(productId, diff) {
            const item = cart.find(item => item.id === productId);
            if (!item) return;

            item.qty += diff;
            if (item.qty <= 0) {
                cart = cart.filter(i => i.id !== productId);
                showToast(`Item dihapus dari keranjang.`, "delete", "info");
            }
            updateCartUI();
        }

        // Clear Cart
        function clearCart() {
            if (cart.length === 0) return;
            cart = [];
            updateCartUI();
            showToast("Keranjang belanja dikosongkan.", "remove_shopping_cart", "info");
        }

        // Format Currency Helper
        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(number);
        }

        // Update Cart UI elements
        function updateCartUI() {
            const container = document.getElementById('cart-items-container');
            const totalEl = document.getElementById('cart-total-price');
            const badgeDesktop = document.getElementById('cart-badge-count');
            const badgeMobile = document.getElementById('cart-badge-count-mobile');
            
            // Calculate total quantity & price
            let totalQty = 0;
            let totalPrice = 0;
            
            cart.forEach(item => {
                totalQty += item.qty;
                totalPrice += item.price * item.qty;
            });

            // Update Badges
            if (totalQty > 0) {
                badgeDesktop.textContent = totalQty;
                badgeDesktop.classList.remove('scale-0');
                badgeDesktop.classList.add('scale-100');
                
                badgeMobile.textContent = totalQty;
                badgeMobile.classList.remove('scale-0');
                badgeMobile.classList.add('scale-100');
            } else {
                badgeDesktop.classList.remove('scale-100');
                badgeDesktop.classList.add('scale-0');
                
                badgeMobile.classList.remove('scale-100');
                badgeMobile.classList.add('scale-0');
            }

            // Update Total Price
            totalEl.textContent = formatRupiah(totalPrice);

            // Populate Items Container
            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="h-full flex flex-col justify-center items-center text-center space-y-4 py-12">
                        <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center text-gray-500 border border-white/5">
                            <span class="material-symbols-outlined text-3xl">remove_shopping_cart</span>
                        </div>
                        <div class="space-y-1">
                            <h5 class="font-display font-bold text-white text-sm">Keranjang Anda Kosong</h5>
                            <p class="text-xs text-gray-400 leading-relaxed max-w-[240px]">
                                Jelajahi toko premium kami dan tambahkan source code atau layanan impian Anda di sini!
                            </p>
                        </div>
                        <button onclick="toggleCartDrawer(); window.location.hash = '#store';" class="px-5 py-2 bg-gradient-to-r from-primary to-secondary text-white rounded-xl text-xs font-semibold shadow-glow-primary">Mulai Belanja</button>
                    </div>
                `;
            } else {
                let html = '<div class="space-y-3">';
                cart.forEach(item => {
                    html += `
                        <div class="glass-panel p-4 rounded-2xl border border-white/5 flex items-center justify-between gap-3 relative overflow-hidden group/item">
                            <div class="flex items-center gap-3 flex-1 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center ${item.color} border border-white/5 flex-shrink-0">
                                    <span class="material-symbols-outlined text-lg">${item.icon}</span>
                                </div>
                                <div class="flex flex-col min-w-0">
                                    <span class="text-xs font-bold text-white leading-snug line-clamp-1">${item.name}</span>
                                    <span class="font-mono text-[10px] text-gray-400 mt-0.5">${formatRupiah(item.price)}</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2 flex-shrink-0">
                                <!-- Qty controls -->
                                <div class="flex items-center bg-black/40 border border-white/5 rounded-lg overflow-hidden">
                                    <button onclick="updateQty('${item.id}', -1)" class="px-2 py-1 text-gray-400 hover:text-white hover:bg-white/5 text-[10px] font-bold">-</button>
                                    <span class="px-2 text-[10px] font-mono font-bold text-white bg-black/20">${item.qty}</span>
                                    <button onclick="updateQty('${item.id}', 1)" class="px-2 py-1 text-gray-400 hover:text-white hover:bg-white/5 text-[10px] font-bold">+</button>
                                </div>
                                <!-- Remove btn -->
                                <button onclick="removeFromCart('${item.id}')" class="w-6 h-6 rounded-lg bg-red-500/10 hover:bg-red-500/20 text-red-400 flex items-center justify-center cursor-pointer transition-colors" title="Hapus">
                                    <span class="material-symbols-outlined text-xs">delete</span>
                                </button>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                container.innerHTML = html;
            }
        }

        // Buy directly and open checkout
        function buyNow(productId) {
            // Clear current cart and add this item
            cart = [];
            addToCart(productId, true);
            
            // Open Cart and Checkout Modal immediately
            toggleCartDrawer();
            openCheckoutModal();
        }

        // Open Checkout Modal
        function openCheckoutModal() {
            if (cart.length === 0) {
                showToast("Keranjang belanja kosong! Silakan tambahkan produk terlebih dahulu.", "warning", "error");
                return;
            }

            // Close Drawer
            const drawer = document.getElementById('cart-drawer');
            drawer.classList.add('translate-x-full');
            drawer.classList.remove('translate-x-0');

            // Populate checkout items summary
            const container = document.getElementById('checkout-items-summary');
            const totalEl = document.getElementById('checkout-summary-total');
            
            let totalPrice = 0;
            let summaryHtml = '';
            
            cart.forEach(item => {
                const itemTotal = item.price * item.qty;
                totalPrice += itemTotal;
                summaryHtml += `
                    <div class="flex justify-between items-center text-[10px] text-gray-300">
                        <span class="line-clamp-1">${item.name} <span class="text-accent font-bold">x${item.qty}</span></span>
                        <span class="font-mono font-semibold">${formatRupiah(itemTotal)}</span>
                    </div>
                `;
            });

            container.innerHTML = summaryHtml;
            totalEl.textContent = formatRupiah(totalPrice);
            document.getElementById('qris-total-price').textContent = formatRupiah(totalPrice);
            document.getElementById('receipt-total-price').textContent = formatRupiah(totalPrice);

            // Show Checkout Modal
            const modal = document.getElementById('checkout-modal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('checkout-modal-card').classList.remove('scale-95');
                document.getElementById('checkout-modal-card').classList.add('scale-100');
            }, 50);

            // Reset modal flow step
            goBackToStep1();
        }

        // Close Checkout Modal
        function closeCheckoutModal() {
            clearInterval(qrisTimerInterval);
            document.getElementById('checkout-modal-card').classList.remove('scale-100');
            document.getElementById('checkout-modal-card').classList.add('scale-95');
            setTimeout(() => {
                document.getElementById('checkout-modal').classList.add('hidden');
            }, 250);
        }

        // Go Back to Step 1
        function goBackToStep1() {
            clearInterval(qrisTimerInterval);
            
            document.getElementById('checkout-modal-title').innerHTML = `<span class="material-symbols-outlined text-primary text-base">shopping_cart_checkout</span> Form Pembelian`;
            
            // UI elements reset
            document.getElementById('checkout-step-1').classList.remove('hidden');
            document.getElementById('checkout-step-2').classList.add('hidden');
            document.getElementById('checkout-step-3').classList.add('hidden');

            // Flow bar highlighting
            document.getElementById('step-2-label').classList.add('opacity-40');
            document.getElementById('step-2-badge').className = "w-5 h-5 rounded-full bg-white/10 text-gray-400 flex items-center justify-center font-bold text-[9px]";
            document.getElementById('step-2-text').className = "text-gray-400";
            document.getElementById('step-line-1').className = "h-0.5 w-10 bg-white/10";

            document.getElementById('step-3-label').classList.add('opacity-40');
            document.getElementById('step-3-badge').className = "w-5 h-5 rounded-full bg-white/10 text-gray-400 flex items-center justify-center font-bold text-[9px]";
            document.getElementById('step-3-text').className = "text-gray-400";
            document.getElementById('step-line-2').className = "h-0.5 w-10 bg-white/10";
        }

        // Submit Step 1 & Go to Step 2 (QRIS Payment Simulation / WA generation)
        function handleCheckoutSubmit(e) {
            e.preventDefault();
            
            const name = document.getElementById('checkout-name').value;
            const phone = document.getElementById('checkout-phone').value;
            const notes = document.getElementById('checkout-notes').value || 'Tidak ada catatan.';
            
            // Build WhatsApp order message template
            let orderText = `*HALO KAK <?php echo strtoupper(htmlspecialchars($profile['short_name'])); ?>, SAYA INGIN MEMBELI PRODUK DI STORE PORTFOLIO:*\n\n`;
            let totalPrice = 0;
            
            cart.forEach((item, index) => {
                const itemTotal = item.price * item.qty;
                totalPrice += itemTotal;
                orderText += `${index + 1}. *${item.name}* (x${item.qty}) - _${formatRupiah(item.price)}_\n`;
            });
            
            orderText += `\n*TOTAL BAYAR:* *${formatRupiah(totalPrice)}*\n\n`;
            orderText += `*DETAIL PEMBELI:*\n`;
            orderText += `• Nama: *${name}*\n`;
            orderText += `• WhatsApp: *${phone}*\n`;
            orderText += `• Catatan: _${notes}_\n\n`;
            orderText += `Mohon instruksi pembayaran & pengiriman berkas. Terima kasih!`;

            // Formatted url
            const waUrl = `https://wa.me/6285782890360?text=${encodeURIComponent(orderText)}`;
            
            // Open WA in a new tab
            window.open(waUrl, '_blank');
            showToast("Mengalihkan ke WhatsApp untuk mengirim pesanan...", "chat", "info");

            // Advance Flow to Step 2: QRIS Simulated Card
            advanceToStep2(name, phone);
        }

        // Advance Flow to Step 2: QRIS Card
        function advanceToStep2(name, phone) {
            document.getElementById('checkout-modal-title').innerHTML = `<span class="material-symbols-outlined text-secondary text-base">qr_code_scanner</span> Pembayaran QRIS`;

            document.getElementById('checkout-step-1').classList.add('hidden');
            document.getElementById('checkout-step-2').classList.remove('hidden');
            document.getElementById('checkout-step-3').classList.add('hidden');

            // Flow indicators highlighting
            document.getElementById('step-2-label').classList.remove('opacity-40');
            document.getElementById('step-2-badge').className = "w-5 h-5 rounded-full bg-secondary text-white flex items-center justify-center font-bold text-[9px] shadow-glow-secondary";
            document.getElementById('step-2-text').className = "text-white font-bold";
            document.getElementById('step-line-1').className = "h-0.5 w-10 bg-secondary";

            // Save details to step 3 invoice receipt
            const invoiceId = `INV/${new Date().getFullYear()}/${String(new Date().getMonth() + 1).padStart(2, '0')}${String(new Date().getDate()).padStart(2, '0')}/${Math.floor(1000 + Math.random() * 9000)}`;
            document.getElementById('receipt-invoice-id').textContent = invoiceId;
            document.getElementById('receipt-name').textContent = name;
            document.getElementById('receipt-phone').textContent = phone;
            
            const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
            document.getElementById('receipt-date').textContent = new Date().toLocaleDateString('id-ID', options);

            // Populate receipt items
            let receiptItemsHtml = '';
            cart.forEach(item => {
                receiptItemsHtml += `
                    <div class="flex justify-between">
                        <span>• ${item.name} (x${item.qty})</span>
                        <span>${formatRupiah(item.price * item.qty)}</span>
                    </div>
                `;
            });
            document.getElementById('receipt-items-list').innerHTML = receiptItemsHtml;

            // Start Countdown Timer
            let duration = 300; // 5 minutes
            const timerEl = document.getElementById('qris-countdown');
            
            clearInterval(qrisTimerInterval);
            qrisTimerInterval = setInterval(() => {
                let minutes = Math.floor(duration / 60);
                let seconds = duration % 60;
                
                minutes = String(minutes).padStart(2, '0');
                seconds = String(seconds).padStart(2, '0');
                
                timerEl.textContent = `${minutes}:${seconds}`;
                
                if (--duration < 0) {
                    clearInterval(qrisTimerInterval);
                    timerEl.textContent = "EXPIRED";
                    showToast("Batas waktu pembayaran QRIS habis. Silakan buat pesanan baru.", "error", "error");
                    goBackToStep1();
                }
            }, 1000);
        }

        // Simulate QRIS Payment Confirmation
        function simulatePaymentSuccess() {
            clearInterval(qrisTimerInterval);
            
            showToast("Memproses pembayaran... Mohon tunggu sebentar.", "donut_large", "info");
            
            setTimeout(() => {
                document.getElementById('checkout-modal-title').innerHTML = `<span class="material-symbols-outlined text-green-400 text-base">check_circle</span> Transaksi Berhasil`;

                document.getElementById('checkout-step-1').classList.add('hidden');
                document.getElementById('checkout-step-2').classList.add('hidden');
                document.getElementById('checkout-step-3').classList.remove('hidden');

                // Flow indicators highlighting
                document.getElementById('step-3-label').classList.remove('opacity-40');
                document.getElementById('step-3-badge').className = "w-5 h-5 rounded-full bg-green-500 text-white flex items-center justify-center font-bold text-[9px] shadow-glow-primary";
                document.getElementById('step-3-text').className = "text-white font-bold";
                document.getElementById('step-line-2').className = "h-0.5 w-10 bg-green-500";
                
                showToast("Pembayaran diverifikasi! Invoice Anda telah terbit.", "check_circle", "success");
                
                // Clear cart state since it has been bought!
                cart = [];
                updateCartUI();
            }, 2000);
        }

        // Fake download invoice
        function downloadReceiptFake() {
            showToast("Mempersiapkan Nota PDF...", "picture_as_pdf", "info");
            setTimeout(() => {
                showToast("Nota PDF berhasil diunduh ke folder berkas Anda!", "download_done", "success");
            }, 1500);
        }

        // Core Init Triggers on Window Load
        window.addEventListener('DOMContentLoaded', () => {
            initParticles();
            drawParticles();
            typeEffect();
            animateStats();
            startTabCycle();
            
            // Dynamic premium assets render initialization
            renderStoreProducts();
            renderFeaturedProjects();

            // Observe reveal entries
            document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => {
                revealObserver.observe(el);
            });

            // Adjust navigation bar background height on scroll
            window.addEventListener('scroll', () => {
                const nav = document.getElementById('main-nav');
                if (window.scrollY > 40) {
                    nav.classList.add('bg-black/85', 'py-2.5');
                    nav.classList.remove('bg-black/35', 'py-4');
                } else {
                    nav.classList.remove('bg-black/85', 'py-2.5');
                    nav.classList.add('bg-black/35', 'py-4');
                }
            });

            // Smooth Scroll with navbar height offset offset for all anchor links
            document.querySelectorAll('a[href^="#"]').forEach(link => {
                link.addEventListener('click', (e) => {
                    const targetId = link.getAttribute('href');
                    if (targetId === '#') return; // ignore empty hashes
                    
                    const targetSection = document.querySelector(targetId);
                    if (targetSection) {
                        e.preventDefault();
                        const navbarHeight = document.getElementById('main-nav').offsetHeight;
                        const targetOffset = targetId === '#home' ? 0 : targetSection.offsetTop - navbarHeight - 15;
                        
                        window.scrollTo({
                            top: targetOffset,
                            behavior: 'smooth'
                        });

                        // Close Mobile Panel if open
                        const menu = document.getElementById('mobile-menu-panel');
                        const icon = document.getElementById('mobile-menu-icon');
                        if (menu && !menu.classList.contains('hidden')) {
                            menu.classList.add('hidden');
                            icon.textContent = 'menu';
                        }
                    }
                });
            });

            // High-performance ScrollSpy using IntersectionObserver
            const scrollSections = document.querySelectorAll('section[id]');
            const scrollOptions = {
                root: null,
                rootMargin: '-35% 0px -65% 0px', // focused viewport zone
                threshold: 0
            };

            const scrollObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const activeId = entry.target.getAttribute('id');
                        updateActiveNav(activeId);
                    }
                });
            }, scrollOptions);

            scrollSections.forEach(section => {
                scrollObserver.observe(section);
            });
        });
    </script>
</body>
</html>
