<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
                'tech' => ['Laravel', 'PHP 8', 'MySQL'],
                'specs' => [
                    ['k' => 'Paradigma', 'v' => 'Model View Controller (MVC)'],
                    ['k' => 'Enkripsi & Hash', 'v' => 'Bcrypt Password Hashing & CSRF Tokens Protection'],
                    ['k' => 'Database', 'v' => 'MySQL Migration with Eloquent ORM'],
                    ['k' => 'Security Engine', 'v' => 'Prepared statements & SQL Injection Shield']
                ],
                'flow' => 'User -> Route middleware -> Controller Layer -> DB Service Protection -> Blade UI Engine',
                'media' => []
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
                'tech' => ['Python', 'OpenCV', 'SQLite'],
                'specs' => [
                    ['k' => 'Bahasa Inti', 'v' => 'Python (OOP Pattern)'],
                    ['k' => 'Library Visual', 'v' => 'OpenCV Real-Time Decryption Engine'],
                    ['k' => 'Basis Data', 'v' => 'SQLite Light-Weight Transaction Log'],
                    ['k' => 'Sinyal Enkripsi', 'v' => 'Dynamic QR-Code Generator Matrix']
                ],
                'flow' => 'Kamera Terminal -> OpenCV Image Capture -> Matrix Reader -> SQLite Log -> Success Output',
                'media' => []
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
                'tech' => ['HTML5', 'CSS3', 'Tailwind', 'JS'],
                'specs' => [
                    ['k' => 'Framework', 'v' => 'Tailwind CSS & Vanilla JavaScript'],
                    ['k' => 'Design Pattern', 'v' => 'Mobile First & Component-Based Layout'],
                    ['k' => 'Animation Engine', 'v' => 'GSAP & Interactive Micro-Animations'],
                    ['k' => 'Performance', 'v' => '100/100 Google PageSpeed Score Ready']
                ],
                'flow' => 'Visitor Nav -> Interactive Hero -> Features Grid -> Pricing Table -> Lead Captured',
                'media' => []
            ]
        ];

        foreach ($defaultProjects as $proj) {
            Project::updateOrCreate(['id' => $proj['id']], $proj);
        }
    }
}
