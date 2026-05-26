<?php
// admin/login.php
session_start();
require_once 'db.php';

// Fetch profile configuration
$stmtProfile = $pdo->query("SELECT * FROM `profile` WHERE `id` = 1 LIMIT 1");
$profile = $stmtProfile->fetch();

// Redirect if already logged in
if (isset($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM `admin_users` WHERE `username` = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = 'Kombinasi Username dan Password salah!';
        }
    } else {
        $error = 'Harap isi semua kolom!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔐 Login Dekripsi Terminal Admin - <?php echo htmlspecialchars($profile['name'] ?? 'Rendika Adji Putra'); ?></title>
    
    <!-- Google Typography & Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&family=Space+Grotesk:wght@400;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    
    <!-- Tailwind CSS Engine CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                        secondary: '#06b6d4',
                        accent: '#f43f5e'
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
            --color-surface-border: rgba(255, 255, 255, 0.09);
            --theme-primary: #8b5cf6;
            --theme-secondary: #00f0ff;
            --theme-accent: #ff007f;
        }

        body {
            background-color: var(--color-bg);
            background-image: 
                radial-gradient(at 0% 0%, rgba(139, 92, 246, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(0, 240, 255, 0.15) 0px, transparent 50%),
                radial-gradient(at 50% 50%, rgba(255, 0, 127, 0.1) 0px, transparent 50%);
            background-attachment: fixed;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-panel {
            background: var(--color-surface);
            backdrop-filter: blur(30px);
            -webkit-backdrop-filter: blur(30px);
            border: 1px solid var(--color-surface-border);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
        }

        .shadow-glow-primary {
            box-shadow: 0 0 25px rgba(139, 92, 246, 0.45);
        }

        .shadow-glow-secondary {
            box-shadow: 0 0 25px rgba(0, 240, 255, 0.45);
        }

        .shadow-glow-accent {
            box-shadow: 0 0 25px rgba(255, 0, 127, 0.45);
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">

    <!-- Glowing Background Blob (Super Bright & Colorful) -->
    <div class="fixed -top-40 -left-40 w-96 h-96 bg-purple-500 rounded-full mix-blend-screen filter blur-[120px] opacity-40 animate-pulse pointer-events-none"></div>
    <div class="fixed top-1/3 -right-20 w-96 h-96 bg-pink-500 rounded-full mix-blend-screen filter blur-[120px] opacity-40 animate-pulse pointer-events-none" style="animation-delay: 2s;"></div>
    <div class="fixed -bottom-40 left-1/3 w-96 h-96 bg-cyan-500 rounded-full mix-blend-screen filter blur-[120px] opacity-40 pointer-events-none" style="animation-delay: 4s;"></div>

    <!-- Login Card Container (Dark neon Glassmorphism) -->
    <div class="w-full max-w-md glass-panel p-8 rounded-3xl z-10 transform scale-100 transition-all duration-500 hover:shadow-2xl hover:border-white/20 relative overflow-hidden group">
        <div class="absolute top-0 left-0 w-full h-[3px] bg-gradient-to-r from-purple-500 via-pink-500 to-cyan-500 animate-pulse"></div>
        
        <div class="flex flex-col items-center text-center space-y-3 mb-8">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-600 via-pink-500 to-cyan-400 flex items-center justify-center text-white shadow-glow-primary transition-transform duration-500 group-hover:rotate-12">
                <span class="material-symbols-outlined text-4xl">terminal</span>
            </div>
            <div>
                <span class="font-mono text-xs text-transparent bg-clip-text bg-gradient-to-r from-pink-400 via-purple-400 to-cyan-400 font-black uppercase tracking-widest">KONSOL KREDENSIAL</span>
                <h1 class="font-display font-black text-2xl text-white tracking-tight mt-1">Terminal Admin</h1>
                <p class="text-xs text-gray-400 font-sans mt-1">Gunakan username dan kata sandi Anda untuk memverifikasi kunci sesi.</p>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 text-xs px-4 py-3 rounded-2xl mb-6 flex items-center gap-2.5 font-sans leading-normal">
                <span class="material-symbols-outlined text-sm flex-shrink-0">gpp_bad</span>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <!-- Form Submit -->
        <form method="POST" action="" class="space-y-5">
            <div class="flex flex-col gap-1.5">
                <label class="font-mono text-[10px] text-gray-300 uppercase tracking-widest font-bold">Username</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg">person</span>
                    <input required type="text" name="username" class="w-full bg-black/40 border border-white/10 text-white rounded-2xl pl-11 pr-4 py-3 text-xs outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/20 transition-all font-sans" placeholder="admin" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"/>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="font-mono text-[10px] text-gray-300 uppercase tracking-widest font-bold">Password</label>
                <div class="relative">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-lg">lock</span>
                    <input required type="password" name="password" class="w-full bg-black/40 border border-white/10 text-white rounded-2xl pl-11 pr-4 py-3 text-xs outline-none focus:border-purple-500 focus:ring-1 focus:ring-purple-500/20 transition-all font-sans" placeholder="••••••••" />
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="w-full bg-gradient-to-r from-purple-600 via-pink-500 to-cyan-500 hover:from-cyan-500 hover:via-pink-500 hover:to-purple-600 text-white py-3.5 rounded-2xl font-display font-bold text-xs tracking-wider uppercase transition-all duration-300 hover:scale-[1.02] active:scale-[0.98] shadow-glow-primary hover:shadow-glow-secondary cursor-pointer flex justify-center items-center gap-1.5">
                    Dekripsi Kunci <span class="material-symbols-outlined text-sm">verified_user</span>
                </button>
            </div>
        </form>

        <!-- Footer Back Link -->
        <div class="mt-8 text-center border-t border-white/5 pt-4">
            <a href="../" class="inline-flex items-center gap-1 text-xs text-gray-400 hover:text-white transition-colors font-mono">
                <span class="material-symbols-outlined text-xs">arrow_back</span> Kembali Ke Portofolio
            </a>
        </div>
    </div>

</body>
</html>
