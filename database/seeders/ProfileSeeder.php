<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::updateOrCreate(
            ['id' => 1],
            [
                'name' => 'Rendika Adji Putra',
                'short_name' => 'Rendika Adji',
                'role' => 'Software Engineer & AI Enthusiast',
                'email' => 'rendika@dev.io',
                'avatar' => 'assets/pp.jpeg',
                'bio' => 'Rendika adalah mahasiswa Teknik Informatika yang aktif menyelesaikan proyek website dan computer vision berbasis Python & Laravel. Berfokus pada arsitektur kode terstruktur & perlindungan data.',
                'cv_name' => 'CV_Rendika_Adji_Putra.pdf'
            ]
        );
    }
}
