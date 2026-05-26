<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Project;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Display the admin workspace console dashboard.
     */
    public function index()
    {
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

        $products = Product::orderBy('created_at', 'desc')->get();
        $projects = Project::orderBy('created_at', 'desc')->get();

        // Simulate revenue: Sum of (price * 2) for each product
        $simulatedRevenue = $products->sum(function ($p) {
            return $p->price * 2;
        });

        return view('admin.dashboard', compact('profile', 'products', 'projects', 'simulatedRevenue'));
    }

    /**
     * Save a product (add or edit).
     */
    public function saveProduct(Request $request)
    {
        $isEdit = $request->input('is_edit') === '1';
        $productId = $request->input('id');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0'],
            'old_price' => ['nullable', 'integer', 'min:0'],
            'icon' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:50'],
            'badge' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'deliverables' => ['required', 'string'],
            'media_files.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,ogg', 'max:20480'],
        ];

        if (!$isEdit) {
            $rules['id'] = ['required', 'string', 'max:50', 'unique:products,id'];
        }

        $request->validate($rules);

        // Fetch existing media if edit
        $media = [];
        if ($isEdit) {
            $product = Product::findOrFail($productId);
            $media = $product->media ?: [];
        }

        // Upload media files if any
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                if ($file->isValid()) {
                    $filename = 'product_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('products', $filename, 'public');
                    $media[] = 'storage/' . $path;
                }
            }
        }

        // Parse deliverables from newline-separated text
        $deliverables = collect(explode("\n", $request->input('deliverables')))
            ->map(fn($item) => trim($item))
            ->filter(fn($item) => $item !== '')
            ->values()
            ->toArray();

        $data = [
            'name' => $request->input('name'),
            'category' => $request->input('category'),
            'price' => $request->input('price'),
            'old_price' => $request->input('old_price'),
            'icon' => $request->input('icon'),
            'color' => $request->input('color'),
            'badge' => $request->input('badge'),
            'description' => $request->input('description'),
            'deliverables' => $deliverables,
            'media' => $media,
            'image' => count($media) > 0 ? $media[0] : '',
        ];

        if ($isEdit) {
            $product->update($data);
            $message = 'Produk <strong>' . e($product->name) . '</strong> berhasil diperbarui!';
        } else {
            $data['id'] = $productId;
            $newProduct = Product::create($data);
            $message = 'Produk <strong>' . e($newProduct->name) . '</strong> berhasil ditambahkan!';
        }

        return redirect()->route('admin.dashboard')->with('message', $message);
    }

    /**
     * Delete a product.
     */
    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.dashboard')->with('message', 'Produk berhasil dihapus secara permanen!');
    }

    /**
     * Save a project (add or edit).
     */
    public function saveProject(Request $request)
    {
        $isEdit = $request->input('is_edit') === '1';
        $projectId = $request->input('id');

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'tag' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon' => ['required', 'string', 'max:100'],
            'color' => ['required', 'string', 'max:50'],
            'category_tag' => ['required', 'string', 'max:50'],
            'badge' => ['required', 'string', 'max:100'],
            'tech' => ['required', 'string'],
            'specs' => ['required', 'string'],
            'flow' => ['required', 'string'],
            'media_files.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,mp4,webm,ogg', 'max:20480'],
        ];

        if (!$isEdit) {
            $rules['id'] = ['required', 'string', 'max:50', 'unique:projects,id'];
        }

        $request->validate($rules);

        // Fetch existing media if edit
        $media = [];
        if ($isEdit) {
            $project = Project::findOrFail($projectId);
            $media = $project->media ?: [];
        }

        // Upload media files if any
        if ($request->hasFile('media_files')) {
            foreach ($request->file('media_files') as $file) {
                if ($file->isValid()) {
                    $filename = 'project_' . time() . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('projects', $filename, 'public');
                    $media[] = 'storage/' . $path;
                }
            }
        }

        // Parse tech chips from comma separated string
        $tech = collect(explode(',', $request->input('tech')))
            ->map(fn($t) => trim($t))
            ->filter(fn($t) => $t !== '')
            ->values()
            ->toArray();

        // Parse specs from newline separated lines with Key: Value
        $specs = collect(explode("\n", $request->input('specs')))
            ->map(function ($line) {
                $parts = explode(':', $line, 2);
                if (count($parts) >= 2) {
                    return ['k' => trim($parts[0]), 'v' => trim($parts[1])];
                }
                return null;
            })
            ->filter()
            ->values()
            ->toArray();

        $data = [
            'title' => $request->input('title'),
            'tag' => $request->input('tag'),
            'desc_text' => $request->input('description'),
            'icon' => $request->input('icon'),
            'color' => $request->input('color'),
            'category_tag' => $request->input('category_tag'),
            'badge' => $request->input('badge'),
            'tech' => $tech,
            'specs' => $specs,
            'flow' => $request->input('flow'),
            'media' => $media,
        ];

        if ($isEdit) {
            $project->update($data);
            $message = 'Proyek <strong>' . e($project->title) . '</strong> berhasil diperbarui!';
        } else {
            $data['id'] = $projectId;
            $newProject = Project::create($data);
            $message = 'Proyek <strong>' . e($newProject->title) . '</strong> berhasil ditambahkan!';
        }

        return redirect()->route('admin.dashboard')->with('message', $message);
    }

    /**
     * Delete a project.
     */
    public function deleteProject($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route('admin.dashboard')->with('message', 'Proyek berhasil dihapus secara permanen!');
    }

    /**
     * Save profile settings.
     */
    public function saveProfile(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'short_name' => ['required', 'string', 'max:50'],
            'role' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:100'],
            'bio' => ['required', 'string'],
            'avatar_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,rar', 'max:20480'],
        ]);

        $profile = Profile::firstOrCreate(['id' => 1]);

        $data = [
            'name' => $request->input('name'),
            'short_name' => $request->input('short_name'),
            'role' => $request->input('role'),
            'email' => $request->input('email'),
            'bio' => $request->input('bio'),
        ];

        // Process Avatar File
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            if ($file->isValid()) {
                $filename = 'avatar_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('profile', $filename, 'public');
                $data['avatar'] = 'storage/' . $path;
            }
        }

        // Process CV File
        if ($request->hasFile('cv_file')) {
            $file = $request->file('cv_file');
            if ($file->isValid()) {
                $filename = 'cv_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('profile', $filename, 'public');
                $data['cv_name'] = 'storage/' . $path;
            }
        }

        $profile->update($data);

        return redirect()->route('admin.dashboard')->with('message', 'Pengaturan profil berhasil diperbarui!');
    }

    /**
     * Save account login settings.
     */
    public function saveAccount(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'current_password' => ['required', 'string'],
            'new_password' => ['nullable', 'string', 'min:6'],
        ]);

        $user = Auth::user();

        if (Hash::check($request->input('current_password'), $user->password)) {
            $user->username = $request->input('username');

            if ($request->filled('new_password')) {
                $user->password = Hash::make($request->input('new_password'));
            }

            $user->save();
            return redirect()->route('admin.dashboard')->with('message', 'Akun administrator berhasil diperbarui!');
        }

        return redirect()->route('admin.dashboard')->with([
            'message' => 'Kata sandi saat ini salah! Kredensial tidak dapat diperbarui.',
            'msgType' => 'error'
        ]);
    }

    /**
     * Reset database back to default seed state.
     */
    public function resetDatabase()
    {
        Product::truncate();
        Project::truncate();

        Artisan::call('db:seed', [
            '--class' => 'ProductSeeder'
        ]);

        Artisan::call('db:seed', [
            '--class' => 'ProjectSeeder'
        ]);

        return redirect()->route('admin.dashboard')->with('message', 'Seluruh database berhasil dikembalikan ke seed data bawaan!');
    }
}
