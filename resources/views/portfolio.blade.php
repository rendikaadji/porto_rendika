@extends('layouts.app')

@section('title', htmlspecialchars($profile->name) . ' - Premium Interactive Portfolio')

@section('content')

    <!-- TopAppBar Nav Bar -->
    <nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 backdrop-blur-md border-b border-white/5 bg-black/35 py-4" id="main-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex justify-between items-center">
            
            <!-- Logo badge -->
            <a class="flex items-center gap-3 group cursor-pointer" href="#home">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-accent p-[2px] flex items-center justify-center shadow-glow-primary overflow-hidden">
                    <img src="{{ asset($profile->avatar) }}" alt="{{ htmlspecialchars($profile->short_name) }}" class="w-full h-full object-cover rounded-full nav-img-straight" />
                </div>
                <div class="flex flex-col">
                    <span class="font-display font-bold text-lg leading-tight tracking-wide text-white group-hover:text-primary transition-colors">
                        {{ htmlspecialchars($profile->short_name) }}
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
                        <span class="text-gradient drop-shadow-xl" id="hero-name">{{ htmlspecialchars($profile->name) }}.</span>
                    </h1>
                    
                    <!-- Dynamic Typing Text Subtitle -->
                    <div class="font-mono text-sm sm:text-base text-secondary flex items-center gap-2 bg-white/5 border border-white/5 py-2.5 px-4 rounded-xl max-w-lg shadow-sm">
                        <span class="material-symbols-outlined text-lg text-primary animate-bounce">terminal</span>
                        <span id="typing-text">{{ htmlspecialchars($profile->role) }}</span><span class="animate-pulse font-bold text-primary">|</span>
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
                            <div class="pl-4"><span class="text-cyan-400">"nama"</span>: <span class="text-yellow-300">"{{ htmlspecialchars($profile->name) }}"</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"role"</span>: <span class="text-yellow-300">"{{ htmlspecialchars($profile->role) }}"</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"status"</span>: <span class="text-yellow-300">"Mahasiswa IT Aktif"</span>,</div>
                            <div class="pl-4"><span class="text-cyan-400">"keahlian"</span>: <span class="text-pink-500">[</span><span class="text-yellow-300">"Laravel"</span>, <span class="text-yellow-300">"PHP"</span>, <span class="text-yellow-300">"Python"</span>, <span class="text-yellow-300">"Java"</span>, <span class="text-yellow-300">"OpenCV"</span>, <span class="text-yellow-300">"FastAPI"</span><span class="text-pink-500">]</span>,</div>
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
                            <div class="text-gray-400 italic">Selamat datang di Terminal Interaktif {{ htmlspecialchars($profile->short_name) }}! Ketik perintah dan tekan Enter.</div>
                            <div class="text-yellow-400">Ketik <span class="underline font-bold">help</span> untuk daftar perintah yang tersedia.</div>
                        </div>

                        <!-- Terminal Command Input Line -->
                        <form class="flex items-center gap-2 mt-2 pt-2 border-t border-white/5" onsubmit="executeCommand(event)">
                            <span class="text-primary font-bold">{{ htmlspecialchars(strtolower(str_replace(' ', '', $profile->short_name))) }}@dev:~$</span>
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
        </section>        <!-- About Section -->
        <section class="mb-28 flex flex-col lg:grid lg:grid-cols-12 gap-8 items-center" id="about">
            
            <!-- Left Side Portrait Frame (Interactive Glass Photo Frame) -->
            <div class="col-span-12 lg:col-span-4 flex justify-center w-full reveal-left">
                <div class="relative group cursor-pointer" onclick="triggerPhotoInteraction()">
                    
                    <!-- Decorative floating orbital rings -->
                    <div class="hidden sm:block absolute -inset-4 rounded-full border border-dashed border-primary/25 animate-[spin_40s_linear_infinite] pointer-events-none"></div>
                    <div class="hidden sm:block absolute -inset-8 rounded-full border border-dotted border-accent/20 animate-[spin_25s_linear_reverse_infinite] pointer-events-none"></div>
                    
                    <!-- Photo Container with double pulsing gradient frames -->
                    <div class="w-60 h-60 sm:w-72 sm:h-72 rounded-full glowing-frame relative overflow-hidden flex items-center justify-center p-1.5 shadow-2xl transition-all duration-700 hover:scale-[1.03] active:scale-[0.98]">
                        <div class="w-full h-full rounded-full bg-[#0d1121] overflow-hidden relative">
                            <!-- Premium Cyberpunk Avatar -->
                            <img src="{{ asset($profile->avatar) }}" alt="{{ htmlspecialchars($profile->name) }}" class="w-full h-full object-cover profile-img-straight select-none pointer-events-none" />
                            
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
            <div class="col-span-12 lg:col-span-8 space-y-6 reveal-right">
                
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
                                    <p class="text-xs text-gray-400 font-mono">Mahasiswa Aktif | Fokus pada Software Engineering &amp; Citra Digital</p>
                                    <p class="text-xs text-violet-400 font-semibold mt-1">IPK Kumulatif yang memuaskan dan aktif dalam riset.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Interactive Skills Matrix Block (Full Width below Portrait and Bio) -->
            <div class="col-span-12 mt-4 space-y-4 reveal">
                <div class="space-y-4 pt-2">
                    <h3 class="font-mono text-xs uppercase tracking-widest text-gray-400 font-semibold flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-xs text-accent">grid_view</span> Peta Kompetensi &amp; Teknologi Inti
                    </h3>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <!-- Laravel -->
                        <div onclick="showSkillDetail('laravel', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-red-500/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-red-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-red-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-laravel-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-red-400 transition-colors truncate">Laravel</span>
                                    <span class="text-[9px] font-mono text-red-400 font-bold bg-red-500/10 border border-red-500/20 px-1 rounded-md">90%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-red-500 to-red-400 h-full rounded-full shadow-[0_0_8px_rgba(239,68,68,0.5)]" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- React.js -->
                        <div onclick="showSkillDetail('react', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-cyan-400/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-cyan-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-cyan-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-react-original colored text-xl animate-[spin_8s_linear_infinite]"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-cyan-400 transition-colors truncate">React.js</span>
                                    <span class="text-[9px] font-mono text-cyan-400 font-bold bg-cyan-500/10 border border-cyan-500/20 px-1 rounded-md">85%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-cyan-500 to-cyan-400 h-full rounded-full shadow-[0_0_8px_rgba(6,182,212,0.5)]" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- PHP Core -->
                        <div onclick="showSkillDetail('php', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-blue-400/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-blue-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-blue-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-php-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-blue-400 transition-colors truncate">PHP Core</span>
                                    <span class="text-[9px] font-mono text-blue-400 font-bold bg-blue-500/10 border border-blue-500/20 px-1 rounded-md">90%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-400 h-full rounded-full shadow-[0_0_8px_rgba(59,130,246,0.5)]" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Python -->
                        <div onclick="showSkillDetail('python', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-yellow-400/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-yellow-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-yellow-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-python-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-yellow-400 transition-colors truncate">Python</span>
                                    <span class="text-[9px] font-mono text-yellow-400 font-bold bg-yellow-500/10 border border-yellow-500/20 px-1 rounded-md">85%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-yellow-500 to-yellow-400 h-full rounded-full shadow-[0_0_8px_rgba(234,179,8,0.5)]" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Java OOP -->
                        <div onclick="showSkillDetail('java', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-orange-500/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-orange-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-orange-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-java-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-orange-400 transition-colors truncate">Java OOP</span>
                                    <span class="text-[9px] font-mono text-orange-400 font-bold bg-orange-500/10 border border-orange-500/20 px-1 rounded-md">80%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-orange-500 to-orange-400 h-full rounded-full shadow-[0_0_8px_rgba(249,115,22,0.5)]" style="width: 80%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Computer Vision -->
                        <div onclick="showSkillDetail('opencv', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-cyan-400/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-cyan-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-cyan-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-opencv-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-cyan-400 transition-colors truncate">OpenCV</span>
                                    <span class="text-[9px] font-mono text-cyan-400 font-bold bg-cyan-500/10 border border-cyan-500/20 px-1 rounded-md">85%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-cyan-500 to-cyan-400 h-full rounded-full shadow-[0_0_8px_rgba(6,182,212,0.5)]" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- FastAPI -->
                        <div onclick="showSkillDetail('fastapi', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-emerald-400/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-emerald-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-emerald-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-fastapi-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-emerald-400 transition-colors truncate">FastAPI</span>
                                    <span class="text-[9px] font-mono text-emerald-400 font-bold bg-emerald-500/10 border border-emerald-500/20 px-1 rounded-md">88%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-emerald-500 to-emerald-400 h-full rounded-full shadow-[0_0_8px_rgba(16,185,129,0.5)]" style="width: 88%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- SQL DB -->
                        <div onclick="showSkillDetail('mysql', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-purple-400/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-purple-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-purple-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-mysql-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-purple-400 transition-colors truncate">SQL DB</span>
                                    <span class="text-[9px] font-mono text-purple-400 font-bold bg-purple-500/10 border border-purple-500/20 px-1 rounded-md">90%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-purple-500 to-purple-400 h-full rounded-full shadow-[0_0_8px_rgba(168,85,247,0.5)]" style="width: 90%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- UI / UX -->
                        <div onclick="showSkillDetail('frontend', this)" class="skill-card group bg-gradient-to-br from-white/5 to-white/[0.02] border border-white/10 hover:border-pink-400/40 rounded-2xl p-3 cursor-pointer transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] hover:shadow-md flex items-center gap-3 relative overflow-hidden">
                            <div class="absolute -right-4 -bottom-4 w-12 h-12 bg-pink-500/5 rounded-full group-hover:scale-150 transition-all duration-500"></div>
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 group-hover:border-pink-500/20 flex items-center justify-center flex-shrink-0 z-10 transition-colors">
                                <i class="devicon-javascript-plain colored text-xl"></i>
                            </div>
                            <div class="flex-grow z-10 space-y-1.5 min-w-0">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-display font-bold text-white group-hover:text-pink-400 transition-colors truncate">UI / UX</span>
                                    <span class="text-[9px] font-mono text-pink-400 font-bold bg-pink-500/10 border border-pink-500/20 px-1 rounded-md">85%</span>
                                </div>
                                <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden">
                                    <div class="bg-gradient-to-r from-pink-500 to-pink-400 h-full rounded-full shadow-[0_0_8px_rgba(236,72,153,0.5)]" style="width: 85%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Clean Interactive Info Box for Selected Skill details -->
                    <div id="skills-detail-box" class="glass-panel p-5 rounded-2xl border border-white/5 bg-black/25 min-h-[90px] flex items-center gap-4 transition-all duration-300">
                        <div class="w-12 h-12 rounded-xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary flex-shrink-0 shadow-inner" id="skills-detail-icon-wrapper">
                            <span class="material-symbols-outlined text-2xl animate-pulse">analytics</span>
                        </div>
                        <div class="space-y-1">
                            <h4 class="font-display font-bold text-white text-xs sm:text-sm" id="skills-detail-title">Detail Kompetensi</h4>
                            <p class="text-xs text-gray-400 leading-relaxed font-sans" id="skills-detail-desc">Klik salah satu kartu keahlian di atas untuk membaca rincian keahlian spesifik serta implementasinya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Projects Grid Section -->
        <section class="mb-28 space-y-8" id="projects">
            
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
                <!-- Section Title Header -->
                <div class="space-y-2">
                    <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary text-3xl bg-secondary/10 p-2 rounded-xl">developer_board</span> 
                        Cetak Biru Proyek
                    </h2>
                    <div class="h-1 w-20 bg-gradient-to-r from-primary to-secondary rounded-full"></div>
                </div>

                <!-- Custom Filtering Pills Controls -->
                <div class="flex flex-wrap gap-2 bg-white/5 border border-white/5 p-1 rounded-xl backdrop-blur-md">
                    <button class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg bg-primary text-white font-semibold cursor-pointer shadow-sm transition-all duration-300 filter-btn shadow-glow-primary" onclick="filterProjects('all', this)">Semua Karya</button>
                    <button class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg text-gray-400 hover:text-white font-semibold cursor-pointer transition-all duration-300 filter-btn" onclick="filterProjects('web', this)">Backend &amp; Web</button>
                    <button class="px-2.5 sm:px-4 py-1.5 sm:py-2 rounded-lg text-gray-400 hover:text-white font-semibold cursor-pointer transition-all duration-300 filter-btn" onclick="filterProjects('ai', this)">Computer Vision</button>
                </div>
            </div>

            <!-- Dynamic grid container target inject via JS on DOMContentLoaded -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8" id="projects-grid">
                <!-- Injected dynamically -->
            </div>
        </section>

        <!-- Store Grid Catalog Section -->
        <section class="mb-28 space-y-8" id="store">
            <!-- Section Title Header -->
            <div class="space-y-2">
                <span class="font-mono text-xs text-accent font-bold uppercase tracking-wider block">PRODUK PREMIUM SIAP PAKAI</span>
                <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white flex items-center gap-3">
                    <span class="material-symbols-outlined text-accent text-3xl bg-accent/10 p-2 rounded-xl">shopping_bag</span> 
                    Premium Dev Store
                </h2>
                <div class="h-1 w-20 bg-gradient-to-r from-accent to-purple-600 rounded-full"></div>
            </div>

            <!-- Dynamic products catalog container target inject via JS on DOMContentLoaded -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" id="products-grid">
                <!-- Injected dynamically -->
            </div>
        </section>

        <!-- Contact Section -->
        <section class="mb-12 max-w-2xl mx-auto reveal-up" id="contact">
            <div class="glass-panel p-8 sm:p-10 rounded-3xl border border-white/10 relative overflow-hidden flex flex-col items-center text-center space-y-8 shadow-2xl">
                <div class="absolute -left-16 -top-16 w-32 h-32 bg-primary/5 rounded-full blur-2xl"></div>
                <div class="absolute -right-16 -bottom-16 w-32 h-32 bg-secondary/5 rounded-full blur-2xl"></div>

                <div class="space-y-3 flex flex-col items-center">
                    <span class="font-mono text-xs text-secondary font-bold uppercase tracking-wider block">JALUR HUBUNG CEPAT</span>
                    <h2 class="font-display font-extrabold text-3xl sm:text-4xl text-white flex items-center gap-3 justify-center">
                        <span class="material-symbols-outlined text-secondary text-3xl bg-secondary/10 p-2 rounded-xl">alternate_email</span> 
                        Hubungi Saya
                    </h2>
                    <div class="h-1 w-20 bg-gradient-to-r from-secondary to-primary rounded-full"></div>
                </div>

                <p class="font-sans text-gray-400 text-sm leading-relaxed max-w-lg">
                    Punya proyek re-engineering, integrasi OpenCV QRIS, API FastAPI, atau butuh bantuan setup web Laravel? Hubungi saya langsung melalui WhatsApp atau Instagram di bawah ini!
                </p>

                <!-- Info blocks -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 w-full max-w-md">
                    <!-- Info item 1: WhatsApp -->
                    <a href="https://wa.me/6285782890360" target="_blank" class="glass-panel p-4 rounded-2xl flex items-center gap-4 border border-white/5 relative overflow-hidden group hover:border-green-500/30 transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-16 h-16 bg-green-500/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="w-10 h-10 rounded-xl bg-green-500/10 text-green-400 border border-green-500/20 flex items-center justify-center flex-shrink-0 shadow-inner">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.717-1.456L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.965C16.59 1.977 14.113.953 11.487.953c-5.441 0-9.866 4.372-9.87 9.802 0 1.714.463 3.39 1.337 4.888L1.933 22l6.714-1.746c-.958-.387-.958-.387 0 0zM17.13 14.34c-.3-.15-1.77-.875-2.04-.975-.27-.1-.465-.15-.66.15-.195.3-.755.95-.925 1.15-.17.2-.34.225-.64.075-.3-.15-1.265-.465-2.41-1.485-.89-.795-1.49-1.77-1.665-2.07-.17-.3-.02-.46.13-.61.135-.13.3-.35.45-.525.15-.175.2-.3.3-.5.1-.2.05-.375-.025-.525-.075-.15-.66-1.59-.9-2.175-.235-.565-.475-.485-.66-.495-.17-.01-.365-.01-.56-.01-.17-.01-.365-.01-.56-.01-.195 0-.515.075-.78.365-.265.29-1.01 1.01-1.01 2.46s1.05 2.855 1.195 3.05c.145.195 2.065 3.15 5.005 4.42.7.3 1.245.48 1.67.615.705.225 1.345.195 1.85.12.565-.085 1.77-.725 2.02-1.39.25-.665.25-1.235.175-1.39-.075-.15-.27-.25-.57-.4z"/></svg>
                        </div>
                        <div class="min-w-0 text-left">
                            <span class="font-mono text-[9px] uppercase tracking-wider text-gray-500 block">Jalur WhatsApp</span>
                            <span class="text-xs font-bold text-white group-hover:text-green-400 transition-colors font-mono line-clamp-1">wa.me/6285782890360</span>
                        </div>
                    </a>
                    
                    <!-- Info item 2: Instagram -->
                    <a href="https://www.instagram.com/rendikaadji.p/" target="_blank" class="glass-panel p-4 rounded-2xl flex items-center gap-4 border border-white/5 relative overflow-hidden group hover:border-pink-500/30 transition-all duration-300">
                        <div class="absolute -right-6 -bottom-6 w-16 h-16 bg-pink-500/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                        <div class="w-10 h-10 rounded-xl bg-pink-500/10 text-pink-400 border border-pink-500/20 flex items-center justify-center flex-shrink-0 shadow-inner">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                        </div>
                        <div class="min-w-0 text-left">
                            <span class="font-mono text-[9px] uppercase tracking-wider text-gray-500 block">Media Instagram</span>
                            <span class="text-xs font-bold text-white group-hover:text-pink-400 transition-colors font-mono line-clamp-1">@rendikaadji.p</span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-black/50 backdrop-blur-md w-full py-12 border-t border-white/5 relative z-10 font-mono text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="text-gray-400 text-center md:text-left leading-relaxed">
                &copy; {{ date('Y') }} {{ htmlspecialchars($profile->name) }}. Built with precision &amp; 
                <span class="inline-flex relative align-middle w-2 h-2 mx-1">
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
                    <a class="text-gray-400 hover:text-secondary transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="mailto:{{ $profile->email }}">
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
                    <a class="text-gray-400 hover:text-secondary transition-all duration-300 inline-flex items-center gap-1 text-[10px] select-none" href="mailto:{{ $profile->email }}">
                        <span class="material-symbols-outlined text-[11px]">mail</span> Email
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ============================================
    MODAL & OVERLAY UI PORTALS
    ============================================ -->

    <!-- 1. Featured Project Blueprint Detail Modal -->
    <div id="project-detail-modal" class="fixed inset-0 z-50 bg-[#070913]/85 backdrop-blur-md flex items-center justify-center p-4 hidden transition-opacity duration-300">
        <div id="project-detail-card" class="glass-panel w-full max-w-2xl rounded-3xl overflow-hidden border border-white/10 shadow-2xl flex flex-col max-h-[85vh] transform scale-95 transition-transform duration-300 bg-surface-custom">
            <!-- Header actions -->
            <div class="flex justify-between items-center px-6 py-4 border-b border-white/5 bg-black/35 flex-shrink-0">
                <span class="font-mono text-xs text-primary font-bold flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span> BLUEPRINT SCHEMATIC DIAGRAM</span>
                <button class="w-8 h-8 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white flex items-center justify-center cursor-pointer transition-colors" onclick="closeProjectModal()">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>

            <!-- Content Area (Scrollable) -->
            <div class="p-6 overflow-y-auto space-y-6 flex-grow select-text" id="modal-detail-content">
                <!-- Injected dynamically -->
            </div>
        </div>
    </div>

    <!-- 2. Product Detail Modal -->
    <div id="product-detail-modal" class="fixed inset-0 z-50 bg-[#070913]/85 backdrop-blur-md flex items-center justify-center p-4 hidden transition-opacity duration-300">
        <div id="product-detail-card" class="glass-panel w-full max-w-4xl rounded-3xl overflow-hidden border border-white/10 shadow-2xl flex flex-col md:grid md:grid-cols-12 max-h-[90vh] md:max-h-[80vh] transform scale-95 transition-transform duration-300 bg-surface-custom">
            
            <!-- Left Side aspect: Multimedia preview container -->
            <div class="col-span-12 md:col-span-6 border-b md:border-b-0 md:border-r border-white/5 relative aspect-video md:aspect-auto md:h-full bg-black/60 overflow-hidden flex items-center justify-center" id="product-media-carousel-wrapper">
                <!-- Injected dynamically -->
            </div>

            <!-- Right Side aspect: Attributes details -->
            <div class="col-span-12 md:col-span-6 flex flex-col h-full max-h-[50vh] md:max-h-full overflow-hidden bg-black/10">
                <!-- Inner header -->
                <div class="flex justify-between items-center px-6 py-4 border-b border-white/5 bg-black/35 flex-shrink-0">
                    <span class="font-mono text-[9px] text-accent uppercase font-black tracking-widest flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span> Spesifikasi Lisensi</span>
                    <button class="w-8 h-8 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white flex items-center justify-center cursor-pointer transition-colors" onclick="closeProductDetailModal()">
                        <span class="material-symbols-outlined text-sm">close</span>
                    </button>
                </div>

                <!-- Info detail body (Scrollable) -->
                <div class="p-6 overflow-y-auto flex-grow space-y-5 select-text">
                    <div class="space-y-1">
                        <span class="text-accent font-mono text-[10px] uppercase font-bold tracking-widest" id="detail-product-category">Laravel Backend</span>
                        <h4 class="font-display font-black text-2xl text-white leading-tight" id="detail-product-title">Laravel Boilerplate Ready</h4>
                    </div>

                    <p class="font-sans text-gray-400 text-xs sm:text-sm leading-relaxed" id="detail-product-description">
                        Deskripsi detail.
                    </p>

                    <!-- Core Deliverables features checklist -->
                    <div class="space-y-2">
                        <span class="font-mono text-[9px] uppercase tracking-wider text-gray-400 font-bold block">Apa yang Anda Dapatkan:</span>
                        <ul class="space-y-2 bg-black/35 p-4 rounded-2xl border border-white/5" id="detail-product-deliverables">
                            <!-- Injected dynamically -->
                        </ul>
                    </div>
                </div>

                <!-- Footer Pricing and checkout -->
                <div class="p-6 border-t border-white/5 bg-[#0b0e1a]/85 backdrop-blur-md flex-shrink-0 flex items-center justify-between gap-4">
                    <div class="flex flex-col">
                        <span class="text-[9px] font-mono text-gray-500 uppercase tracking-widest font-bold">Harga Terjangkau</span>
                        <span class="font-display font-extrabold text-xl text-white" id="detail-product-price">Rp 0</span>
                        <span class="font-mono text-[10px] text-gray-500 line-through mt-0.5" id="detail-product-old-price">Rp 0</span>
                    </div>

                    <div class="flex gap-2">
                        <button id="detail-btn-buy" class="bg-gradient-to-r from-primary to-secondary hover:from-accent hover:to-primary text-white font-display font-bold text-xs px-5 py-3 rounded-xl transition-all duration-300 hover:scale-[1.03] active:scale-[0.98] shadow-glow-primary cursor-pointer flex items-center gap-1">
                            Beli Sekarang <span class="material-symbols-outlined text-xs">arrow_forward</span>
                        </button>
                        <button id="detail-btn-cart" class="p-3 bg-white/5 border border-white/10 hover:bg-white/10 hover:border-primary/50 text-white rounded-xl transition-all duration-300 cursor-pointer flex items-center justify-center" title="Tambah ke Keranjang">
                            <span class="material-symbols-outlined text-sm">add_shopping_cart</span>
                        </button>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- 3. Premium Shopping Cart Drawer -->
    <div id="cart-drawer" class="fixed top-0 right-0 bottom-0 z-50 w-full max-w-md bg-[#070913]/95 backdrop-blur-2xl border-l border-white/10 shadow-2xl transform translate-x-full transition-transform duration-500 flex flex-col justify-between">
        
        <!-- Drawer Header -->
        <div class="px-6 py-5 border-b border-white/5 bg-black/40 flex justify-between items-center flex-shrink-0">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-xl">shopping_cart</span>
                <h5 class="font-display font-extrabold text-sm text-white">Keranjang Belanja</h5>
            </div>
            
            <button onclick="toggleCartDrawer()" class="w-8 h-8 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white flex items-center justify-center cursor-pointer transition-colors" title="Tutup">
                <span class="material-symbols-outlined text-sm">close</span>
            </button>
        </div>

        <!-- Scrollable Items Area -->
        <div class="p-6 overflow-y-auto flex-grow" id="cart-items-container">
            <!-- Injected dynamically -->
        </div>

        <!-- Footer actions & Total calculations -->
        <div class="p-6 border-t border-white/5 bg-[#0b0e1a]/85 backdrop-blur-xl flex-shrink-0 space-y-4">
            <div class="flex justify-between items-baseline font-display font-extrabold">
                <span class="text-xs text-gray-400">Total Harga:</span>
                <span class="text-lg text-white" id="cart-total-price">Rp 0</span>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <button onclick="clearCart()" class="bg-white/5 hover:bg-red-500/10 text-gray-400 hover:text-red-400 border border-white/5 hover:border-red-500/20 py-3 rounded-xl font-display font-semibold text-xs cursor-pointer transition-colors flex justify-center items-center gap-1">
                    Kosongkan <span class="material-symbols-outlined text-xs">remove_shopping_cart</span>
                </button>
                <button onclick="openCheckoutModal()" class="bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-display font-bold text-xs shadow-glow-primary hover:scale-[1.02] active:scale-[0.98] transition-all cursor-pointer flex justify-center items-center gap-1">
                    Checkout <span class="material-symbols-outlined text-xs">shopping_cart_checkout</span>
                </button>
            </div>
        </div>

    </div>

    <!-- 4. Interactive Checkout Modal Dialog (Simulated QRIS Payment Portal) -->
    <div id="checkout-modal" class="fixed inset-0 z-50 bg-[#070913]/90 backdrop-blur-md flex items-center justify-center p-4 hidden transition-opacity duration-300">
        <div id="checkout-modal-card" class="glass-panel w-full max-w-lg rounded-3xl overflow-hidden border border-white/10 shadow-2xl flex flex-col transform scale-95 transition-transform duration-300 bg-surface-custom">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 border-b border-white/5 bg-black/40 flex justify-between items-center flex-shrink-0">
                <h5 class="font-display font-extrabold text-sm text-white flex items-center gap-1.5" id="checkout-modal-title">
                    <span class="material-symbols-outlined text-primary text-base">shopping_cart_checkout</span> Form Pembelian
                </h5>
                <button class="w-8 h-8 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white flex items-center justify-center cursor-pointer transition-colors" onclick="closeCheckoutModal()">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>

            <!-- Simulated Checkout Process Stepper Progress Bar -->
            <div class="bg-black/25 px-6 py-3 border-b border-white/5 flex items-center justify-around font-mono text-[9px] select-none">
                <div class="flex items-center gap-1.5">
                    <span class="w-5 h-5 rounded-full bg-primary text-white flex items-center justify-center font-bold text-[9px] shadow-glow-primary">1</span>
                    <span class="text-white font-bold">Data Hubung</span>
                </div>
                <span class="h-0.5 w-10 bg-white/10" id="step-line-1"></span>
                <div class="flex items-center gap-1.5 opacity-40" id="step-2-label">
                    <span class="w-5 h-5 rounded-full bg-white/10 text-gray-400 flex items-center justify-center font-bold text-[9px]" id="step-2-badge">2</span>
                    <span class="text-gray-400" id="step-2-text">QRIS Bayar</span>
                </div>
                <span class="h-0.5 w-10 bg-white/10" id="step-line-2"></span>
                <div class="flex items-center gap-1.5 opacity-40" id="step-3-label">
                    <span class="w-5 h-5 rounded-full bg-white/10 text-gray-400 flex items-center justify-center font-bold text-[9px]" id="step-3-badge">3</span>
                    <span class="text-gray-400" id="step-3-text">Nota Sukses</span>
                </div>
            </div>

            <!-- Modal Content (Scrollable) -->
            <div class="p-6 overflow-y-auto flex-grow max-h-[60vh]">
                
                <!-- Step 1 Container: Fill details -->
                <form onsubmit="handleCheckoutSubmit(event)" class="space-y-4" id="checkout-step-1">
                    <div class="space-y-3 bg-black/20 p-4 rounded-2xl border border-white/5">
                        <span class="font-mono text-[9px] uppercase tracking-wider text-gray-400 font-bold block">Ringkasan Pesanan:</span>
                        <div class="space-y-2" id="checkout-items-summary">
                            <!-- Injected dynamically -->
                        </div>
                        <div class="border-t border-white/5 pt-2 flex justify-between font-display font-extrabold text-xs text-white">
                            <span>TOTAL:</span>
                            <span id="checkout-summary-total">Rp 0</span>
                        </div>
                    </div>

                    <div class="space-y-3.5">
                        <div class="space-y-1">
                            <label class="font-mono text-[9px] uppercase text-gray-400 font-bold" for="checkout-name">Nama Lengkap Anda</label>
                            <input type="text" id="checkout-name" required class="w-full bg-black/35 border border-white/5 focus:border-primary focus:ring-0 text-white font-sans text-xs rounded-xl py-3 px-4 outline-none transition-colors" placeholder="Masukkan nama untuk nota..." />
                        </div>
                        
                        <div class="space-y-1">
                            <label class="font-mono text-[9px] uppercase text-gray-400 font-bold" for="checkout-phone">Nomor WhatsApp Aktif</label>
                            <input type="tel" id="checkout-phone" required class="w-full bg-black/35 border border-white/5 focus:border-primary focus:ring-0 text-white font-sans text-xs rounded-xl py-3 px-4 outline-none transition-colors" placeholder="Contoh: 0857xxx (Untuk pengiriman berkas)" />
                        </div>

                        <div class="space-y-1">
                            <label class="font-mono text-[9px] uppercase text-gray-400 font-bold" for="checkout-notes">Catatan Tambahan (Opsional)</label>
                            <textarea id="checkout-notes" rows="2" class="w-full bg-black/35 border border-white/5 focus:border-primary focus:ring-0 text-white font-sans text-xs rounded-xl py-3 px-4 outline-none transition-colors" placeholder="Beri catatan jika ada kebutuhan khusus..."></textarea>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white py-3.5 rounded-xl font-display font-bold text-xs shadow-glow-primary cursor-pointer hover:scale-[1.01] active:scale-[0.99] transition-all flex justify-center items-center gap-1.5 mt-2">
                        Kirim Pesan WA &amp; Bayar <span class="material-symbols-outlined text-xs">arrow_forward</span>
                    </button>
                </form>

                <!-- Step 2 Container: Simulated QRIS Matrix Scan Code -->
                <div class="space-y-6 hidden" id="checkout-step-2">
                    <div class="text-center space-y-2">
                        <span class="font-mono text-[9px] uppercase tracking-wider text-gray-400 font-bold">SCAN KODE QRIS BERIKUT:</span>
                        <div class="font-display font-black text-xl text-white" id="qris-total-price">Rp 0</div>
                    </div>

                    <!-- Cyber Simulated QRIS Image Frame -->
                    <div class="w-56 h-56 mx-auto bg-white p-3 rounded-2xl relative shadow-glow-secondary flex items-center justify-center overflow-hidden">
                        <!-- Simulated matrix grid dots representing real dynamic QRIS -->
                        <div class="w-full h-full border border-gray-200 rounded-lg bg-[radial-gradient(#000_1px,transparent_1px)] bg-[size:10px_10px] flex items-center justify-center relative">
                            <span class="font-mono text-[9px] text-black font-extrabold uppercase bg-cyan-400 px-2.5 py-1 border-2 border-black rounded-lg transform -rotate-12 absolute shadow-md animate-pulse">QRIS SIMULATOR</span>
                            
                            <!-- Four corner markers -->
                            <div class="w-5 h-5 border-4 border-black absolute top-2 left-2 bg-white"></div>
                            <div class="w-5 h-5 border-4 border-black absolute top-2 right-2 bg-white"></div>
                            <div class="w-5 h-5 border-4 border-black absolute bottom-2 left-2 bg-white"></div>
                            
                            <div class="w-2.5 h-2.5 bg-black absolute top-3.5 left-3.5"></div>
                            <div class="w-2.5 h-2.5 bg-black absolute top-3.5 right-3.5"></div>
                            <div class="w-2.5 h-2.5 bg-black absolute bottom-3.5 left-3.5"></div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="text-center space-y-1.5">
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
                            <p class="text-xs text-gray-400">Terima kasih, pembayaran Anda telah diverifikasi oleh sistem secara otomatis.</p>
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

    <!-- 5. Interactive Resume Download Portal Modal -->
    <div id="resume-modal" class="fixed inset-0 z-50 bg-[#070913]/90 backdrop-blur-md flex items-center justify-center p-4 hidden transition-opacity duration-300">
        <div id="resume-modal-card" class="glass-panel w-full max-w-sm rounded-3xl overflow-hidden border border-white/10 shadow-2xl flex flex-col transform scale-95 transition-transform duration-300 bg-surface-custom">
            <!-- Header -->
            <div class="px-5 py-4 border-b border-white/5 bg-black/40 flex justify-between items-center">
                <span class="font-display font-extrabold text-sm text-white flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-base">download_done</span> Resume &amp; CV</span>
                <button class="w-8 h-8 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-white flex items-center justify-center cursor-pointer transition-colors" onclick="closeResumeModal()">
                    <span class="material-symbols-outlined text-sm">close</span>
                </button>
            </div>
            
            <div class="p-6 text-center space-y-4 font-sans text-xs sm:text-sm">
                <div class="w-14 h-14 rounded-2xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary mx-auto animate-bounce shadow-glow-primary">
                    <span class="material-symbols-outlined text-3xl">picture_as_pdf</span>
                </div>
                
                <div class="space-y-1">
                    <h5 class="font-display font-extrabold text-white text-base">Berkas Curriculum Vitae</h5>
                    <p class="text-xs text-gray-400 leading-normal">
                        CV terbaru dari {{ htmlspecialchars($profile->name) }} memuat keahlian, pengalaman riset praktis, serta riwayat proyek industri.
                    </p>
                </div>

                <a href="{{ asset($profile->cv_name) }}" download class="w-full bg-gradient-to-r from-primary to-secondary text-white py-3.5 rounded-xl font-display font-bold text-xs shadow-glow-primary cursor-pointer hover:scale-[1.02] active:scale-[0.98] transition-all flex justify-center items-center gap-1.5">
                    Unduh Berkas PDF <span class="material-symbols-outlined text-xs">download</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Core Toast Notification Slide-in Container -->
    <div class="fixed bottom-6 right-6 flex flex-col gap-3 max-w-sm w-full" id="toast-container">
        <!-- Toast elements inject here via JS -->
    </div>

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
                        <div class="space-y-1 select-text text-green-400 font-mono text-xs">
                            <div><span class="text-purple-400">class</span> <span class="text-blue-400">Developer</span>:</div>
                            <div class="pl-4"><span class="text-purple-400">def</span> <span class="text-blue-300">__init__</span>(<span class="text-orange-400">self</span>):</div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.name = "{{ $profile->name }}"</div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.languages = [<span class="text-yellow-300">"PHP"</span>, <span class="text-yellow-300">"Python"</span>, <span class="text-yellow-300">"Java"</span>]</div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.frameworks = [<span class="text-yellow-300">"Laravel"</span>, <span class="text-yellow-300">"FastAPI"</span>]</div>
                            <div class="pl-8"><span class="text-orange-400">self</span>.vision_iot = [<span class="text-yellow-300">"OpenCV"</span>, <span class="text-yellow-300">"QRIS"</span>]</div>
                        </div>
                    `;
                } else if (tabName === 'terminal') {
                    contentArea.innerHTML = `
                        <div class="space-y-1 font-mono text-blue-300 text-xs">
                            <div># interactive.sh - Mini automation tool</div>
                            <div><span class="text-orange-400">export</span> DEV_STATUS=<span class="text-yellow-300">"ready"</span></div>
                            <div><span class="text-orange-400">echo</span> <span class="text-yellow-300">"Loading {{ htmlspecialchars($profile->short_name) }} shell environment..."</span></div>
                            <div class="text-green-400 font-semibold">System check: 100% SECURE. 0 vulnerabilities.</div>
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
                <div class="space-y-1 select-text font-mono text-xs text-gray-300">
                    <div><span class="text-pink-500">{</span></div>
                    <div class="pl-4"><span class="text-cyan-400">"nama"</span>: <span class="text-yellow-300">"{{ htmlspecialchars($profile->name) }}"</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"role"</span>: <span class="text-yellow-300">"{{ htmlspecialchars($profile->role) }}"</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"status"</span>: <span class="text-yellow-300">"${badge}"</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"keahlian"</span>: <span class="text-pink-500">[</span><span class="text-yellow-300">"Laravel"</span>, <span class="text-yellow-300">"PHP"</span>, <span class="text-yellow-300">"Python"</span>, <span class="text-yellow-300">"Java"</span>, <span class="text-yellow-300">"OpenCV"</span>, <span class="text-yellow-300">"FastAPI"</span><span class="text-pink-500">]</span>,</div>
                    <div class="pl-4"><span class="text-cyan-400">"fokus"</span>: <span class="text-yellow-300">"${focus}"</span>,</div>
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
            if (!displayElement) return;
            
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
            lineCmd.innerHTML = `<span class="text-primary font-bold">{{ htmlspecialchars(strtolower(str_replace(' ', '', $profile->short_name))) }}@dev:~$</span> <span class="text-white ml-2">${input.value}</span>`;
            history.appendChild(lineCmd);

            // Execute command result
            const lineRes = document.createElement('div');
            lineRes.className = 'pl-4 text-xs';
            
            switch (command) {
                case 'help':
                    lineRes.innerHTML = `
                        <div class="text-yellow-400">Kumpulan Perintah Konsol:</div>
                        <div class="grid grid-cols-2 gap-x-4 max-w-sm mt-1 font-mono">
                            <div><span class="text-accent font-bold">about</span> - Info biodata developer</div>
                            <div><span class="text-accent font-bold">skills</span> - Rincian teknologi backend</div>
                            <div><span class="text-accent font-bold">projects</span> - Daftar cetak biru proyek</div>
                            <div><span class="text-accent font-bold">contact</span> - Cara kolaborasi aktif</div>
                            <div><span class="text-accent font-bold">clear</span> - Kosongkan panel layar</div>
                        </div>
                    `;
                    break;
                case 'about':
                    lineRes.innerHTML = `<span class="text-gray-300">{{ htmlspecialchars($profile->bio) }}</span>`;
                    break;
                case 'skills':
                    lineRes.innerHTML = `<span class="text-green-400 font-mono">✓ Laravel Backend (90%)<br>✓ OpenCV Computer Vision (80%)<br>✓ API Integration Microservices (88%)<br>✓ PHP/Python/Java/JavaScript Automation</span>`;
                    break;
                case 'projects':
                    lineRes.innerHTML = `
                        <div class="text-blue-400 font-semibold font-mono">Portofolio Unggulan:</div>
                        <div class="font-mono">1. Migrasi PHP ke Laravel [MVC modern &amp; Keamanan Data]</div>
                        <div class="font-mono">2. Sistem Absensi Berbasis QRIS [OpenCV Computer Vision]</div>
                        <div class="font-mono">3. Template Landing Page Premium [UI/UX Modern]</div>
                    `;
                    break;
                case 'contact':
                    lineRes.innerHTML = `<span class="text-accent font-mono">Hubungi langsung via Email di <span class="underline">{{ $profile->email }}</span> atau hubungkan jaringan LinkedIn. Form kirim pesan tersedia di bawah!</span>`;
                    break;
                case 'clear':
                    history.innerHTML = '<div class="text-gray-400 italic">Terminal dibersihkan. Silakan ketik perintah baru.</div>';
                    input.value = '';
                    return;
                default:
                    lineRes.innerHTML = `<span class="text-red-400 font-mono">⚠ Perintah "${command}" tidak dikenali. Ketik <span class="underline font-bold">help</span> untuk panduan.</span>`;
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
                            <p class="text-xs text-gray-400 font-mono">Mahasiswa Aktif | Fokus pada Software Engineering & Citra Digital</p>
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
                color: 'text-red-500',
                icon: 'devicon-laravel-plain colored'
            },
            react: {
                title: 'React.js Frontend Library',
                level: '85%',
                description: 'Membangun SPA (Single Page Applications) reaktif, menguasai hooks state management (useState, useEffect, useContext), modular components reusable, dan virtual DOM optimization.',
                color: 'text-cyan-400',
                icon: 'devicon-react-original colored animate-[spin_8s_linear_infinite]'
            },
            php: {
                title: 'PHP Core Modern',
                level: '90%',
                description: 'Menguasai paradigma OOP (Object Oriented Programming), penanganan exception, optimasi runtime, sanitasi input, keamanan routing, dan konektivitas database aman PDO.',
                color: 'text-blue-500',
                icon: 'devicon-php-plain colored'
            },
            python: {
                title: 'Python & Vision Automation',
                level: '85%',
                description: 'Automasi skrip pengolahan data, integrasi computer vision OpenCV (QR Code recognition), API microservices menggunakan FastAPI, serta implementasi deep learning fundamental TensorFlow.',
                color: 'text-yellow-400',
                icon: 'devicon-python-plain colored'
            },
            java: {
                title: 'Java Object Paradigm',
                level: '80%',
                description: 'Penguasaan struktur data modular, static typing, penanganan konkurensi thread terstruktur, dan pembuatan aplikasi desktop fundamental.',
                color: 'text-orange-500',
                icon: 'devicon-java-plain colored'
            },
            opencv: {
                title: 'Computer Vision OpenCV',
                level: '85%',
                description: 'Mengimplementasikan pengolahan citra digital, deteksi wajah, deteksi kontur objek, pemindaian QRIS, dan otomasi kamera realtime.',
                color: 'text-cyan-400',
                icon: 'devicon-opencv-plain colored'
            },
            fastapi: {
                title: 'FastAPI Microservices',
                level: '88%',
                description: 'Membangun REST API berkinerja tinggi, asynchronous endpoints, integrasi Pydantic untuk validasi data otomatis, serta dokumentasi API interaktif Swagger.',
                color: 'text-emerald-400',
                icon: 'devicon-fastapi-plain colored'
            },
            mysql: {
                title: 'SQL Database Management',
                level: '90%',
                description: 'Optimasi skema database relasional, indexing performa, penulisan kueri kompleks (Joins, Subqueries), penanganan transaksi aman, serta database migrations.',
                color: 'text-purple-400',
                icon: 'devicon-mysql-plain colored'
            },
            frontend: {
                title: 'UI/UX & Frontend Styling',
                level: '85%',
                description: 'Desain responsif modern berbasis Tailwind CSS, implementasi reactive components dengan Alpine.js/JavaScript ES6+, micro-animations halus, dan visual bertema premium.',
                color: 'text-pink-400',
                icon: 'devicon-javascript-plain colored'
            }
        };

        function showSkillDetail(tech, element) {
            const data = skillDetails[tech];
            
            // Remove active states on other cards
            document.querySelectorAll('.skill-card').forEach(card => {
                card.classList.remove('border-primary', 'bg-white/[0.08]', 'shadow-md');
            });
            
            // Highlight selected card
            if (element) {
                element.classList.add('border-primary', 'bg-white/[0.08]', 'shadow-md');
            }

            // Update clean interactive detail box
            const titleEl = document.getElementById('skills-detail-title');
            const descEl = document.getElementById('skills-detail-desc');
            const iconWrapper = document.getElementById('skills-detail-icon-wrapper');
            
            // Fade effect
            titleEl.style.opacity = '0';
            descEl.style.opacity = '0';
            iconWrapper.style.opacity = '0';

            setTimeout(() => {
                titleEl.className = `font-display font-bold text-xs sm:text-sm ${data.color}`;
                titleEl.innerHTML = `${data.title} &mdash; ${data.level}`;
                descEl.textContent = data.description;
                iconWrapper.className = `w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center ${data.color} flex-shrink-0`;
                
                if (data.icon.startsWith('devicon')) {
                    iconWrapper.innerHTML = `<i class="${data.icon} text-2xl"></i>`;
                } else {
                    iconWrapper.innerHTML = `<span class="material-symbols-outlined text-2xl">${data.icon}</span>`;
                }
                
                titleEl.style.opacity = '1';
                descEl.style.opacity = '1';
                iconWrapper.style.opacity = '1';
            }, 150);

            showToast(`Membuka rincian: <strong>${data.title}</strong>`, 'info', 'info');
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
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center text-white shadow-glow-primary">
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

                <div class="space-y-3 pt-4 border-t border-white/5">
                    <h6 class="font-mono text-[10px] uppercase text-gray-400 tracking-wider font-bold">Alur Layanan Keamanan (Security Flow):</h6>
                    <div class="p-4 bg-black/45 border border-white/5 rounded-2xl text-xs text-accent font-mono font-semibold flex items-center gap-3">
                        <span class="material-symbols-outlined text-primary text-base animate-pulse">route</span>
                        <span class="leading-relaxed">${data.flow}</span>
                    </div>
                </div>
            `;

            // Open Modal
            const modal = document.getElementById('project-detail-modal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('project-detail-card').classList.remove('scale-95');
                document.getElementById('project-detail-card').classList.add('scale-100');
            }, 50);
        }

        // Close blueprint modal
        function closeProjectModal() {
            document.getElementById('project-detail-card').classList.remove('scale-100');
            document.getElementById('project-detail-card').classList.add('scale-95');
            setTimeout(() => {
                document.getElementById('project-detail-modal').classList.add('hidden');
            }, 250);
        }

        // Open Resume Modal
        function openResumeModal() {
            const modal = document.getElementById('resume-modal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('resume-modal-card').classList.remove('scale-95');
                document.getElementById('resume-modal-card').classList.add('scale-100');
            }, 50);
            showToast("Mempersiapkan rincian berkas PDF Curriculum Vitae...", "article", "info");
        }

        // Close Resume Modal
        function closeResumeModal() {
            document.getElementById('resume-modal-card').classList.remove('scale-100');
            document.getElementById('resume-modal-card').classList.add('scale-95');
            setTimeout(() => {
                document.getElementById('resume-modal').classList.add('hidden');
            }, 250);
        }

        // Trigger photo click custom visual easter egg
        function triggerPhotoInteraction() {
            showToast("<strong>Sistem Keamanan Aktif</strong>: Wajah terdeteksi dan diotorisasi 100% aman!", "shield", "info");
        }

        // Submit form contact
        function handleContactSubmit(e) {
            e.preventDefault();
            const form = document.getElementById('contact-form');
            const submitBtn = document.getElementById('form-submit-btn');
            const submitText = document.getElementById('submit-text');
            
            submitBtn.disabled = true;
            submitText.innerHTML = `Mengirim Pesan... <span class="material-symbols-outlined text-sm animate-spin">autorenew</span>`;

            setTimeout(() => {
                // Success trigger
                showToast("Pesan Berhasil Terkirim! {{ htmlspecialchars($profile->short_name) }} akan segera membalas email Anda.", "done_all", "success");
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
            if (!statProjEl || !statLangEl) return;
            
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
        
        // Dynamic products and projects parsed directly from our secure Eloquent connection
        let storeProducts = @json($products->keyBy('id'));
        let projectBlueprints = @json($projects->keyBy('id'));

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

                const priceFormatted = formatRupiah(product.price);
                const oldPriceHtml = product.old_price ? `<span class="font-mono text-xs text-gray-500 line-through">${formatRupiah(product.old_price)}</span>` : '';

                // Compatibility: Fallback path to asset
                const productIcon = product.icon;

                html += `
                    <article class="glass-panel rounded-2xl overflow-hidden flex flex-col h-full group reveal transition-all duration-500 ${glowClass} relative">
                        <span class="absolute top-4 right-4 bg-gradient-to-r ${badgeGradient} text-white font-mono text-[9px] uppercase font-black tracking-widest px-2.5 py-1 rounded-lg z-10">${product.badge}</span>
                        
                        <div onclick="openProductDetailModal('${product.id}')" class="h-44 bg-gradient-to-br from-primary/10 via-secondary/5 to-transparent relative flex items-center justify-center p-6 border-b border-white/5 overflow-hidden cursor-pointer group/header">
                            <div class="absolute w-20 h-20 rounded-full bg-primary/15 filter blur-xl group-hover:scale-150 transition-transform duration-500"></div>
                            <span class="material-symbols-outlined ${product.color} text-5xl relative z-10 transition-transform duration-500 group-hover/header:scale-110 group-hover/header:opacity-10 transition-all duration-300">${productIcon}</span>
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
                                    <span class="font-display font-extrabold text-lg text-white">${priceFormatted}</span>
                                    ${oldPriceHtml}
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
                    <article class="glass-panel rounded-2xl overflow-hidden flex flex-col h-full group reveal transition-all duration-500 ${glowClass} border-white/10" data-category="${proj.category_tag || 'web'}">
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
                                <h3 class="font-display font-bold text-xl text-white group-hover:${proj.color} transition-colors cursor-pointer line-clamp-1" onclick="openProjectModal('${proj.id}')">
                                    ${proj.title}
                                </h3>
                                <p class="font-sans text-gray-400 text-sm leading-relaxed line-clamp-3">
                                    ${proj.desc_text}
                                </p>
                            </div>

                            <div class="space-y-4 pt-4 border-t border-white/5">
                                <div class="flex flex-wrap gap-2">
                                    ${techChipsHtml}
                                </div>

                                <button onclick="openProjectModal('${proj.id}')" class="w-full flex items-center justify-center gap-2 bg-white/5 hover:bg-${hoverBg} text-white border border-white/10 group-hover:border-${hoverBg}/30 font-display font-semibold text-xs py-2.5 rounded-xl cursor-pointer transition-all duration-300">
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
            document.getElementById('detail-product-old-price').textContent = product.old_price ? formatRupiah(product.old_price) : '';

            // Global variables for product detail modal carousel
            currentProductSlideIndex = 0;
            productSlidesLength = product.media ? product.media.length : 0;
            
            // Build carousel HTML
            let mediaCarouselHtml = '';
            if (product.media && product.media.length > 0) {
                let slidesHtml = '';
                let dotsHtml = '';
                
                product.media.forEach((path, idx) => {
                    // Check if path is relative upload path
                    const fullPath = path.startsWith('http') || path.startsWith('storage') ? '{{ asset('') }}' + path : path;
                    const isVideo = path.endsWith('.mp4') || path.endsWith('.webm') || path.endsWith('.ogg');
                    
                    slidesHtml += `
                        <div class="w-full h-full flex-shrink-0 relative flex items-center justify-center bg-black/85">
                            ${isVideo ? `
                                <video src="${fullPath}" class="w-full h-full object-contain" controls playsinline loop muted autoplay></video>
                            ` : `
                                <img src="${fullPath}" class="w-full h-full object-contain" loading="lazy">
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
                                <div class="flex items-center bg-black/40 border border-white/5 rounded-lg overflow-hidden font-mono">
                                    <button onclick="updateQty('${item.id}', -1)" class="px-2 py-1 text-gray-400 hover:text-white hover:bg-white/5 text-[10px] font-bold">-</button>
                                    <span class="px-2 text-[10px] font-bold text-white bg-black/20">${item.qty}</span>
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
                        <span class="line-clamp-1">${item.name} <span class="text-accent font-bold font-mono">x{{ $profile->id ?? '1' }}</span></span>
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
            let orderText = `*HALO KAK {{ strtoupper(htmlspecialchars($profile->short_name)) }}, SAYA INGIN MEMBELI PRODUK DI STORE PORTFOLIO:*\n\n`;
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
                    <div class="flex justify-between text-[9px]">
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
@endsection
