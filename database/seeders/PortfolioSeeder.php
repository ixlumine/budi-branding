<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $techNames = [
            'Laravel',
            'Tailwind CSS',
            'MySQL',
            'Rust',
            'Tauri',
            'SQLite',
            'Next.js',
            'TypeScript',
            'Python',
            'Solana Web3',
        ];

        $technologies = collect($techNames)->mapWithKeys(function (string $name) {
            $tech = Technology::firstOrCreate(['name' => $name]);
            return [$name => $tech->id];
        });

        $featuredProjects = [
            [
                'title' => 'Fluensy — Interactive German Learning Platform',
                'slug' => 'fluensy-interactive-german-learning-platform',
                'description' => 'Platform pembelajaran bahasa Jerman berbasis web dengan modul interaktif terstruktur (B1+ hingga C1), pemutar audio-video tersinkronisasi, terjemahan kata instan, dan sistem Spaced Repetition (SRS).',
                'project_url' => 'https://github.com',
                'published_at' => now()->subDays(5)->format('Y-m-d'),
                'techs' => ['Next.js', 'TypeScript', 'Tailwind CSS', 'Python'],
            ],
            [
                'title' => 'FirstDip — DeFi & Liquidity Strategy Simulator',
                'slug' => 'firstdip-defi-liquidity-strategy-simulator',
                'description' => 'Simulator edukasi DeFi untuk berlatih mekanisme swap, bridging, simulasi biaya gas, dan strategi penyediaan likuiditas terkonsentrasi (DLMM/DAMM) secara aman tanpa risiko dana riil.',
                'project_url' => 'https://github.com',
                'published_at' => now()->subDays(12)->format('Y-m-d'),
                'techs' => ['TypeScript', 'Next.js', 'Solana Web3', 'Tailwind CSS'],
            ],
            [
                'title' => 'Multi-Branch Offline-First Retail POS & Inventory',
                'slug' => 'multi-branch-offline-first-retail-pos-inventory',
                'description' => 'Aplikasi desktop kasir dan manajemen stok multi-cabang yang dirancang offline-first menggunakan Tauri, Rust, dan SQLite lokal dengan sinkronisasi otomatis saat koneksi kembali tersedia.',
                'project_url' => 'https://github.com',
                'published_at' => now()->subDays(20)->format('Y-m-d'),
                'techs' => ['Rust', 'Tauri', 'SQLite', 'TypeScript'],
            ],
        ];

        foreach ($featuredProjects as $item) {
            $portfolio = Portfolio::create([
                'title' => $item['title'],
                'slug' => $item['slug'],
                'description' => $item['description'],
                'image' => null,
                'project_url' => $item['project_url'],
                'published_at' => $item['published_at'],
            ]);

            $attachIds = collect($item['techs'])->map(fn ($name) => $technologies[$name]);
            $portfolio->technologies()->attach($attachIds);
        }

        $allTechIds = $technologies->values();
        Portfolio::factory()->count(12)->create()->each(function (Portfolio $portfolio) use ($allTechIds) {
            $portfolio->technologies()->attach(
                $allTechIds->random(rand(2, 4))->all()
            );
        });
    }
}