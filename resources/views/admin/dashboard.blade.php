<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚡ Workspace Konsol Admin - {{ htmlspecialchars($profile->name) }}</title>
    
    <!-- Google Typography & Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&family=Space+Grotesk:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#8b5cf6',
                        secondary: '#00f0ff',
                        accent: '#ff007f'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                        mono: ['Space Grotesk', 'monospace']
                    }
                }
            }
        }
    </script>

    <style>
        :root {
            --color-bg: #070913;
            --color-surface: rgba(13, 17, 33, 0.7);
            --color-surface-border: rgba(255, 255, 255, 0.08);
            --theme-primary: #8b5cf6;
            --theme-secondary: #00f0ff;
            --theme-accent: #ff007f;
        }

        body {
            background-color: var(--color-bg);
            background-image: 
                radial-gradient(at 0% 0%, rgba(139, 92, 246, 0.12) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(0, 240, 255, 0.12) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(255, 0, 127, 0.08) 0px, transparent 50%);
            background-attachment: fixed;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-panel {
            background: var(--color-surface);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid var(--color-surface-border);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
        }

        .shadow-glow-primary {
            box-shadow: 0 0 25px rgba(139, 92, 246, 0.35);
        }

        .shadow-glow-secondary {
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.35);
        }

        .shadow-glow-accent {
            box-shadow: 0 0 25px rgba(255, 0, 127, 0.35);
        }

        /* Glass Input Styled Controls */
        .glass-input {
            background: rgba(7, 9, 19, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            border-color: #8b5cf6;
            box-shadow: 0 0 12px rgba(139, 92, 246, 0.35);
            background: rgba(7, 9, 19, 0.8);
        }
    </style>
</head>
<body class="font-sans text-gray-300 antialiased min-h-screen flex flex-col justify-between">

    <!-- Vibrant Animated Background Orbs (Colorful Neon Blobs) -->
    <div class="fixed -top-40 -left-40 w-96 h-96 bg-purple-500 rounded-full mix-blend-screen filter blur-[120px] opacity-35 animate-pulse pointer-events-none"></div>
    <div class="fixed top-1/3 -right-20 w-96 h-96 bg-pink-500 rounded-full mix-blend-screen filter blur-[120px] opacity-35 animate-pulse pointer-events-none" style="animation-delay: 2s;"></div>
    <div class="fixed -bottom-40 left-1/3 w-96 h-96 bg-cyan-500 rounded-full mix-blend-screen filter blur-[120px] opacity-35 pointer-events-none" style="animation-delay: 4s;"></div>

    <!-- Top Navigation Header -->
    <header class="border-b border-white/5 bg-slate-950/60 backdrop-blur-md sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-600 via-pink-500 to-cyan-400 flex items-center justify-center text-white shadow-glow-primary">
                    <span class="material-symbols-outlined text-xl">terminal</span>
                </div>
                <div>
                    <h1 class="font-display font-extrabold text-sm tracking-tight text-white flex items-center gap-1.5">
                        Konsol Workspace <span class="px-2 py-0.5 bg-purple-500/15 border border-purple-500/30 text-purple-400 font-mono text-[9px] uppercase font-bold rounded-lg">Admin</span>
                    </h1>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <span class="text-xs text-gray-400 font-mono hidden sm:inline">User: <strong class="text-white">{{ Auth::user()->username }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 text-red-400 px-3.5 py-1.5 rounded-xl font-display font-bold text-xs cursor-pointer transition-colors flex items-center gap-1.5">
                        Log Out <span class="material-symbols-outlined text-xs">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Workspace Area -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow space-y-6">
        
        <!-- PDO Event Messages / Toast Alerts -->
        @if (session('message'))
            <div id="status-alert-box" class="glass-panel px-5 py-4 rounded-2xl border-l-4 {{ session('msgType') === 'error' ? 'border-red-500 bg-red-500/10' : 'border-purple-500 bg-purple-500/10' }} flex items-center justify-between gap-3 shadow-md z-20">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined {{ session('msgType') === 'error' ? 'text-red-400' : 'text-purple-400' }} text-lg flex-shrink-0 animate-pulse">
                        {{ session('msgType') === 'error' ? 'gpp_bad' : 'done_all' }}
                    </span>
                    <span class="text-xs text-gray-200 font-sans font-semibold leading-normal">{!! session('message') !!}</span>
                </div>
                <button class="text-gray-400 hover:text-white cursor-pointer flex-shrink-0" onclick="document.getElementById('status-alert-box').remove()">
                    <span class="material-symbols-outlined text-xs">close</span>
                </button>
            </div>
        @endif

        <!-- Glass Panel Main Card -->
        <div class="glass-panel rounded-3xl overflow-hidden flex flex-col">
            
            <!-- Dashboard Tab Bar Header -->
            <div class="border-b border-white/5 bg-slate-950/40 px-6 py-2 flex items-center justify-between flex-wrap gap-2">
                <div class="flex border-b border-white/0 gap-2">
                    <button id="tab-admin-stats" onclick="switchAdminTab('stats')" class="px-4 py-3 border-b-2 border-primary text-white font-extrabold cursor-pointer transition-all flex items-center gap-1.5 text-xs font-display">
                        <span class="material-symbols-outlined text-sm">query_stats</span> Ringkasan Stats
                    </button>
                    <button id="tab-admin-store" onclick="switchAdminTab('store')" class="px-4 py-3 border-b-2 border-transparent text-gray-400 hover:text-white cursor-pointer transition-all flex items-center gap-1.5 text-xs font-display">
                        <span class="material-symbols-outlined text-sm">shopping_bag</span> Produk Store
                    </button>
                    <button id="tab-admin-projects" onclick="switchAdminTab('projects')" class="px-4 py-3 border-b-2 border-transparent text-gray-400 hover:text-white cursor-pointer transition-all flex items-center gap-1.5 text-xs font-display">
                        <span class="material-symbols-outlined text-sm">work</span> Proyek Unggulan
                    </button>
                    <button id="tab-admin-settings" onclick="switchAdminTab('settings')" class="px-4 py-3 border-b-2 border-transparent text-gray-400 hover:text-white cursor-pointer transition-all flex items-center gap-1.5 text-xs font-display">
                        <span class="material-symbols-outlined text-sm">settings_accessibility</span> Pengaturan Profil
                    </button>
                </div>

                <div class="py-2 inline-flex items-center gap-3">
                    <button onclick="triggerResetDatabase()" class="bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/20 px-3 py-1.5 rounded-xl font-mono text-[9px] uppercase tracking-wider font-bold cursor-pointer transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">restart_alt</span> Reset Seed Data
                    </button>
                    <a href="{{ route('home') }}" target="_blank" class="bg-purple-500/10 hover:bg-purple-500/20 text-purple-400 border border-purple-500/20 px-3 py-1.5 rounded-xl font-mono text-[9px] uppercase tracking-wider font-bold cursor-pointer transition-colors flex items-center gap-1">
                        Lihat Toko <span class="material-symbols-outlined text-xs">open_in_new</span>
                    </a>
                </div>
            </div>

            <!-- Dynamic Workspace Content Wrapper -->
            <div class="p-6">
                
                <!-- 1. STATS TAB CONTAINER -->
                <div id="pane-admin-stats" class="space-y-6">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                        <div class="bg-gradient-to-br from-purple-950/20 to-purple-900/5 border border-purple-500/20 p-5 rounded-2xl flex items-center justify-between shadow-glow-primary hover:border-purple-500/40 transition-all">
                            <div>
                                <h6 class="font-mono text-[9px] text-purple-400 uppercase tracking-widest font-bold">Total Produk</h6>
                                <span class="font-display font-black text-3xl text-white block mt-1">{{ count($products) }}</span>
                            </div>
                            <span class="material-symbols-outlined text-purple-400 text-3xl bg-purple-500/10 p-3 rounded-xl">shopping_bag</span>
                        </div>
                        <div class="bg-gradient-to-br from-cyan-950/20 to-cyan-900/5 border border-cyan-500/20 p-5 rounded-2xl flex items-center justify-between shadow-glow-secondary hover:border-cyan-500/40 transition-all">
                            <div>
                                <h6 class="font-mono text-[9px] text-cyan-400 uppercase tracking-widest font-bold">Total Proyek</h6>
                                <span class="font-display font-black text-3xl text-white block mt-1">{{ count($projects) }}</span>
                            </div>
                            <span class="material-symbols-outlined text-cyan-400 text-3xl bg-cyan-500/10 p-3 rounded-xl">work</span>
                        </div>
                        <div class="bg-gradient-to-br from-emerald-950/20 to-emerald-900/5 border border-emerald-500/20 p-5 rounded-2xl flex items-center justify-between shadow-glow-primary hover:border-emerald-500/40 transition-all">
                            <div>
                                <h6 class="font-mono text-[9px] text-emerald-400 uppercase tracking-widest font-bold">Pendapatan Simulasi</h6>
                                <span class="font-display font-black text-xl text-white block mt-2">Rp {{ number_format($simulatedRevenue, 0, ',', '.') }}</span>
                            </div>
                            <span class="material-symbols-outlined text-emerald-400 text-3xl bg-emerald-500/10 p-3 rounded-xl">payments</span>
                        </div>
                        <div class="bg-gradient-to-br from-pink-950/20 to-pink-900/5 border border-pink-500/20 p-5 rounded-2xl flex items-center justify-between shadow-glow-accent hover:border-pink-500/40 transition-all">
                            <div>
                                <h6 class="font-mono text-[9px] text-pink-400 uppercase tracking-widest font-bold">Status Database</h6>
                                <span class="font-display font-black text-xs text-white block mt-3 flex items-center gap-1.5 font-mono">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Active Eloquent
                                </span>
                            </div>
                            <span class="material-symbols-outlined text-pink-400 text-3xl bg-pink-500/10 p-3 rounded-xl">database</span>
                        </div>
                    </div>

                    <!-- Quick Profile Settings Shortcut Banner -->
                    <div class="bg-gradient-to-r from-purple-950/30 to-cyan-950/30 p-6 rounded-2xl border border-purple-500/20 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 relative overflow-hidden shadow-md">
                        <div class="space-y-1.5 relative z-10">
                            <h5 class="font-display font-extrabold text-white text-sm flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base text-purple-400">admin_panel_settings</span> Profil & Kredensial Administrator
                            </h5>
                            <p class="font-sans text-xs text-gray-400 leading-relaxed max-w-2xl">
                                Kelola bio, shortname, email hubung, file CV, serta username & password login administrator secara dynamic real-time di MySQL.
                            </p>
                        </div>
                        <button onclick="switchAdminTab('settings')" class="relative z-10 bg-gradient-to-r from-primary to-secondary hover:scale-[1.03] active:scale-[0.98] transition-all text-white font-display font-bold text-xs px-4 py-2.5 rounded-xl cursor-pointer shadow-glow-primary flex items-center gap-1.5">
                            Konfigurasi Profil <span class="material-symbols-outlined text-sm">settings_accessibility</span>
                        </button>
                    </div>
                </div>

                <!-- 2. STORE PRODUCTS TAB CONTAINER -->
                <div id="pane-admin-store" class="space-y-4 hidden">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="space-y-1">
                            <h5 class="font-display font-black text-white text-sm">Kelola Produk Premium Store</h5>
                            <p class="text-xs text-gray-400 leading-relaxed font-mono">Daftar produk terdaftar di database MySQL</p>
                        </div>
                        <button onclick="openFormForAdd('product')" class="bg-gradient-to-r from-primary to-secondary text-white font-display font-bold text-xs px-4 py-2.5 rounded-xl cursor-pointer shadow-glow-primary transition-all flex items-center gap-1.5 hover:scale-[1.02]">
                            Tambah Produk Baru <span class="material-symbols-outlined text-sm">add</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto bg-black/40 rounded-2xl border border-white/5 shadow-inner">
                        <table class="w-full min-w-[650px] text-left border-collapse border-spacing-0">
                            <thead>
                                <tr class="border-b border-white/10 bg-black/40 font-mono text-[10px] text-gray-400 uppercase tracking-widest font-black">
                                    <th class="px-4 py-3 w-12 text-center">No</th>
                                    <th class="px-4 py-3">Nama Produk</th>
                                    <th class="px-4 py-3">Kategori</th>
                                    <th class="px-4 py-3 w-36">Harga Aktif</th>
                                    <th class="px-4 py-3 w-28 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($products->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-gray-500 font-mono text-xs">Belum ada produk store premium terdaftar.</td>
                                    </tr>
                                @else
                                    @php $no=1; @endphp
                                    @foreach ($products as $p)
                                        <tr class="border-b border-white/5 hover:bg-white/5 transition-all text-xs font-mono text-gray-300">
                                            <td class="px-4 py-3.5 text-center text-gray-500">{{ $no++ }}</td>
                                            <td class="px-4 py-3.5 font-sans font-bold text-white">{{ $p->name }}</td>
                                            <td class="px-4 py-3.5 text-accent font-semibold">{{ $p->category }}</td>
                                            <td class="px-4 py-3.5 text-cyan-400 font-black">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                                            <td class="px-4 py-3.5 text-right">
                                                <div class="inline-flex gap-2">
                                                    <button onclick="openFormForEdit('product', '{{ $p->id }}')" class="w-8 h-8 rounded-lg bg-primary/15 hover:bg-primary/25 border border-primary/20 text-primary flex items-center justify-center cursor-pointer transition-colors" title="Edit Produk">
                                                        <span class="material-symbols-outlined text-sm">edit</span>
                                                    </button>
                                                    <button onclick="triggerDeleteProduct('{{ $p->id }}', '{{ addslashes($p->name) }}')" class="w-8 h-8 rounded-lg bg-red-500/10 hover:bg-red-500/25 border border-red-500/20 text-red-400 flex items-center justify-center cursor-pointer transition-colors" title="Hapus Produk">
                                                        <span class="material-symbols-outlined text-sm">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. FEATURED PROJECTS TAB CONTAINER -->
                <div id="pane-admin-projects" class="space-y-4 hidden">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="space-y-1">
                            <h5 class="font-display font-black text-white text-sm">Kelola Proyek Unggulan</h5>
                            <p class="text-xs text-gray-400 leading-relaxed font-mono">Daftar proyek aktif terdaftar di database MySQL</p>
                        </div>
                        <button onclick="openFormForAdd('project')" class="bg-gradient-to-r from-primary to-secondary text-white font-display font-bold text-xs px-4 py-2.5 rounded-xl cursor-pointer shadow-glow-primary transition-all flex items-center gap-1.5 hover:scale-[1.02]">
                            Tambah Proyek Baru <span class="material-symbols-outlined text-sm">add</span>
                        </button>
                    </div>

                    <div class="overflow-x-auto bg-black/40 rounded-2xl border border-white/5 shadow-inner">
                        <table class="w-full min-w-[650px] text-left border-collapse border-spacing-0">
                            <thead>
                                <tr class="border-b border-white/10 bg-black/40 font-mono text-[10px] text-gray-400 uppercase tracking-widest font-black">
                                    <th class="px-4 py-3 w-12 text-center">No</th>
                                    <th class="px-4 py-3">Nama Proyek</th>
                                    <th class="px-4 py-3">Subtag Label</th>
                                    <th class="px-4 py-3 w-32">Kategori Tag</th>
                                    <th class="px-4 py-3 w-28 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($projects->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-gray-500 font-mono text-xs">Belum ada proyek unggulan terdaftar.</td>
                                    </tr>
                                @else
                                    @php $no=1; @endphp
                                    @foreach ($projects as $proj)
                                        <tr class="border-b border-white/5 hover:bg-white/5 transition-all text-xs font-mono text-gray-300">
                                            <td class="px-4 py-3.5 text-center text-gray-500">{{ $no++ }}</td>
                                            <td class="px-4 py-3.5 font-sans font-bold text-white">{{ $proj->title }}</td>
                                            <td class="px-4 py-3.5 text-accent font-semibold">{{ $proj->tag }}</td>
                                            <td class="px-4 py-3.5 text-primary font-bold uppercase">{{ $proj->category_tag }}</td>
                                            <td class="px-4 py-3.5 text-right">
                                                <div class="inline-flex gap-2">
                                                    <button onclick="openFormForEdit('project', '{{ $proj->id }}')" class="w-8 h-8 rounded-lg bg-primary/15 hover:bg-primary/25 border border-primary/20 text-primary flex items-center justify-center cursor-pointer transition-colors" title="Edit Proyek">
                                                        <span class="material-symbols-outlined text-sm">edit</span>
                                                    </button>
                                                    <button onclick="triggerDeleteProject('{{ $proj->id }}', '{{ addslashes($proj->title) }}')" class="w-8 h-8 rounded-lg bg-red-500/10 hover:bg-red-500/25 border border-red-500/20 text-red-400 flex items-center justify-center cursor-pointer transition-colors" title="Hapus Proyek">
                                                        <span class="material-symbols-outlined text-sm">delete</span>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 4. PROFILE & ACCOUNT SETTINGS TAB CONTAINER -->
                <div id="pane-admin-settings" class="space-y-6 hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                        
                        <!-- Left Column: Profile Settings Form -->
                        <div class="lg:col-span-7 glass-panel p-6 rounded-2xl border border-white/5 space-y-4">
                            <div class="space-y-1 pb-3 border-b border-white/5">
                                <h5 class="font-display font-black text-white text-sm flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-primary text-base">face</span> Konfigurasi Profil Pengembang
                                </h5>
                                <p class="text-[10px] text-gray-400 font-mono">Kelola identitas, deskripsi biodata, dan nama CV berkas di database</p>
                            </div>
                            
                            <form method="POST" action="{{ route('admin.profile.save') }}" enctype="multipart/form-data" class="space-y-4 text-xs font-mono">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Nama Lengkap</label>
                                        <input required type="text" name="name" value="{{ $profile->name }}" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Nama Pendek / Alias</label>
                                        <input required type="text" name="short_name" value="{{ $profile->short_name }}" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Pekerjaan / Peran Utama</label>
                                        <input required type="text" name="role" value="{{ $profile->role }}" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Alamat Email Hubung</label>
                                        <input required type="email" name="email" value="{{ $profile->email }}" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Upload Foto Profil (Avatar Baru)</label>
                                        <div class="flex items-center gap-3">
                                            @if (!empty($profile->avatar))
                                                <img src="{{ asset($profile->avatar) }}" class="w-10 h-10 rounded-xl border border-white/15 object-cover flex-shrink-0" />
                                            @endif
                                            <input type="file" name="avatar_file" accept="image/*" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-3 py-2 text-white font-sans outline-none focus:border-primary text-xs cursor-pointer file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary/20 file:text-primary file:cursor-pointer hover:file:bg-primary/35" />
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Upload File CV (Resume Baru)</label>
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-purple-400 text-lg flex-shrink-0">description</span>
                                            <div class="flex-grow min-w-0">
                                                <input type="file" name="cv_file" accept=".pdf,.doc,.docx,.zip,.rar" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-3 py-2 text-white font-sans outline-none focus:border-primary text-xs cursor-pointer file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary/20 file:text-primary file:cursor-pointer hover:file:bg-primary/35" />
                                                <div class="text-[9px] text-gray-500 font-sans mt-0.5 truncate">Aktif: {{ basename($profile->cv_name) }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Deskripsi Biodata (Bio)</label>
                                    <textarea required name="bio" rows="4" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary resize-none">{{ $profile->bio }}</textarea>
                                </div>

                                <button type="submit" class="w-full bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-xl font-display font-bold text-xs shadow-glow-primary hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer flex justify-center items-center gap-1.5">
                                    Perbarui Pengaturan Profil <span class="material-symbols-outlined text-xs">save</span>
                                </button>
                            </form>
                        </div>

                        <!-- Right Column: Account Credentials Settings Form -->
                        <div class="lg:col-span-5 glass-panel p-6 rounded-2xl border border-white/5 flex flex-col justify-between space-y-6">
                            <div class="space-y-4">
                                <div class="space-y-1 pb-3 border-b border-white/5">
                                    <h5 class="font-display font-black text-white text-sm flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-secondary text-base">admin_panel_settings</span> Kredensial Administrator
                                    </h5>
                                    <p class="text-[10px] text-gray-400 font-mono">Ubah username dan password login konsol</p>
                                </div>
                                
                                <form method="POST" action="{{ route('admin.account.save') }}" class="space-y-4 text-xs font-mono">
                                    @csrf
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Username Baru</label>
                                        <input required type="text" name="username" value="{{ Auth::user()->username }}" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-secondary" />
                                    </div>

                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Password Baru (Kosongkan jika tidak diubah)</label>
                                        <input type="password" name="new_password" placeholder="••••••••" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-secondary" />
                                    </div>

                                    <div class="flex flex-col gap-1.5 pt-2 border-t border-white/5">
                                        <label class="text-accent font-bold uppercase tracking-wider text-[9px] flex items-center gap-1">
                                            <span class="material-symbols-outlined text-xs">lock</span> Masukkan Password Saat Ini (Konfirmasi Keamanan)
                                        </label>
                                        <input required type="password" name="current_password" placeholder="••••••••" class="glass-input w-full bg-black/40 border border-accent/25 focus:border-accent rounded-xl px-4 py-2.5 text-white font-sans outline-none" />
                                    </div>

                                    <button type="submit" class="w-full bg-gradient-to-r from-secondary to-accent text-white py-3 rounded-xl font-display font-bold text-xs shadow-glow-secondary hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer flex justify-center items-center gap-1.5">
                                        Simpan Kredensial Baru <span class="material-symbols-outlined text-xs">key</span>
                                    </button>
                                </form>
                            </div>
                            
                            <!-- Information Warning Banner -->
                            <div class="bg-amber-500/5 border border-amber-500/20 p-4 rounded-xl flex gap-3 text-left">
                                <span class="material-symbols-outlined text-amber-400 text-lg flex-shrink-0">warning</span>
                                <div class="space-y-1">
                                    <h6 class="font-sans font-bold text-white text-[10px]">Catatan Keamanan Penting</h6>
                                    <p class="font-sans text-[9px] text-gray-400 leading-normal">
                                        Mengubah password administrator akan memperbarui hash Bcrypt langsung di database. Pastikan Anda mengingat kredensial baru sebelum menutup session browser.
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <!-- Absolute Hidden Global Action Forms for Delete & Reset Operations -->
    <form id="global-delete-form" method="POST" action="">
        @csrf
        <input type="hidden" name="_method" value="POST" id="g-method">
        <input type="hidden" name="id" id="g-id" value="" />
    </form>

    <!-- ---------------------------------------------------- -->
    <!-- GLASSMORPHIC DRAWER MODAL FORM (ADD & EDIT WORKSPACE)-->
    <!-- ---------------------------------------------------- -->
    <div id="admin-form-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm hidden transition-all duration-300">
        <div id="admin-form-card" class="glass-panel w-full max-w-2xl rounded-3xl overflow-hidden shadow-2xl border border-white/10 transform scale-95 transition-all duration-300 max-h-[90vh] flex flex-col">
            
            <div class="absolute top-0 left-0 w-full h-[3px] bg-gradient-to-r from-primary via-accent to-secondary animate-pulse"></div>
            
            <!-- Modal Title Header -->
            <div class="px-6 py-4 border-b border-white/5 bg-black/30 flex items-center justify-between">
                <h5 id="admin-form-title" class="font-display font-black text-sm text-white flex items-center gap-1.5">
                    <!-- Set via JS -->
                </h5>
                <button class="text-gray-400 hover:text-white cursor-pointer" onclick="closeAdminFormModal()">
                    <span class="material-symbols-outlined text-lg">close</span>
                </button>
            </div>

            <!-- Modal Body Scrollable Form Container -->
            <form id="admin-crud-form" method="POST" action="" enctype="multipart/form-data" class="flex-grow overflow-y-auto p-6 space-y-4">
                @csrf
                <input type="hidden" name="is_edit" id="f-isedit-input" value="0" />

                <div id="admin-form-fields-container" class="space-y-4 text-xs">
                    <!-- Populated Dynamically via Javascript Build -->
                </div>

                <div class="flex gap-4 pt-4 border-t border-white/5 text-xs font-mono">
                    <button type="submit" class="flex-grow bg-gradient-to-r from-primary via-accent to-secondary text-white py-3 rounded-xl font-display font-bold text-xs shadow-glow-primary hover:scale-[1.01] active:scale-[0.99] transition-all cursor-pointer flex justify-center items-center gap-1.5">
                        Simpan Perubahan <span class="material-symbols-outlined text-xs">save</span>
                    </button>
                    <button type="button" class="px-5 bg-white/5 hover:bg-white/10 text-gray-300 border border-white/10 py-3 rounded-xl font-display font-semibold text-xs cursor-pointer transition-all" onclick="closeAdminFormModal()">Tutup</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bottom Copyright -->
    <footer class="border-t border-white/5 py-4 text-center text-[10px] text-gray-500 font-mono">
        &copy; {{ date('Y') }} {{ htmlspecialchars($profile->name) }}. Built with Laravel 13 & consistent Cyber Theme.
    </footer>

    <!-- Local dynamic maps passed from PHP to JavaScript to build form values on the fly -->
    <script>
        const storeProducts = @json($products->keyBy('id'));
        const projectBlueprints = @json($projects->keyBy('id'));
        
        let activeAdminTab = 'stats';
        let currentEditingItem = null;

        // Switch workspace tabs on client
        function switchAdminTab(tabName) {
            activeAdminTab = tabName;
            
            const tabs = ['stats', 'store', 'projects', 'settings'];
            tabs.forEach(t => {
                const btn = document.getElementById(`tab-admin-${t}`);
                const pane = document.getElementById(`pane-admin-${t}`);
                
                if (t === tabName) {
                    btn.className = "px-4 py-3 border-b-2 border-primary text-white font-extrabold cursor-pointer transition-all flex items-center gap-1.5 text-xs font-display";
                    pane.classList.remove('hidden');
                } else {
                    btn.className = "px-4 py-3 border-b-2 border-transparent text-gray-400 hover:text-white cursor-pointer transition-all flex items-center gap-1.5 text-xs font-display";
                    pane.classList.add('hidden');
                }
            });
        }

        // Trigger safe database reset
        function triggerResetDatabase() {
            if (confirm("Apakah Anda yakin ingin mengembalikan seluruh produk & proyek ke data bawaan pabrik? Ini akan menghapus semua modifikasi saat ini.")) {
                const form = document.getElementById('global-delete-form');
                form.action = "{{ route('admin.database.reset') }}";
                document.getElementById('g-method').value = 'POST';
                form.submit();
            }
        }

        // Trigger product deletion
        function triggerDeleteProduct(id, name) {
            if (confirm("Apakah Anda yakin ingin menghapus produk '" + name + "' secara permanen dari database MySQL?")) {
                const form = document.getElementById('global-delete-form');
                form.action = "{{ route('admin.product.delete', ':id') }}".replace(':id', id);
                document.getElementById('g-method').value = 'POST';
                document.getElementById('g-id').value = id;
                form.submit();
            }
        }

        // Trigger project deletion
        function triggerDeleteProject(id, title) {
            if (confirm("Apakah Anda yakin ingin menghapus proyek '" + title + "' secara permanen dari database MySQL?")) {
                const form = document.getElementById('global-delete-form');
                form.action = "{{ route('admin.project.delete', ':id') }}".replace(':id', id);
                document.getElementById('g-method').value = 'POST';
                document.getElementById('g-id').value = id;
                form.submit();
            }
        }

        // Open Modal Add Action
        function openFormForAdd(type) {
            currentEditingItem = { type: type, id: null };
            
            const titleEl = document.getElementById('admin-form-title');
            titleEl.innerHTML = `<span class="material-symbols-outlined text-primary text-base">add_circle</span> Tambah ${type === 'product' ? 'Produk Baru' : 'Proyek Baru'}`;
            
            const formEl = document.getElementById('admin-crud-form');
            formEl.action = type === 'product' ? "{{ route('admin.product.save') }}" : "{{ route('admin.project.save') }}";
            document.getElementById('f-isedit-input').value = '0';
            
            buildFormFields(type, null);
            openAdminFormModal();
        }

        // Open Modal Edit Action (Dynamic Populate)
        function openFormForEdit(type, id) {
            currentEditingItem = { type: type, id: id };
            
            const titleEl = document.getElementById('admin-form-title');
            titleEl.innerHTML = `<span class="material-symbols-outlined text-primary text-base">edit</span> Edit ${type === 'product' ? 'Produk' : 'Proyek'}`;
            
            const formEl = document.getElementById('admin-crud-form');
            formEl.action = type === 'product' ? "{{ route('admin.product.save') }}" : "{{ route('admin.project.save') }}";
            document.getElementById('f-isedit-input').value = '1';
            
            const data = type === 'product' ? storeProducts[id] : projectBlueprints[id];
            buildFormFields(type, data);
            openAdminFormModal();
        }

        function openAdminFormModal() {
            const modal = document.getElementById('admin-form-modal');
            const card = document.getElementById('admin-form-card');
            modal.classList.remove('hidden');
            setTimeout(() => card.classList.remove('scale-95'), 50);
        }

        function closeAdminFormModal() {
            const modal = document.getElementById('admin-form-modal');
            const card = document.getElementById('admin-form-card');
            card.classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 250);
        }

        let currentMediaList = [];

        function renderMediaPreviews() {
            const container = document.getElementById('media-preview-container');
            if (!container) return;
            
            let html = '';
            currentMediaList.forEach((mediaPath, index) => {
                const isVideo = mediaPath.endsWith('.mp4') || mediaPath.endsWith('.webm') || mediaPath.endsWith('.ogg');
                const fullPath = mediaPath.startsWith('http') || mediaPath.startsWith('storage') ? '{{ asset('') }}' + mediaPath : '{{ asset('') }}' + mediaPath;
                html += `
                    <div class="relative group aspect-video rounded-xl overflow-hidden border border-white/10 bg-black/40">
                        ${isVideo ? `
                            <video src="${fullPath}" class="w-full h-full object-cover" muted></video>
                            <span class="absolute bottom-1 right-1 bg-black/75 px-1 py-0.5 rounded text-[8px] font-mono text-white uppercase font-bold">Video</span>
                        ` : `
                            <img src="${fullPath}" class="w-full h-full object-cover">
                        `}
                        <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                            <button type="button" onclick="removeExistingMedia(${index})" class="w-8 h-8 rounded-lg bg-red-500 hover:bg-red-600 text-white flex items-center justify-center transition-colors cursor-pointer" title="Hapus Media">
                                <span class="material-symbols-outlined text-sm">delete</span>
                            </button>
                        </div>
                        <input type="hidden" name="existing_media[]" value="${mediaPath}">
                    </div>
                `;
            });
            container.innerHTML = html;
        }

        function removeExistingMedia(index) {
            currentMediaList.splice(index, 1);
            renderMediaPreviews();
        }

        function previewNewMedia(event) {
            const files = event.target.files;
            const container = document.getElementById('new-media-preview-container');
            if (!container) return;
            
            let html = '';
            if (files.length > 0) {
                html += `
                    <div class="col-span-3 text-[10px] text-accent font-bold uppercase tracking-wider font-mono mt-1">File Baru yang Akan Diupload:</div>
                `;
                Array.from(files).forEach((file, index) => {
                    const objectUrl = URL.createObjectURL(file);
                    const isVideo = file.type.startsWith('video/');
                    html += `
                        <div class="relative group aspect-video rounded-xl overflow-hidden border border-accent/20 bg-black/40">
                            ${isVideo ? `
                                <video src="${objectUrl}" class="w-full h-full object-cover" muted></video>
                                <span class="absolute bottom-1 right-1 bg-black/75 px-1 py-0.5 rounded text-[8px] font-mono text-white uppercase font-bold">Video</span>
                            ` : `
                                <img src="${objectUrl}" class="w-full h-full object-cover">
                            `}
                            <span class="absolute top-1 left-1 bg-accent text-white px-1.5 py-0.5 rounded-[5px] text-[8px] font-mono uppercase font-black">Baru</span>
                        </div>
                    `;
                });
            }
            container.innerHTML = html;
        }

        function buildFormFields(type, data) {
            const container = document.getElementById('admin-form-fields-container');
            let html = '';

            if (type === 'product') {
                currentMediaList = data && data.media ? [...data.media] : [];
                html = `
                    <div class="grid grid-cols-2 gap-4 font-mono">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">ID Produk (Kunci Unik)</label>
                            <input required type="text" name="id" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="prod-custom-id" value="${data ? data.id : 'prod-' + Date.now().toString().slice(-5)}" ${data ? 'readonly bg-black/40 opacity-60' : ''}/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Lencana / Badge</label>
                            <select name="badge" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="Best Seller" ${data && data.badge === 'Best Seller' ? 'selected' : (!data ? 'selected' : '')}>Best Seller</option>
                                <option value="New Release" ${data && data.badge === 'New Release' ? 'selected' : ''}>New Release</option>
                                <option value="Recommended" ${data && data.badge === 'Recommended' ? 'selected' : ''}>Recommended</option>
                                <option value="Limited Slots" ${data && data.badge === 'Limited Slots' ? 'selected' : ''}>Limited Slots</option>
                                <option value="Live & Secure" ${data && data.badge === 'Live & Secure' ? 'selected' : ''}>Live & Secure</option>
                                <option value="Popular" ${data && data.badge === 'Popular' ? 'selected' : ''}>Popular</option>
                                <option value="Featured" ${data && data.badge === 'Featured' ? 'selected' : ''}>Featured</option>
                                <option value="Hot Deal" ${data && data.badge === 'Hot Deal' ? 'selected' : ''}>Hot Deal</option>
                                <option value="Beta Version" ${data && data.badge === 'Beta Version' ? 'selected' : ''}>Beta Version</option>
                                <option value="Stable" ${data && data.badge === 'Stable' ? 'selected' : ''}>Stable</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1 font-mono">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Nama Produk</label>
                        <input required type="text" name="name" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Laravel Premium Boilerplate" value="${data ? escapeHtml(data.name) : ''}"/>
                    </div>

                    <div class="grid grid-cols-2 gap-4 font-mono">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Kategori</label>
                            <input required type="text" name="category" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Laravel Backend" value="${data ? escapeHtml(data.category) : ''}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Material Ikon Google</label>
                            <select name="icon" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="developer_board" ${data && data.icon === 'developer_board' ? 'selected' : (!data ? 'selected' : '')}>developer_board (Microchip)</option>
                                <option value="shopping_bag" ${data && data.icon === 'shopping_bag' ? 'selected' : ''}>shopping_bag (Bag)</option>
                                <option value="qr_code_scanner" ${data && data.icon === 'qr_code_scanner' ? 'selected' : ''}>qr_code_scanner (Scan)</option>
                                <option value="smart_toy" ${data && data.icon === 'smart_toy' ? 'selected' : ''}>smart_toy (Robot)</option>
                                <option value="web" ${data && data.icon === 'web' ? 'selected' : ''}>web (Browser)</option>
                                <option value="terminal" ${data && data.icon === 'terminal' ? 'selected' : ''}>terminal (Command Line)</option>
                                <option value="database" ${data && data.icon === 'database' ? 'selected' : ''}>database (Storage)</option>
                                <option value="security" ${data && data.icon === 'security' ? 'selected' : ''}>security (Shield)</option>
                                <option value="code" ${data && data.icon === 'code' ? 'selected' : ''}>code (Brackets)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 font-mono">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Harga Aktif (Rupiah)</label>
                            <input required type="number" name="price" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans font-bold text-cyan-400" placeholder="249000" value="${data ? data.price : '0'}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Harga Asli (Coret)</label>
                            <input type="number" name="old_price" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans text-gray-400" placeholder="399000" value="${data && data.old_price ? data.old_price : '0'}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Aksen Warna Sorot</label>
                            <select name="color" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="text-primary" ${data && data.color === 'text-primary' ? 'selected' : (!data ? 'selected' : '')}>Ungu (Primary)</option>
                                <option value="text-secondary" ${data && data.color === 'text-secondary' ? 'selected' : ''}>Cyan (Secondary)</option>
                                <option value="text-accent" ${data && data.color === 'text-accent' ? 'selected' : ''}>Pink (Accent)</option>
                                <option value="text-red-500" ${data && data.color === 'text-red-500' ? 'selected' : ''}>Merah (Danger)</option>
                                <option value="text-emerald-400" ${data && data.color === 'text-emerald-400' ? 'selected' : ''}>Hijau (Success)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1 font-mono">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Upload Gambar &amp; Video Preview Baru</label>
                        <input type="file" name="media_files[]" multiple accept="image/*,video/*" onchange="previewNewMedia(event)" class="glass-input w-full rounded-xl px-3 py-2 text-white font-sans outline-none cursor-pointer file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary/20 file:text-primary hover:file:bg-primary/35"/>
                    </div>

                    <!-- Media Existing Manager grid -->
                    <div class="grid grid-cols-3 gap-3" id="media-preview-container">
                        <!-- Loaded via renderMediaPreviews() -->
                    </div>
                    
                    <div class="grid grid-cols-3 gap-3" id="new-media-preview-container">
                        <!-- Loaded dynamically from upload preview -->
                    </div>

                    <div class="flex flex-col gap-1 font-mono">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Deskripsi Singkat Produk</label>
                        <textarea required name="description" rows="3" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans resize-none" placeholder="Boilerplate Laravel terstruktur dengan arsitektur Repository-Service...">${data ? escapeHtml(data.description) : ''}</textarea>
                    </div>

                    <div class="flex flex-col gap-1 font-mono">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Fitur / Deliverables (Satu baris per item)</label>
                        <textarea required name="deliverables" rows="4" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans resize-none" placeholder="Full Source Code Laravel 11\nAuthentication Ready (JWT & Sanctum API)\nRepository-Service Clean Architecture Pattern">${data && data.deliverables ? data.deliverables.join('\n') : ''}</textarea>
                    </div>
                `;
            } else if (type === 'project') {
                currentMediaList = data && data.media ? [...data.media] : [];
                html = `
                    <div class="grid grid-cols-2 gap-4 font-mono">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">ID Proyek (Kunci Unik)</label>
                            <input required type="text" name="id" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="laravel-mig" value="${data ? data.id : 'proj-' + Date.now().toString().slice(-5)}" ${data ? 'readonly bg-black/40 opacity-60' : ''}/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Label Badge (Status/Tech)</label>
                            <input required type="text" name="badge" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Live & Secure" value="${data ? escapeHtml(data.badge) : 'Live & Secure'}"/>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 font-mono">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Judul Proyek</label>
                            <input required type="text" name="title" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Migrasi Website PHP ke Laravel MVC" value="${data ? escapeHtml(data.title) : ''}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Subtag Label</label>
                            <input required type="text" name="tag" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Web Security & Re-engineering" value="${data ? escapeHtml(data.tag) : ''}"/>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-4 font-mono">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Kategori Filter</label>
                            <select name="category_tag" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="web" ${data && data.category_tag === 'web' ? 'selected' : (!data ? 'selected' : '')}>Web &amp; Backend (web)</option>
                                <option value="ai" ${data && data.category_tag === 'ai' ? 'selected' : ''}>Computer Vision / AI (ai)</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Material Ikon Google</label>
                            <select name="icon" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="security" ${data && data.icon === 'security' ? 'selected' : (!data ? 'selected' : '')}>security (Shield)</option>
                                <option value="qr_code_scanner" ${data && data.icon === 'qr_code_scanner' ? 'selected' : ''}>qr_code_scanner (Scan)</option>
                                <option value="web" ${data && data.icon === 'web' ? 'selected' : ''}>web (Browser)</option>
                                <option value="terminal" ${data && data.icon === 'terminal' ? 'selected' : ''}>terminal (Command Line)</option>
                                <option value="database" ${data && data.icon === 'database' ? 'selected' : ''}>database (Storage)</option>
                                <option value="code" ${data && data.icon === 'code' ? 'selected' : ''}>code (Brackets)</option>
                                <option value="smart_toy" ${data && data.icon === 'smart_toy' ? 'selected' : ''}>smart_toy (Robot)</option>
                                <option value="analytics" ${data && data.icon === 'analytics' ? 'selected' : ''}>analytics (Stats)</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Aksen Warna Sorot</label>
                            <select name="color" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="text-primary" ${data && data.color === 'text-primary' ? 'selected' : (!data ? 'selected' : '')}>Ungu (Primary)</option>
                                <option value="text-secondary" ${data && data.color === 'text-secondary' ? 'selected' : ''}>Cyan (Secondary)</option>
                                <option value="text-accent" ${data && data.color === 'text-accent' ? 'selected' : ''}>Pink (Accent)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1 font-mono">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Upload Gambar &amp; Video Preview Baru</label>
                        <input type="file" name="media_files[]" multiple accept="image/*,video/*" onchange="previewNewMedia(event)" class="glass-input w-full rounded-xl px-3 py-2 text-white font-sans outline-none cursor-pointer file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary/20 file:text-primary hover:file:bg-primary/35"/>
                    </div>

                    <div class="grid grid-cols-3 gap-3" id="media-preview-container">
                        <!-- Loaded via renderMediaPreviews() -->
                    </div>
                    
                    <div class="grid grid-cols-3 gap-3" id="new-media-preview-container">
                        <!-- Loaded dynamically from upload preview -->
                    </div>

                    <div class="flex flex-col gap-1 font-mono">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Deskripsi Naratif Proyek</label>
                        <textarea required name="description" rows="3" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans resize-none" placeholder="Mengubah web legacy berstruktur skripting terurai PHP lama...">${data ? escapeHtml(data.desc_text) : ''}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 font-mono">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Teknologi Terpakai (Pisahkan dengan koma)</label>
                            <input required type="text" name="tech" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Laravel, PHP 8, MySQL" value="${data && data.tech ? data.tech.join(', ') : ''}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Alur Keamanan (Security Flow)</label>
                            <input required type="text" name="flow" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="User -> Route Middleware -> Controller -> DB Shield" value="${data ? escapeHtml(data.flow) : ''}"/>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1 font-mono">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Spesifikasi Detail (Satu baris per 'Key: Value')</label>
                        <textarea required name="specs" rows="3" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans resize-none" placeholder="Paradigma: Model View Controller (MVC)\nDatabase: MySQL Migration with Eloquent ORM">${data && data.specs ? data.specs.map(s => s.k + ': ' + s.v).join('\n') : ''}</textarea>
                    </div>
                `;
            }

            container.innerHTML = html;
            renderMediaPreviews();
        }

        // Helper escape special characters in html
        function escapeHtml(text) {
            if (!text) return '';
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }
    </script>
</body>
</html>
