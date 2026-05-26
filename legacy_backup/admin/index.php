<?php
// admin/index.php
session_start();
require_once 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$msgType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // 1. RESET DATABASE TO SEED
    if ($action === 'reset_db') {
        try {
            $pdo->exec("TRUNCATE TABLE `products`");
            $pdo->exec("TRUNCATE TABLE `projects`");
            // Run db.php to automatically re-seed since count is 0
            require 'db.php';
            $message = "Seluruh database berhasil dikembalikan ke seed data bawaan!";
        } catch (PDOException $e) {
            $message = "Gagal me-reset database: " . $e->getMessage();
            $msgType = "error";
        }
    }
    
    // 2. DELETE PRODUCT
    elseif ($action === 'delete_product') {
        $id = $_POST['id'] ?? '';
        try {
            $stmt = $pdo->prepare("DELETE FROM `products` WHERE `id` = ?");
            $stmt->execute([$id]);
            $message = "Produk berhasil dihapus secara permanen dari Store!";
        } catch (PDOException $e) {
            $message = "Gagal menghapus produk: " . $e->getMessage();
            $msgType = "error";
        }
    }
    
    // 3. DELETE PROJECT
    elseif ($action === 'delete_project') {
        $id = $_POST['id'] ?? '';
        try {
            $stmt = $pdo->prepare("DELETE FROM `projects` WHERE `id` = ?");
            $stmt->execute([$id]);
            $message = "Proyek unggulan berhasil dihapus secara permanen!";
        } catch (PDOException $e) {
            $message = "Gagal menghapus proyek: " . $e->getMessage();
            $msgType = "error";
        }
    }
    
    // 4. SAVE PRODUCT (ADD OR EDIT)
    elseif ($action === 'save_product') {
        $isEdit = ($_POST['is_edit'] ?? '0') === '1';
        $id = trim($_POST['id']);
        $name = trim($_POST['name']);
        $category = trim($_POST['category']);
        $price = (int)$_POST['price'];
        $oldPrice = (int)$_POST['old_price'];
        $icon = trim($_POST['icon']);
        $color = $_POST['color'];
        $badge = trim($_POST['badge']);
        $description = trim($_POST['description']);
        
        // Process product multiple media files upload
        $media = [];
        // Keep existing media if edit and submitted
        if ($isEdit && isset($_POST['existing_media'])) {
            if (is_array($_POST['existing_media'])) {
                $media = $_POST['existing_media'];
            } else {
                $decoded = json_decode($_POST['existing_media'], true);
                if (is_array($decoded)) {
                    $media = $decoded;
                }
            }
        }

        if (isset($_FILES['media_files'])) {
            $fileCount = count($_FILES['media_files']['name']);
            for ($i = 0; $i < $fileCount; $i++) {
                if ($_FILES['media_files']['error'][$i] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['media_files']['tmp_name'][$i];
                    $fileName = $_FILES['media_files']['name'][$i];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'ogg'];
                    if (in_array($fileExtension, $allowedExtensions)) {
                        $newFileName = 'product_' . time() . '_' . rand(1000, 9999) . '.' . $fileExtension;
                        $uploadFileDir = '../assets/';
                        if (!is_dir($uploadFileDir)) {
                            mkdir($uploadFileDir, 0755, true);
                        }
                        $destPath = $uploadFileDir . $newFileName;
                        if (move_uploaded_file($fileTmpPath, $destPath)) {
                            $media[] = 'assets/' . $newFileName;
                        }
                    }
                }
            }
        }
        $mediaJson = json_encode($media);
        
        // Also keep compatibility with the old single image column. We can set $image to the first element in $media if non-empty, otherwise empty.
        $image = !empty($media) ? $media[0] : '';
        
        // Parse deliverables from newline-separated textarea
        $deliverablesRaw = explode("\n", $_POST['deliverables']);
        $deliverables = [];
        foreach ($deliverablesRaw as $d) {
            $val = trim($d);
            if ($val !== '') {
                $deliverables[] = $val;
            }
        }
        $deliverablesJson = json_encode($deliverables);
        
        try {
            if ($isEdit) {
                $stmt = $pdo->prepare("UPDATE `products` SET `name` = :name, `category` = :category, `price` = :price, `old_price` = :old_price, `icon` = :icon, `color` = :color, `badge` = :badge, `description` = :description, `image` = :image, `media` = :media, `deliverables` = :deliverables WHERE `id` = :id");
                $stmt->execute([
                    'id' => $id,
                    'name' => $name,
                    'category' => $category,
                    'price' => $price,
                    'old_price' => $oldPrice,
                    'icon' => $icon,
                    'color' => $color,
                    'badge' => $badge,
                    'description' => $description,
                    'image' => $image,
                    'media' => $mediaJson,
                    'deliverables' => $deliverablesJson
                ]);
                $message = "Produk <strong>" . htmlspecialchars($name) . "</strong> berhasil diperbarui!";
            } else {
                // Check unique ID
                $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM `products` WHERE `id` = ?");
                $stmtCheck->execute([$id]);
                if ($stmtCheck->fetchColumn() > 0) {
                    $message = "Gagal menambah produk: ID unik sudah terdaftar!";
                    $msgType = "error";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO `products` (`id`, `name`, `category`, `price`, `old_price`, `icon`, `color`, `badge`, `description`, `image`, `media`, `deliverables`) VALUES (:id, :name, :category, :price, :old_price, :icon, :color, :badge, :description, :image, :media, :deliverables)");
                    $stmt->execute([
                        'id' => $id,
                        'name' => $name,
                        'category' => $category,
                        'price' => $price,
                        'old_price' => $oldPrice,
                        'icon' => $icon,
                        'color' => $color,
                        'badge' => $badge,
                        'description' => $description,
                        'image' => $image,
                        'media' => $mediaJson,
                        'deliverables' => $deliverablesJson
                    ]);
                    $message = "Produk <strong>" . htmlspecialchars($name) . "</strong> berhasil ditambahkan!";
                }
            }
        } catch (PDOException $e) {
            $message = "Gagal menyimpan produk: " . $e->getMessage();
            $msgType = "error";
        }
    }
    
    // 5. SAVE PROJECT (ADD OR EDIT)
    elseif ($action === 'save_project') {
        $isEdit = ($_POST['is_edit'] ?? '0') === '1';
        $id = trim($_POST['id']);
        $title = trim($_POST['title']);
        $tag = trim($_POST['tag']);
        $descText = trim($_POST['description']);
        $icon = trim($_POST['icon']);
        $color = $_POST['color'];
        $categoryTag = $_POST['category_tag'];
        $badge = trim($_POST['badge']);
        $flow = trim($_POST['flow']);
        
        // Parse tech chips (comma separated)
        $techRaw = explode(",", $_POST['tech']);
        $tech = [];
        foreach ($techRaw as $t) {
            $val = trim($t);
            if ($val !== '') {
                $tech[] = $val;
            }
        }
        $techJson = json_encode($tech);
        
        // Parse specs lines (Key: Value)
        $specsRaw = explode("\n", $_POST['specs']);
        $specs = [];
        foreach ($specsRaw as $line) {
            $parts = explode(":", $line, 2);
            if (count($parts) >= 2) {
                $specs[] = ['k' => trim($parts[0]), 'v' => trim($parts[1])];
            }
        }
        $specsJson = json_encode($specs);

        // Process project multiple media files upload
        $media = [];
        // Keep existing media if edit and submitted
        if ($isEdit && isset($_POST['existing_media'])) {
            if (is_array($_POST['existing_media'])) {
                $media = $_POST['existing_media'];
            } else {
                $decoded = json_decode($_POST['existing_media'], true);
                if (is_array($decoded)) {
                    $media = $decoded;
                }
            }
        }

        if (isset($_FILES['media_files'])) {
            $fileCount = count($_FILES['media_files']['name']);
            for ($i = 0; $i < $fileCount; $i++) {
                if ($_FILES['media_files']['error'][$i] === UPLOAD_ERR_OK) {
                    $fileTmpPath = $_FILES['media_files']['tmp_name'][$i];
                    $fileName = $_FILES['media_files']['name'][$i];
                    $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    
                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'mp4', 'webm', 'ogg'];
                    if (in_array($fileExtension, $allowedExtensions)) {
                        $newFileName = 'project_' . time() . '_' . rand(1000, 9999) . '.' . $fileExtension;
                        $uploadFileDir = '../assets/';
                        if (!is_dir($uploadFileDir)) {
                            mkdir($uploadFileDir, 0755, true);
                        }
                        $destPath = $uploadFileDir . $newFileName;
                        if (move_uploaded_file($fileTmpPath, $destPath)) {
                            $media[] = 'assets/' . $newFileName;
                        }
                    }
                }
            }
        }
        $mediaJson = json_encode($media);
        
        try {
            if ($isEdit) {
                $stmt = $pdo->prepare("UPDATE `projects` SET `title` = :title, `tag` = :tag, `desc_text` = :desc_text, `icon` = :icon, `color` = :color, `category_tag` = :category_tag, `badge` = :badge, `tech` = :tech, `specs` = :specs, `flow` = :flow, `media` = :media WHERE `id` = :id");
                $stmt->execute([
                    'id' => $id,
                    'title' => $title,
                    'tag' => $tag,
                    'desc_text' => $descText,
                    'icon' => $icon,
                    'color' => $color,
                    'category_tag' => $categoryTag,
                    'badge' => $badge,
                    'tech' => $techJson,
                    'specs' => $specsJson,
                    'flow' => $flow,
                    'media' => $mediaJson
                ]);
                $message = "Proyek <strong>" . htmlspecialchars($title) . "</strong> berhasil diperbarui!";
            } else {
                // Check unique ID
                $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM `projects` WHERE `id` = ?");
                $stmtCheck->execute([$id]);
                if ($stmtCheck->fetchColumn() > 0) {
                    $message = "Gagal menambah proyek: ID unik sudah terdaftar!";
                    $msgType = "error";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO `projects` (`id`, `title`, `tag`, `desc_text`, `icon`, `color`, `category_tag`, `badge`, `tech`, `specs`, `flow`, `media`) VALUES (:id, :title, :tag, :desc_text, :icon, :color, :category_tag, :badge, :tech, :specs, :flow, :media)");
                    $stmt->execute([
                        'id' => $id,
                        'title' => $title,
                        'tag' => $tag,
                        'desc_text' => $descText,
                        'icon' => $icon,
                        'color' => $color,
                        'category_tag' => $categoryTag,
                        'badge' => $badge,
                        'tech' => $techJson,
                        'specs' => $specsJson,
                        'flow' => $flow,
                        'media' => $mediaJson
                    ]);
                    $message = "Proyek <strong>" . htmlspecialchars($title) . "</strong> berhasil ditambahkan!";
                }
            }
        } catch (PDOException $e) {
            $message = "Gagal menyimpan proyek: " . $e->getMessage();
            $msgType = "error";
        }
    }
    
    // 6. SAVE PROFILE SETTINGS
    elseif ($action === 'save_profile') {
        $name = trim($_POST['name']);
        $shortName = trim($_POST['short_name']);
        $role = trim($_POST['role']);
        $email = trim($_POST['email']);
        $bio = trim($_POST['bio']);
        
        try {
            // Fetch current profile configuration to get fallbacks
            $stmtFetch = $pdo->query("SELECT `avatar`, `cv_name` FROM `profile` WHERE `id` = 1 LIMIT 1");
            $currentProfile = $stmtFetch->fetch();
            $avatar = $currentProfile['avatar'] ?? 'assets/pp.jpeg';
            $cvName = $currentProfile['cv_name'] ?? 'CV_Rendika_Adji_Putra.pdf';
            
            // 1. Process Avatar File Upload if provided
            if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['avatar_file']['tmp_name'];
                $fileName = $_FILES['avatar_file']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    // Create unique name
                    $newFileName = 'avatar_' . time() . '.' . $fileExtension;
                    // Move file to ../assets/
                    $uploadFileDir = '../assets/';
                    // Ensure directory exists
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    $destPath = $uploadFileDir . $newFileName;
                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        // Store relative path in DB
                        $avatar = 'assets/' . $newFileName;
                    } else {
                        throw new Exception("Gagal memindahkan file foto profil.");
                    }
                } else {
                    throw new Exception("Format foto profil tidak didukung! Gunakan format JPG, PNG, atau WEBP.");
                }
            }
            
            // 2. Process CV File Upload if provided
            if (isset($_FILES['cv_file']) && $_FILES['cv_file']['error'] === UPLOAD_ERR_OK) {
                $fileTmpPath = $_FILES['cv_file']['tmp_name'];
                $fileName = $_FILES['cv_file']['name'];
                $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                
                $allowedExtensions = ['pdf', 'doc', 'docx', 'zip', 'rar'];
                if (in_array($fileExtension, $allowedExtensions)) {
                    // Create unique name
                    $newFileName = 'cv_' . time() . '.' . $fileExtension;
                    // Move file to ../assets/
                    $uploadFileDir = '../assets/';
                    if (!is_dir($uploadFileDir)) {
                        mkdir($uploadFileDir, 0755, true);
                    }
                    $destPath = $uploadFileDir . $newFileName;
                    if (move_uploaded_file($fileTmpPath, $destPath)) {
                        $cvName = 'assets/' . $newFileName;
                    } else {
                        throw new Exception("Gagal memindahkan file CV.");
                    }
                } else {
                    throw new Exception("Format file CV tidak didukung! Gunakan format PDF, DOC, DOCX, ZIP, atau RAR.");
                }
            }
            
            $stmt = $pdo->prepare("UPDATE `profile` SET `name` = :name, `short_name` = :short_name, `role` = :role, `email` = :email, `avatar` = :avatar, `bio` = :bio, `cv_name` = :cv_name WHERE `id` = 1");
            $stmt->execute([
                'name' => $name,
                'short_name' => $shortName,
                'role' => $role,
                'email' => $email,
                'avatar' => $avatar,
                'bio' => $bio,
                'cv_name' => $cvName
            ]);
            $message = "Pengaturan profil berhasil diperbarui!";
        } catch (Exception $e) {
            $message = "Gagal menyimpan profil: " . $e->getMessage();
            $msgType = "error";
        }
    }
    
    // 7. SAVE ADMIN ACCOUNT CREDENTIALS
    elseif ($action === 'save_account') {
        $username = trim($_POST['username']);
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        
        try {
            // First verify current password from admin_users
            $stmtCheck = $pdo->prepare("SELECT * FROM `admin_users` LIMIT 1");
            $stmtCheck->execute();
            $adminUser = $stmtCheck->fetch(PDO::FETCH_ASSOC);
            
            if ($adminUser && password_verify($currentPassword, $adminUser['password'])) {
                if (!empty($newPassword)) {
                    // Update username and password
                    $hashedPass = password_hash($newPassword, PASSWORD_BCRYPT);
                    $stmtUpdate = $pdo->prepare("UPDATE `admin_users` SET `username` = :username, `password` = :password WHERE `id` = :id");
                    $stmtUpdate->execute([
                        'username' => $username,
                        'password' => $hashedPass,
                        'id' => $adminUser['id']
                    ]);
                } else {
                    // Update username only
                    $stmtUpdate = $pdo->prepare("UPDATE `admin_users` SET `username` = :username WHERE `id` = :id");
                    $stmtUpdate->execute([
                        'username' => $username,
                        'id' => $adminUser['id']
                    ]);
                }
                $message = "Akun administrator berhasil diperbarui!";
            } else {
                $message = "Kata sandi saat ini salah! Kredensial tidak dapat diperbarui.";
                $msgType = "error";
            }
        } catch (PDOException $e) {
            $message = "Gagal menyimpan akun: " . $e->getMessage();
            $msgType = "error";
        }
    }
}

