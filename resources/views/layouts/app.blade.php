<!DOCTYPE html>
<html class="dark scroll-smooth overflow-x-hidden" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Premium Interactive Portfolio')</title>
    
    <!-- Google Fonts: Outfit for headlines, Plus Jakarta Sans for body, JetBrains Mono for code -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1" rel="stylesheet"/>
    
    <!-- Devicon for Tech Vector Logos -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@v2.15.1/devicon.min.css">
    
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

    @yield('content')

</body>
</html>
