<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
                'media' => [],
                'deliverables' => [
                    'Full Source Code Laravel 11/10',
                    'Authentication Ready (JWT & Sanctum API)',
                    'Security Shield (Rate Limiting, XSS Protection, SQLi Prevention)',
                    'Repository-Service Clean Architecture Pattern',
                    'Dokumentasi Integrasi Lengkap (PDF)',
                    'Gratis Update Selamanya (Lifetime Updates)'
                ]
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
                'media' => [],
                'deliverables' => [
                    'Full Source Code Python & OpenCV',
                    'Sistem Face Recognition & QR Scanner Module',
                    'Dashboard Absensi Karyawan (Admin Panel)',
                    'Database SQLite Terintegrasi',
                    'Panduan Instalasi & Kalibrasi Kamera',
                    'Konsultasi Setup Awal Gratis'
                ]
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
                'media' => [],
                'deliverables' => [
                    'Full Source Code FastAPI & Python',
                    'Integrasi Model NLP TensorFlow / OpenAI API',
                    'Konektor Webhook untuk WhatsApp & Telegram',
                    'High-Performance Asynchronous Request Handling',
                    'Swagger & Redoc API Documentation',
                    'File Docker Compose Siap Deployment'
                ]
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
                'media' => [],
                'deliverables' => [
                    'Kustomisasi Desain UI/UX Premium (Figma)',
                    'Teknologi Front-End Modern (Next.js / Vite)',
                    'Full-Stack Development & Clean Backend API',
                    'Sistem CMS / Dashboard Admin Kustom',
                    'Bantuan Setup Domain & Server Deployment (1 Tahun)',
                    'Garansi Pemeliharaan & Keamanan (6 Bulan)'
                ]
            ]
        ];

        foreach ($defaultProducts as $product) {
            Product::updateOrCreate(['id' => $product['id']], $product);
        }
    }
}
