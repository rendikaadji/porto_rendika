<?php
// admin/db.php
// Database configuration
$host = '127.0.0.1';
$user = 'root';
$pass = '';
$dbname = 'porto_rendi';

try {
    // 1. Initial connection without database to create it if missing
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    // 2. Connect directly to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // 3. Create tables if they do not exist
    
    // Products Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `products` (
        `id` VARCHAR(50) PRIMARY KEY,
        `name` VARCHAR(255) NOT NULL,
        `category` VARCHAR(100) NOT NULL,
        `price` INT NOT NULL,
        `old_price` INT DEFAULT NULL,
        `icon` VARCHAR(100) NOT NULL,
        `color` VARCHAR(50) NOT NULL,
        `badge` VARCHAR(100) NOT NULL,
        `description` TEXT NOT NULL,
        `image` VARCHAR(255) DEFAULT '',
        `media` TEXT DEFAULT NULL,
        `deliverables` TEXT NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // Projects Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `projects` (
        `id` VARCHAR(50) PRIMARY KEY,
        `title` VARCHAR(255) NOT NULL,
        `tag` VARCHAR(255) NOT NULL,
        `desc_text` TEXT NOT NULL,
        `icon` VARCHAR(100) NOT NULL,
        `color` VARCHAR(50) NOT NULL,
        `category_tag` VARCHAR(50) NOT NULL,
        `badge` VARCHAR(100) NOT NULL,
        `tech` TEXT NOT NULL,
        `specs` TEXT NOT NULL,
        `flow` TEXT NOT NULL,
        `media` TEXT DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // Add media column to products table if not exists (for existing databases)
    try {
        $pdo->exec("ALTER TABLE `products` ADD COLUMN `media` TEXT DEFAULT NULL AFTER `image`");
    } catch (PDOException $e) {
        // Column might already exist, ignore error safely
    }

    // Add media column to projects table if not exists (for existing databases)
    try {
        $pdo->exec("ALTER TABLE `projects` ADD COLUMN `media` TEXT DEFAULT NULL AFTER `flow`");
    } catch (PDOException $e) {
        // Column might already exist, ignore error safely
    }


    // Admin Users Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin_users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) UNIQUE NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // Profile Settings Table
    $pdo->exec("CREATE TABLE IF NOT EXISTS `profile` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `short_name` VARCHAR(50) NOT NULL,
        `role` VARCHAR(150) NOT NULL,
        `email` VARCHAR(100) NOT NULL,
        `avatar` VARCHAR(255) NOT NULL DEFAULT 'assets/pp.jpeg',
        `bio` TEXT NOT NULL,
        `cv_name` VARCHAR(100) NOT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");

    // Seed default profile if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM `profile`");
    if ($stmt->fetchColumn() == 0) {
        $insertProfile = $pdo->prepare("INSERT INTO `profile` (`id`, `name`, `short_name`, `role`, `email`, `avatar`, `bio`, `cv_name`) VALUES (1, ?, ?, ?, ?, ?, ?, ?)");
        $insertProfile->execute([
            'Rendika Adji Putra',
            'Rendika Adji',
            'Software Engineer & AI Enthusiast',
            'rendika@dev.io',
            'assets/pp.jpeg',
            'Rendika adalah mahasiswa Teknologi Informasi yang aktif menyelesaikan proyek website dan computer vision berbasis Python & Laravel. Berfokus pada arsitektur kode terstruktur & perlindungan data.',
            'CV_Rendika_Adji_Putra.pdf'
        ]);
    }

    // 4. Seed default admin if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM `admin_users`");
    if ($stmt->fetchColumn() == 0) {
        $defaultUser = 'admin';
        // Password hashed securely: admin123
        $hashedPass = password_hash('admin123', PASSWORD_BCRYPT);
        $insertUser = $pdo->prepare("INSERT INTO `admin_users` (`username`, `password`) VALUES (?, ?)");
        $insertUser->execute([$defaultUser, $hashedPass]);
    }

    // 5. Seed default store products if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM `products`");
    if ($stmt->fetchColumn() == 0) {
        $defaultProducts = [
            [
                'id' => 'prod-laravel-bp',
                'name' => 'Laravel Premium Boilerplate',
                'category' => 'Laravel Backend',
                'price' => 249000,
                'old_price' => 399000,
                'icon' => 'developer_board',
                'color' => 'text-red-500',
                'badge' => 'Best Seller',
                'description' => 'Boilerplate Laravel terstruktur dengan arsitektur Repository-Service, standar keamanan tinggi, dan integrasi API siap pakai.',
                'image' => '',
                'deliverables' => json_encode([
                    'Full Source Code Laravel 11/10',
                    'Authentication Ready (JWT & Sanctum API)',
                    'Security Shield (Rate Limiting, XSS Protection, SQLi Prevention)',
                    'Repository-Service Clean Architecture Pattern',
                    'Dokumentasi Integrasi Lengkap (PDF)',
                    'Gratis Update Selamanya (Lifetime Updates)'
                ])
            ],
            [
                'id' => 'prod-qris-abs',
                'name' => 'Sistem Absensi QRIS (OpenCV)',
                'category' => 'Python & OpenCV',
                'price' => 499000,
                'old_price' => 750000,
                'icon' => 'qr_code_scanner',
                'color' => 'text-secondary',
                'badge' => 'New Release',
                'description' => 'Aplikasi absensi cerdas berbasis Computer Vision yang memindai QR code dinamis karyawan terenkripsi untuk pencatatan kehadiran instan.',
                'image' => '',
                'deliverables' => json_encode([
                    'Full Source Code Python & OpenCV',
                    'Sistem Face Recognition & QR Scanner Module',
                    'Dashboard Absensi Karyawan (Admin Panel)',
                    'Database SQLite Terintegrasi',
                    'Panduan Instalasi & Kalibrasi Kamera',
                    'Konsultasi Setup Awal Gratis'
                ])
            ],
            [
                'id' => 'prod-ai-chatbot',
                'name' => 'AI Chatbot API Kit',
                'category' => 'Artificial Intelligence',
                'price' => 350000,
                'old_price' => 550000,
                'icon' => 'smart_toy',
                'color' => 'text-accent',
                'badge' => 'Recommended',
                'description' => 'Paket integrasi microservice NLP cerdas berbasis FastAPI untuk melayani otomasi chat dan FAQ pintar secara otomatis.',
                'image' => '',
                'deliverables' => json_encode([
                    'Full Source Code FastAPI & Python',
                    'Integrasi Model NLP TensorFlow / OpenAI API',
                    'Konektor Webhook untuk WhatsApp & Telegram',
                    'High-Performance Asynchronous Request Handling',
                    'Swagger & Redoc API Documentation',
                    'File Docker Compose Siap Deployment'
                ])
            ],
            [
                'id' => 'prod-custom-web',
                'name' => 'Jasa Pembuatan Web Custom',
                'category' => 'Full-Stack Service',
                'price' => 1499000,
                'old_price' => 2500000,
                'icon' => 'web',
                'color' => 'text-primary',
                'badge' => 'Limited Slots',
                'description' => 'Layanan pengembangan web kustom full-stack profesional bergaransi dengan performa kilat, SEO-friendly, dan manajemen admin lengkap.',
                'image' => '',
                'deliverables' => json_encode([
                    'Kustomisasi Desain UI/UX Premium (Figma)',
                    'Teknologi Front-End Modern (Next.js / Vite)',
                    'Full-Stack Development & Clean Backend API',
                    'Sistem CMS / Dashboard Admin Kustom',
                    'Bantuan Setup Domain & Server Deployment (1 Tahun)',
                    'Garansi Pemeliharaan & Keamanan (6 Bulan)'
                ])
            ]
        ];

        $stmtInsert = $pdo->prepare("INSERT INTO `products` (`id`, `name`, `category`, `price`, `old_price`, `icon`, `color`, `badge`, `description`, `image`, `deliverables`) VALUES (:id, :name, :category, :price, :old_price, :icon, :color, :badge, :description, :image, :deliverables)");
        foreach ($defaultProducts as $product) {
            $stmtInsert->execute($product);
        }
    }

    // 6. Seed default projects if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM `projects`");
    if ($stmt->fetchColumn() == 0) {
        $defaultProjects = [
            [
                'id' => 'laravel-mig',
                'title' => 'Migrasi Website PHP ke Laravel MVC',
                'tag' => 'Web Security & Re-engineering',
                'desc_text' => 'Mengubah web legacy berstruktur skripting terurai PHP lama menjadi basis framework MVC modern Laravel. Fokus utama adalah mengkonsolidasikan lapisan keamanan data, routing terpusat, dan menyederhanakan alur maintenance tim.',
                'icon' => 'security',
                'color' => 'text-primary',
                'category_tag' => 'web',
                'badge' => 'Live & Secure',
                'tech' => json_encode(['Laravel', 'PHP 8', 'MySQL']),
                'specs' => json_encode([
                    ['k' => 'Paradigma', 'v' => 'Model View Controller (MVC)'],
                    ['k' => 'Enkripsi & Hash', 'v' => 'Bcrypt Password Hashing & CSRF Tokens Protection'],
                    ['k' => 'Database', 'v' => 'MySQL Migration with Eloquent ORM'],
                    ['k' => 'Security Engine', 'v' => 'Prepared statements & SQL Injection Shield']
                ]),
                'flow' => 'User -> Route middleware -> Controller Layer -> DB Service Protection -> Blade UI Engine',
                'media' => json_encode([])
            ],
            [
                'id' => 'qris-abs',
                'title' => 'Sistem Absensi Berbasis QRIS OpenCV',
                'tag' => 'Computer Vision & IoT Automation',
                'desc_text' => 'Menciptakan mesin pencatat kehadiran karyawan digital cerdas berbasis pengolahan gambar (image processing) dengan kamera terminal desktop. Program secara dinamis menghasilkan kode QR acak terenkripsi dan merekam riwayat absen presisi.',
                'icon' => 'qr_code_scanner',
                'color' => 'text-secondary',
                'category_tag' => 'ai',
                'badge' => 'OpenCV Connected',
                'tech' => json_encode(['Python', 'OpenCV', 'SQLite']),
                'specs' => json_encode([
                    ['k' => 'Bahasa Inti', 'v' => 'Python (OOP Pattern)'],
                    ['k' => 'Library Visual', 'v' => 'OpenCV Real-Time Decryption Engine'],
                    ['k' => 'Basis Data', 'v' => 'SQLite Light-Weight Transaction Log'],
                    ['k' => 'Sinyal Enkripsi', 'v' => 'Dynamic QR-Code Generator Matrix']
                ]),
                'flow' => 'Kamera Terminal -> OpenCV Image Capture -> Matrix Reader -> SQLite Log -> Success Output',
                'media' => json_encode([])
            ],
            [
                'id' => 'ai-bot',
                'title' => 'Template Website Landing Page Premium',
                'tag' => 'UI/UX & Front-End Creative Showcase',
                'desc_text' => 'Mengembangkan template landing page modern yang berfokus pada visual premium, interaksi dinamis, performa responsif, dan konversi pemasaran yang maksimal.',
                'icon' => 'web',
                'color' => 'text-accent',
                'category_tag' => 'web',
                'badge' => 'Responsive CSS',
                'tech' => json_encode(['HTML5', 'CSS3', 'Tailwind', 'JS']),
                'specs' => json_encode([
                    ['k' => 'Framework', 'v' => 'Tailwind CSS & Vanilla JavaScript'],
                    ['k' => 'Design Pattern', 'v' => 'Mobile First & Component-Based Layout'],
                    ['k' => 'Animation Engine', 'v' => 'GSAP & Interactive Micro-Animations'],
                    ['k' => 'Performance', 'v' => '100/100 Google PageSpeed Score Ready']
                ]),
                'flow' => 'Visitor Nav -> Interactive Hero -> Features Grid -> Pricing Table -> Lead Captured',
                'media' => json_encode([])
            ]
        ];

        $stmtInsert = $pdo->prepare("INSERT INTO `projects` (`id`, `title`, `tag`, `desc_text`, `icon`, `color`, `category_tag`, `badge`, `tech`, `specs`, `flow`, `media`) VALUES (:id, :title, :tag, :desc_text, :icon, :color, :category_tag, :badge, :tech, :specs, :flow, :media)");
        foreach ($defaultProjects as $proj) {
            $stmtInsert->execute($proj);
        }
    }

    // Safe update for 'ai-bot' project to Landing Page in existing databases
    try {
        $stmtUpdateProj = $pdo->prepare("UPDATE `projects` SET 
            `title` = :title, 
            `tag` = :tag, 
            `desc_text` = :desc_text, 
            `icon` = :icon, 
            `color` = :color,
            `category_tag` = :category_tag, 
            `badge` = :badge, 
            `tech` = :tech, 
            `specs` = :specs, 
            `flow` = :flow 
            WHERE `id` = 'ai-bot'");
        $stmtUpdateProj->execute([
            'title' => 'Template Website Landing Page Premium',
            'tag' => 'UI/UX & Front-End Creative Showcase',
            'desc_text' => 'Mengembangkan template landing page modern yang berfokus pada visual premium, interaksi dinamis, performa responsif, dan konversi pemasaran yang maksimal.',
            'icon' => 'web',
            'color' => 'text-accent',
            'category_tag' => 'web',
            'badge' => 'Responsive CSS',
            'tech' => json_encode(['HTML5', 'CSS3', 'Tailwind', 'JS']),
            'specs' => json_encode([
                ['k' => 'Framework', 'v' => 'Tailwind CSS & Vanilla JavaScript'],
                ['k' => 'Design Pattern', 'v' => 'Mobile First & Component-Based Layout'],
                ['k' => 'Animation Engine', 'v' => 'GSAP & Interactive Micro-Animations'],
                ['k' => 'Performance', 'v' => '100/100 Google PageSpeed Score Ready']
            ]),
            'flow' => 'Visitor Nav -> Interactive Hero -> Features Grid -> Pricing Table -> Lead Captured'
        ]);
    } catch (PDOException $e) {
        // Column might not exist or connection failed, skip safely
    }

} catch (PDOException $e) {
    die("Database Connection / Setup Failed: " . $e->getMessage());
}
?>
