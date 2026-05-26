<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio main page.
     */
    public function index()
    {
        // Fetch profile config
        $profile = Profile::find(1);
        if (!$profile) {
            $profile = (object) [
                'name' => 'Rendika Adji Putra',
                'short_name' => 'Rendika Adji',
                'role' => 'Software Engineer & AI Enthusiast',
                'email' => 'rendika@dev.io',
                'avatar' => 'assets/pp.jpeg',
                'bio' => 'Rendika adalah mahasiswa Teknik Informatika yang aktif menyelesaikan proyek website dan computer vision berbasis Python & Laravel. Berfokus pada arsitektur kode terstruktur & perlindungan data.',
                'cv_name' => 'CV_Rendika_Adji_Putra.pdf'
            ];
        }

        // Fetch products
        $products = Product::orderBy('created_at', 'desc')->get();

        // Fetch projects
        $projects = Project::orderBy('created_at', 'desc')->get();

        return view('portfolio', compact('profile', 'products', 'projects'));
    }
}
