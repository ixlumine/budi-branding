<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categoryNames = [
            'Systems Engineering',
            'Web Development',
            'Quantitative & DeFi',
            'Computational Science',
        ];

        $categories = collect($categoryNames)->mapWithKeys(function (string $name) {
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
            return [$name => $category->id];
        });

        $featuredBlogs = [
            [
                'category' => 'Systems Engineering',
                'title' => 'Arsitektur Offline-First POS dengan Rust, Tauri, dan SQLite',
                'slug' => 'arsitektur-offline-first-pos-rust-sqlite',
                'content' => "Koneksi internet di cabang ritel tidak selalu stabil. Dengan memadukan Tauri, backend Rust, dan SQLite lokal sebagai sumber kebenaran utama transaksi, kasir tetap bisa memproses penjualan tanpa jeda sebelum sinkronisasi latar belakang berjalan.",
                'published_at' => now()->subDays(3)->format('Y-m-d'),
            ],
            [
                'category' => 'Quantitative & DeFi',
                'title' => 'Memahami Risiko Impermanent Loss pada Concentrated Liquidity',
                'slug' => 'memahami-risiko-impermanent-loss-concentrated-liquidity',
                'content' => "Penyediaan likuiditas terkonsentrasi meningkatkan efisiensi modal secara signifikan, tetapi mempersempit rentang harga aktif. Manajemen risiko berbasis distribusi volatilitas jauh lebih menentukan daripada sekadar mengejar APR sesaat.",
                'published_at' => now()->subDays(8)->format('Y-m-d'),
            ],
            [
                'category' => 'Web Development',
                'title' => 'Merancang Sistem Tema Light dan Dark Tanpa Kedipan Layar',
                'slug' => 'merancang-sistem-tema-light-dark-tanpa-kedipan-layar',
                'content' => "Dengan mengeksekusi pembacaan preferensi localStorage di dalam tag head sebelum body dirender, transisi antarmuka berbasis Tailwind CSS dapat mempertahankan konsistensi warna tanpa flash of unstyled theme.",
                'published_at' => now()->subDays(14)->format('Y-m-d'),
            ],
            [
                'category' => 'Computational Science',
                'title' => 'Belajar Kalkulus dan Aljabar dari First Principles untuk Komputasi',
                'slug' => 'belajar-kalkulus-aljabar-first-principles-komputasi',
                'content' => "Menurunkan identitas matematis dari definisi dasar membantu memahami perilaku numerik di balik simulasi fisika dan pemodelan statistik, bukan sekadar menghafal rumus jadi.",
                'published_at' => now()->subDays(21)->format('Y-m-d'),
            ],
            [
                'category' => 'Web Development',
                'title' => 'Digitalisasi Buku Teks Bahasa Menjadi Modul Belajar Interaktif',
                'slug' => 'digitalisasi-buku-teks-bahasa-modul-interaktif',
                'content' => "Mengubah materi teks statis menjadi struktur JSON tervalidasi memungkinkan integrasi latihan bertahap, audio sinkron, dan pengulangan berjarak untuk mempercepat penguasaan kosakata.",
                'published_at' => now()->subDays(28)->format('Y-m-d'),
            ],
        ];

        foreach ($featuredBlogs as $item) {
            Blog::create([
                'category_id' => $categories[$item['category']],
                'title' => $item['title'],
                'slug' => $item['slug'],
                'content' => $item['content'],
                'image' => null,
                'published_at' => $item['published_at'],
            ]);
        }

        Blog::factory()->count(20)->create();

        Blog::all()->each(function (Blog $blog) {
            BlogComment::factory()
                ->count(rand(1, 7))
                ->create(['blog_id' => $blog->id]);
        });
    }
}