// Fetch current profile configuration
$stmtProfile = $pdo->query("SELECT * FROM `profile` WHERE `id` = 1 LIMIT 1");
$profile = $stmtProfile->fetch(PDO::FETCH_ASSOC);
if (!$profile) {
    $profile = [
        'name' => 'Rendika Adji Putra',
        'short_name' => 'Rendika Adji',
        'role' => 'Software Engineer & AI Enthusiast',
        'email' => 'rendika@dev.io',
        'avatar' => 'assets/pp.jpeg',
        'bio' => 'Rendika adalah mahasiswa Teknologi Informasi yang aktif menyelesaikan proyek website dan computer vision berbasis Python & Laravel. Berfokus pada arsitektur kode terstruktur & perlindungan data.',
        'cv_name' => 'CV_Rendika_Adji_Putra.pdf'
    ];
}

// Fetch current admin username
$stmtAdmin = $pdo->query("SELECT `username` FROM `admin_users` LIMIT 1");
$adminUsername = $stmtAdmin->fetchColumn() ?: 'admin';

// Fetch all listings for dynamic list display
$stmt = $pdo->query("SELECT * FROM `products` ORDER BY `created_at` DESC");
$productsRaw = $stmt->fetchAll();

$storeProducts = [];
$simulatedRevenue = 0;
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
    $simulatedRevenue += ($p['price'] * 2);
}

$stmt = $pdo->query("SELECT * FROM `projects` ORDER BY `created_at` DESC");
$projectsRaw = $stmt->fetchAll();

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
        'media' => json_decode($p['media'] ?? '[]', true) ?: []
    ];
}

// Format Rupiah Helper
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>⚡ Workspace Konsol Admin - <?php echo htmlspecialchars($profile['name'] ?? 'Rendika Adji Putra'); ?></title>
    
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
                <span class="text-xs text-gray-400 font-mono hidden sm:inline">User: <strong class="text-white"><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong></span>
                <a href="logout.php" class="bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 text-red-400 px-3.5 py-1.5 rounded-xl font-display font-bold text-xs cursor-pointer transition-colors flex items-center gap-1.5">
                    Log Out <span class="material-symbols-outlined text-xs">logout</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Workspace Area -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-grow space-y-6">
        
        <!-- PDO Event Messages / Toast Alerts -->
        <?php if (!empty($message)): ?>
            <div id="status-alert-box" class="glass-panel px-5 py-4 rounded-2xl border-l-4 <?php echo $msgType === 'error' ? 'border-red-500 bg-red-500/10' : 'border-purple-500 bg-purple-500/10'; ?> flex items-center justify-between gap-3 shadow-md z-20">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined <?php echo $msgType === 'error' ? 'text-red-400' : 'text-purple-400'; ?> text-lg flex-shrink-0 animate-pulse">
                        <?php echo $msgType === 'error' ? 'gpp_bad' : 'done_all'; ?>
                    </span>
                    <span class="text-xs text-gray-200 font-sans font-semibold leading-normal"><?php echo $message; ?></span>
                </div>
                <button class="text-gray-400 hover:text-white cursor-pointer flex-shrink-0" onclick="document.getElementById('status-alert-box').remove()">
                    <span class="material-symbols-outlined text-xs">close</span>
                </button>
            </div>
        <?php endif; ?>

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
                    <a href="../" target="_blank" class="bg-purple-500/10 hover:bg-purple-500/20 text-purple-400 border border-purple-500/20 px-3 py-1.5 rounded-xl font-mono text-[9px] uppercase tracking-wider font-bold cursor-pointer transition-colors flex items-center gap-1">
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
                                <span class="font-display font-black text-3xl text-white block mt-1"><?php echo count($storeProducts); ?></span>
                            </div>
                            <span class="material-symbols-outlined text-purple-400 text-3xl bg-purple-500/10 p-3 rounded-xl">shopping_bag</span>
                        </div>
                        <div class="bg-gradient-to-br from-cyan-950/20 to-cyan-900/5 border border-cyan-500/20 p-5 rounded-2xl flex items-center justify-between shadow-glow-secondary hover:border-cyan-500/40 transition-all">
                            <div>
                                <h6 class="font-mono text-[9px] text-cyan-400 uppercase tracking-widest font-bold">Total Proyek</h6>
                                <span class="font-display font-black text-3xl text-white block mt-1"><?php echo count($projectBlueprints); ?></span>
                            </div>
                            <span class="material-symbols-outlined text-cyan-400 text-3xl bg-cyan-500/10 p-3 rounded-xl">work</span>
                        </div>
                        <div class="bg-gradient-to-br from-emerald-950/20 to-emerald-900/5 border border-emerald-500/20 p-5 rounded-2xl flex items-center justify-between shadow-glow-primary hover:border-emerald-500/40 transition-all">
                            <div>
                                <h6 class="font-mono text-[9px] text-emerald-400 uppercase tracking-widest font-bold">Pendapatan Simulasi</h6>
                                <span class="font-display font-black text-xl text-white block mt-2"><?php echo formatRupiah($simulatedRevenue); ?></span>
                            </div>
                            <span class="material-symbols-outlined text-emerald-400 text-3xl bg-emerald-500/10 p-3 rounded-xl">payments</span>
                        </div>
                        <div class="bg-gradient-to-br from-pink-950/20 to-pink-900/5 border border-pink-500/20 p-5 rounded-2xl flex items-center justify-between shadow-glow-accent hover:border-pink-500/40 transition-all">
                            <div>
                                <h6 class="font-mono text-[9px] text-pink-400 uppercase tracking-widest font-bold">Status Database</h6>
                                <span class="font-display font-black text-xs text-white block mt-3 flex items-center gap-1.5 font-mono">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span> Active PDO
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
                                <?php if (empty($storeProducts)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-gray-500 font-mono text-xs">Belum ada produk store premium terdaftar.</td>
                                    </tr>
                                <?php else: $no=1; foreach($storeProducts as $p): ?>
                                    <tr class="border-b border-white/5 hover:bg-white/5 transition-all text-xs font-mono text-gray-300">
                                        <td class="px-4 py-3.5 text-center text-gray-500"><?php echo $no++; ?></td>
                                        <td class="px-4 py-3.5 font-sans font-bold text-white"><?php echo htmlspecialchars($p['name']); ?></td>
                                        <td class="px-4 py-3.5 text-accent font-semibold"><?php echo htmlspecialchars($p['category']); ?></td>
                                        <td class="px-4 py-3.5 text-cyan-400 font-black"><?php echo formatRupiah($p['price']); ?></td>
                                        <td class="px-4 py-3.5 text-right">
                                            <div class="inline-flex gap-2">
                                                <button onclick="openFormForEdit('product', '<?php echo $p['id']; ?>')" class="w-8 h-8 rounded-lg bg-primary/15 hover:bg-primary/25 border border-primary/20 text-primary flex items-center justify-center cursor-pointer transition-colors" title="Edit Produk">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                                <button onclick="triggerDeleteProduct('<?php echo $p['id']; ?>', '<?php echo addslashes($p['name']); ?>')" class="w-8 h-8 rounded-lg bg-red-500/10 hover:bg-red-500/25 border border-red-500/20 text-red-400 flex items-center justify-center cursor-pointer transition-colors" title="Hapus Produk">
                                                    <span class="material-symbols-outlined text-sm">delete</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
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
                                <?php if (empty($projectBlueprints)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-8 text-gray-500 font-mono text-xs">Belum ada proyek unggulan terdaftar.</td>
                                    </tr>
                                <?php else: $no=1; foreach($projectBlueprints as $proj): ?>
                                    <tr class="border-b border-white/5 hover:bg-white/5 transition-all text-xs font-mono text-gray-300">
                                        <td class="px-4 py-3.5 text-center text-gray-500"><?php echo $no++; ?></td>
                                        <td class="px-4 py-3.5 font-sans font-bold text-white"><?php echo htmlspecialchars($proj['title']); ?></td>
                                        <td class="px-4 py-3.5 text-accent font-semibold"><?php echo htmlspecialchars($proj['tag']); ?></td>
                                        <td class="px-4 py-3.5 text-primary font-bold uppercase"><?php echo htmlspecialchars($proj['categoryTag']); ?></td>
                                        <td class="px-4 py-3.5 text-right">
                                            <div class="inline-flex gap-2">
                                                <button onclick="openFormForEdit('project', '<?php echo $proj['id']; ?>')" class="w-8 h-8 rounded-lg bg-primary/15 hover:bg-primary/25 border border-primary/20 text-primary flex items-center justify-center cursor-pointer transition-colors" title="Edit Proyek">
                                                    <span class="material-symbols-outlined text-sm">edit</span>
                                                </button>
                                                <button onclick="triggerDeleteProject('<?php echo $proj['id']; ?>', '<?php echo addslashes($proj['title']); ?>')" class="w-8 h-8 rounded-lg bg-red-500/10 hover:bg-red-500/25 border border-red-500/20 text-red-400 flex items-center justify-center cursor-pointer transition-colors" title="Hapus Proyek">
                                                    <span class="material-symbols-outlined text-sm">delete</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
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
                            
                            <form method="POST" action="" enctype="multipart/form-data" class="space-y-4 text-xs font-mono">
                                <input type="hidden" name="action" value="save_profile" />
                                
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Nama Lengkap</label>
                                        <input required type="text" name="name" value="<?php echo htmlspecialchars($profile['name']); ?>" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Nama Pendek / Alias</label>
                                        <input required type="text" name="short_name" value="<?php echo htmlspecialchars($profile['short_name']); ?>" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Pekerjaan / Peran Utama</label>
                                        <input required type="text" name="role" value="<?php echo htmlspecialchars($profile['role']); ?>" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Alamat Email Hubung</label>
                                        <input required type="email" name="email" value="<?php echo htmlspecialchars($profile['email']); ?>" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Upload Foto Profil (Avatar Baru)</label>
                                        <div class="flex items-center gap-3">
                                            <?php if (!empty($profile['avatar'])): ?>
                                                <img src="../<?php echo htmlspecialchars($profile['avatar']); ?>" class="w-10 h-10 rounded-xl border border-white/15 object-cover flex-shrink-0" />
                                            <?php endif; ?>
                                            <input type="file" name="avatar_file" accept="image/*" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-3 py-2 text-white font-sans outline-none focus:border-primary text-xs cursor-pointer file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary/20 file:text-primary file:cursor-pointer hover:file:bg-primary/35" />
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Upload File CV (Resume Baru)</label>
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-purple-400 text-lg flex-shrink-0">description</span>
                                            <div class="flex-grow min-w-0">
                                                <input type="file" name="cv_file" accept=".pdf,.doc,.docx,.zip,.rar" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-3 py-2 text-white font-sans outline-none focus:border-primary text-xs cursor-pointer file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-primary/20 file:text-primary file:cursor-pointer hover:file:bg-primary/35" />
                                                <div class="text-[9px] text-gray-500 font-sans mt-0.5 truncate">Aktif: <?php echo htmlspecialchars(basename($profile['cv_name'])); ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Deskripsi Biodata (Bio)</label>
                                    <textarea required name="bio" rows="4" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-primary resize-none"><?php echo htmlspecialchars($profile['bio']); ?></textarea>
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
                                    <p class="text-[10px] text-gray-400 font-mono">Ubah username dan password login konsol MySQL</p>
                                </div>
                                
                                <form method="POST" action="" class="space-y-4 text-xs font-mono">
                                    <input type="hidden" name="action" value="save_account" />
                                    
                                    <div class="flex flex-col gap-1.5">
                                        <label class="text-gray-400 font-bold uppercase tracking-wider text-[9px]">Username Baru</label>
                                        <input required type="text" name="username" value="<?php echo htmlspecialchars($adminUsername); ?>" class="glass-input w-full bg-black/40 border border-white/10 rounded-xl px-4 py-2.5 text-white font-sans outline-none focus:border-secondary" />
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
                                        Mengubah password administrator akan memperbarui hash Bcrypt langsung di database relasional MySQL. Pastikan Anda mengingat kredensial baru sebelum menutup session browser.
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
        <input type="hidden" name="action" id="g-action" value="" />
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
                <input type="hidden" name="action" id="f-action-input" value="save_product" />
                <input type="hidden" name="is_edit" id="f-isedit-input" value="0" />

                <div id="admin-form-fields-container" class="space-y-4 text-xs">
                    <!-- Populated Dynamically via Javascript Build -->
                </div>

                <div class="flex gap-4 pt-4 border-t border-white/5">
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
        &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($profile['name'] ?? 'Rendika Adji Putra'); ?>. Built with PHP PDO & consistent Cyber Theme.
    </footer>

    <!-- Local dynamic maps passed from PHP to JavaScript to build form values on the fly -->
    <script>
        const storeProducts = <?php echo json_encode($storeProducts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        const projectBlueprints = <?php echo json_encode($projectBlueprints, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        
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
            if (confirm("Apakah Anda yakin ingin mengembalikan seluruh produk & proyek ke data bawaan pabrik di MySQL? Ini akan menghapus semua modifikasi saat ini.")) {
                const form = document.getElementById('global-delete-form');
                document.getElementById('g-action').value = 'reset_db';
                form.submit();
            }
        }

        // Trigger product deletion
        function triggerDeleteProduct(id, name) {
            if (confirm("Apakah Anda yakin ingin menghapus produk '" + name + "' secara permanen dari database MySQL?")) {
                const form = document.getElementById('global-delete-form');
                document.getElementById('g-action').value = 'delete_product';
                document.getElementById('g-id').value = id;
                form.submit();
            }
        }

        // Trigger project deletion
        function triggerDeleteProject(id, title) {
            if (confirm("Apakah Anda yakin ingin menghapus proyek '" + title + "' secara permanen dari database MySQL?")) {
                const form = document.getElementById('global-delete-form');
                document.getElementById('g-action').value = 'delete_project';
                document.getElementById('g-id').value = id;
                form.submit();
            }
        }

        // Open Modal Add Action
        function openFormForAdd(type) {
            currentEditingItem = { type: type, id: null };
            
            const titleEl = document.getElementById('admin-form-title');
            titleEl.innerHTML = `<span class="material-symbols-outlined text-primary text-base">add_circle</span> Tambah ${type === 'product' ? 'Produk Baru' : 'Proyek Baru'}`;
            
            document.getElementById('f-action-input').value = type === 'product' ? 'save_product' : 'save_project';
            document.getElementById('f-isedit-input').value = '0';
            
            buildFormFields(type, null);
            openAdminFormModal();
        }

        // Open Modal Edit Action (Dynamic Populate)
        function openFormForEdit(type, id) {
            currentEditingItem = { type: type, id: id };
            
            const titleEl = document.getElementById('admin-form-title');
            titleEl.innerHTML = `<span class="material-symbols-outlined text-primary text-base">edit</span> Edit ${type === 'product' ? 'Produk' : 'Proyek'}`;
            
            document.getElementById('f-action-input').value = type === 'product' ? 'save_product' : 'save_project';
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
                html += `
                    <div class="relative group aspect-video rounded-xl overflow-hidden border border-white/10 bg-black/40">
                        ${isVideo ? `
                            <video src="../${mediaPath}" class="w-full h-full object-cover" muted></video>
                            <span class="absolute bottom-1 right-1 bg-black/75 px-1 py-0.5 rounded text-[8px] font-mono text-white uppercase font-bold">Video</span>
                        ` : `
                            <img src="../${mediaPath}" class="w-full h-full object-cover">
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
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">ID Produk (Kunci Unik)</label>
                            <input required type="text" name="id" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="prod-custom-id" value="${data ? data.id : 'prod-' + Date.now().toString().slice(-5)}" ${data ? 'readonly bg-black/40 opacity-60' : ''}/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Lencana / Badge</label>
                            <select name="badge" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                ${(data && !['Best Seller', 'New Release', 'Recommended', 'Limited Slots', 'Live & Secure', 'Popular', 'Featured', 'Hot Deal', 'Beta Version', 'Stable'].includes(data.badge)) ? `<option value="${data.badge}" selected>${data.badge} (Kustom)</option>` : ''}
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

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Nama Produk</label>
                        <input required type="text" name="name" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Laravel Premium Boilerplate" value="${data ? escapeHtml(data.name) : ''}"/>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Kategori</label>
                            <input required type="text" name="category" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Laravel Backend" value="${data ? escapeHtml(data.category) : ''}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Material Ikon Google</label>
                            <select name="icon" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                ${(data && !['shopping_bag', 'developer_board', 'qr_code_scanner', 'smart_toy', 'web', 'terminal', 'database', 'code', 'security', 'cloud', 'api', 'analytics', 'monitoring', 'work'].includes(data.icon)) ? `<option value="${data.icon}" selected>${data.icon} (Kustom)</option>` : ''}
                                <option value="work" ${data && data.icon === 'work' ? 'selected' : ''}>💼 Work Portfolio</option>
                                <option value="developer_board" ${data && data.icon === 'developer_board' ? 'selected' : (!data ? 'selected' : '')}>📟 Developer Board</option>
                                <option value="qr_code_scanner" ${data && data.icon === 'qr_code_scanner' ? 'selected' : ''}>🔍 QR Code Scanner</option>
                                <option value="smart_toy" ${data && data.icon === 'smart_toy' ? 'selected' : ''}>🤖 AI Robot / Smart Toy</option>
                                <option value="web" ${data && data.icon === 'web' ? 'selected' : ''}>🌐 Web / Globe</option>
                                <option value="terminal" ${data && data.icon === 'terminal' ? 'selected' : ''}>💻 Terminal Console</option>
                                <option value="database" ${data && data.icon === 'database' ? 'selected' : ''}>🗄️ Database / Storage</option>
                                <option value="code" ${data && data.icon === 'code' ? 'selected' : ''}>📝 Code Editor</option>
                                <option value="security" ${data && data.icon === 'security' ? 'selected' : ''}>🛡️ Shield Security</option>
                                <option value="cloud" ${data && data.icon === 'cloud' ? 'selected' : ''}>☁️ Cloud Infrastructure</option>
                                <option value="api" ${data && data.icon === 'api' ? 'selected' : ''}>🔌 API Interface</option>
                                <option value="analytics" ${data && data.icon === 'analytics' ? 'selected' : ''}>📊 Business Analytics</option>
                                <option value="monitoring" ${data && data.icon === 'monitoring' ? 'selected' : ''}>📈 Performance Monitor</option>
                                <option value="shopping_bag" ${data && data.icon === 'shopping_bag' ? 'selected' : ''}>🛍️ Shopping Bag</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Harga Aktif (Angka)</label>
                            <input required type="number" name="price" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="249000" value="${data ? data.price : ''}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Harga Coret (Angka)</label>
                            <input required type="number" name="old_price" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="399000" value="${data ? data.oldPrice : ''}"/>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Warna Penekanan (Theme CSS)</label>
                        <select name="color" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                            <option value="text-primary" ${data && data.color === 'text-primary' ? 'selected' : ''}>primary (Varian Theme Aktif)</option>
                            <option value="text-secondary" ${data && data.color === 'text-secondary' ? 'selected' : ''}>secondary (Varian Glow Pink/Cyan)</option>
                            <option value="text-accent" ${data && data.color === 'text-accent' ? 'selected' : ''}>accent (Varian Glow Orange/Yellow)</option>
                            <option value="text-red-500" ${data && data.color === 'text-red-500' ? 'selected' : ''}>red-500</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Media Galeri Produk (Foto / Video)</label>
                        <input type="file" name="media_files[]" id="product_media_files" multiple accept="image/*,video/*" class="hidden" onchange="previewNewMedia(event)">
                        
                        <label for="product_media_files" class="w-full flex flex-col items-center justify-center border border-dashed border-primary/30 hover:border-primary/60 rounded-2xl py-4 cursor-pointer bg-[#070913]/50 hover:bg-[#070913]/80 transition-all">
                            <span class="material-symbols-outlined text-2xl text-primary mb-1">cloud_upload</span>
                            <span class="text-[10px] text-white font-bold font-sans">Pilih Foto atau Video Baru</span>
                            <span class="text-[8px] text-gray-500 font-mono mt-0.5">Mendukung format JPG, PNG, WEBP, MP4, WEBM</span>
                        </label>
                        
                        <!-- Existing Media preview -->
                        <div id="media-preview-container" class="grid grid-cols-3 gap-3 mt-2">
                            <!-- Previews will go here -->
                        </div>
                        
                        <!-- New Media preview -->
                        <div id="new-media-preview-container" class="grid grid-cols-3 gap-3 mt-2">
                            <!-- Previews of new files will go here -->
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Deskripsi Singkat</label>
                        <textarea required name="description" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans h-20 resize-none" placeholder="Tuliskan gambaran ringkas...">${data ? escapeHtml(data.description) : ''}</textarea>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Apa yang Didapat (Satu per baris)</label>
                        <textarea required name="deliverables" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-mono text-[11px] h-24 resize-none" placeholder="Full Source Code&#10;Dokumentasi Lengkap&#10;Support Setup Awal">${data ? data.deliverables.join('\n') : ''}</textarea>
                    </div>
                `;
            } else if (type === 'project') {
                currentMediaList = data && data.media ? [...data.media] : [];

                let techStr = '';
                if (data) {
                    techStr = Array.isArray(data.tech) ? data.tech.join(', ') : data.tech;
                }

                let specsStr = '';
                if (data && Array.isArray(data.specs)) {
                    specsStr = data.specs.map(s => s.k + ': ' + s.v).join('\n');
                } else {
                    specsStr = "Paradigma: Model View Controller (MVC)\nEnkripsi & Hash: Bcrypt Password Hashing\nDatabase: MySQL Migration\nSecurity Engine: Prepared statements";
                }

                html = `
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">ID Proyek (Kunci Unik)</label>
                            <input required type="text" name="id" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="proj-custom-id" value="${data ? data.id : 'proj-' + Date.now().toString().slice(-5)}" ${data ? 'readonly bg-black/40 opacity-60' : ''}/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Status / Lencana Kiri Atas</label>
                            <select name="badge" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                ${(data && !['Best Seller', 'New Release', 'Recommended', 'Limited Slots', 'Live & Secure', 'Popular', 'Featured', 'Hot Deal', 'Beta Version', 'Stable'].includes(data.badge)) ? `<option value="${data.badge}" selected>${data.badge} (Kustom)</option>` : ''}
                                <option value="Live & Secure" ${data && data.badge === 'Live & Secure' ? 'selected' : (!data ? 'selected' : '')}>Live & Secure</option>
                                <option value="Best Seller" ${data && data.badge === 'Best Seller' ? 'selected' : ''}>Best Seller</option>
                                <option value="New Release" ${data && data.badge === 'New Release' ? 'selected' : ''}>New Release</option>
                                <option value="Recommended" ${data && data.badge === 'Recommended' ? 'selected' : ''}>Recommended</option>
                                <option value="Limited Slots" ${data && data.badge === 'Limited Slots' ? 'selected' : ''}>Limited Slots</option>
                                <option value="Popular" ${data && data.badge === 'Popular' ? 'selected' : ''}>Popular</option>
                                <option value="Featured" ${data && data.badge === 'Featured' ? 'selected' : ''}>Featured</option>
                                <option value="Hot Deal" ${data && data.badge === 'Hot Deal' ? 'selected' : ''}>Hot Deal</option>
                                <option value="Beta Version" ${data && data.badge === 'Beta Version' ? 'selected' : ''}>Beta Version</option>
                                <option value="Stable" ${data && data.badge === 'Stable' ? 'selected' : ''}>Stable</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Judul Proyek</label>
                        <input required type="text" name="title" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Migrasi PHP ke Laravel" value="${data ? escapeHtml(data.title) : ''}"/>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Kategori Filter (web / ai)</label>
                            <select name="category_tag" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="web" ${data && data.categoryTag === 'web' ? 'selected' : ''}>web (Web App)</option>
                                <option value="ai" ${data && data.categoryTag === 'ai' ? 'selected' : ''}>ai (AI & Python)</option>
                            </select>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Material Ikon Google</label>
                            <select name="icon" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                ${(data && !['shopping_bag', 'developer_board', 'qr_code_scanner', 'smart_toy', 'web', 'terminal', 'database', 'code', 'security', 'cloud', 'api', 'analytics', 'monitoring', 'work'].includes(data.icon)) ? `<option value="${data.icon}" selected>${data.icon} (Kustom)</option>` : ''}
                                <option value="work" ${data && data.icon === 'work' ? 'selected' : (!data ? 'selected' : '')}>💼 Work Portfolio</option>
                                <option value="security" ${data && data.icon === 'security' ? 'selected' : ''}>🛡️ Shield Security</option>
                                <option value="developer_board" ${data && data.icon === 'developer_board' ? 'selected' : ''}>📟 Developer Board</option>
                                <option value="qr_code_scanner" ${data && data.icon === 'qr_code_scanner' ? 'selected' : ''}>🔍 QR Code Scanner</option>
                                <option value="smart_toy" ${data && data.icon === 'smart_toy' ? 'selected' : ''}>🤖 AI Robot / Smart Toy</option>
                                <option value="web" ${data && data.icon === 'web' ? 'selected' : ''}>🌐 Web / Globe</option>
                                <option value="terminal" ${data && data.icon === 'terminal' ? 'selected' : ''}>💻 Terminal Console</option>
                                <option value="database" ${data && data.icon === 'database' ? 'selected' : ''}>🗄️ Database / Storage</option>
                                <option value="code" ${data && data.icon === 'code' ? 'selected' : ''}>📝 Code Editor</option>
                                <option value="cloud" ${data && data.icon === 'cloud' ? 'selected' : ''}>☁️ Cloud Infrastructure</option>
                                <option value="api" ${data && data.icon === 'api' ? 'selected' : ''}>🔌 API Interface</option>
                                <option value="analytics" ${data && data.icon === 'analytics' ? 'selected' : ''}>📊 Business Analytics</option>
                                <option value="monitoring" ${data && data.icon === 'monitoring' ? 'selected' : ''}>📈 Performance Monitor</option>
                                <option value="shopping_bag" ${data && data.icon === 'shopping_bag' ? 'selected' : ''}>🛍️ Shopping Bag</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Tag Subtitle</label>
                            <input required type="text" name="tag" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Web Security & Re-engineering" value="${data ? escapeHtml(data.tag) : ''}"/>
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Warna Penekanan (Theme CSS)</label>
                            <select name="color" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans bg-slate-900 text-white">
                                <option value="text-primary" ${data && data.color === 'text-primary' ? 'selected' : ''}>primary (Varian Theme Aktif)</option>
                                <option value="text-secondary" ${data && data.color === 'text-secondary' ? 'selected' : ''}>secondary (Varian Glow Pink/Cyan)</option>
                                <option value="text-accent" ${data && data.color === 'text-accent' ? 'selected' : ''}>accent (Varian Glow Orange/Yellow)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Tech Stack (Pemisah Koma)</label>
                        <input required type="text" name="tech" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans" placeholder="Laravel, PHP 8, MySQL" value="${techStr}"/>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Media Galeri Proyek (Foto / Video)</label>
                        <input type="file" name="media_files[]" id="project_media_files" multiple accept="image/*,video/*" class="hidden" onchange="previewNewMedia(event)">
                        
                        <label for="project_media_files" class="w-full flex flex-col items-center justify-center border border-dashed border-primary/30 hover:border-primary/60 rounded-2xl py-4 cursor-pointer bg-[#070913]/50 hover:bg-[#070913]/80 transition-all">
                            <span class="material-symbols-outlined text-2xl text-primary mb-1">cloud_upload</span>
                            <span class="text-[10px] text-white font-bold font-sans">Pilih Foto atau Video Baru</span>
                            <span class="text-[8px] text-gray-500 font-mono mt-0.5">Mendukung format JPG, PNG, WEBP, MP4, WEBM</span>
                        </label>
                        
                        <!-- Existing Media preview -->
                        <div id="media-preview-container" class="grid grid-cols-3 gap-3 mt-2">
                            <!-- Previews will go here -->
                        </div>
                        
                        <!-- New Media preview -->
                        <div id="new-media-preview-container" class="grid grid-cols-3 gap-3 mt-2">
                            <!-- Previews of new files will go here -->
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Deskripsi Singkat Proyek</label>
                        <textarea required name="description" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-sans h-16 resize-none" placeholder="Tulis deskripsi proyek...">${data ? escapeHtml(data.desc) : ''}</textarea>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Spesifikasi (Format: Kunci: Nilai, satu per baris)</label>
                        <textarea required name="specs" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-mono text-[11px] h-20 resize-none" placeholder="Paradigma: Model View Controller&#10;Enkripsi: Bcrypt">${specsStr}</textarea>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="font-mono text-[9px] text-gray-400 uppercase font-semibold">Alur Pipa Data (Diagram Teks)</label>
                        <textarea required name="flow" class="w-full glass-input rounded-xl px-4 py-2.5 text-xs outline-none focus:ring-1 focus:ring-primary/20 transition-all font-mono text-[11px] h-16 resize-none" placeholder="User -> Route middleware -> Controller Layer -> DB Service Protection">${data ? escapeHtml(data.flow) : 'User -> Controller -> Database'}</textarea>
                    </div>
                `;
            }

            container.innerHTML = html;

            if (type === 'project' || type === 'product') {
                renderMediaPreviews();
            }
        }

        // Helper to escape HTML tags in strings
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
