<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    private function getPortfolios(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Fluensy — German Learning Platform',
                'category' => 'EdTech & Full-Stack Web',
                'badge' => 'fluensy.foldss.xyz',
                'description' => 'Platform pembelajaran bahasa Jerman interaktif (level A1 hingga C1) yang dilengkapi sistem pengulangan berkala (SRS), latihan tata bahasa adaptif, serta modul simulasi ujian berbasis kurikulum terstruktur.',
                'tech' => ['Next.js', 'TypeScript', 'Prisma', 'SQLite', 'Tailwind CSS'],
                'gradient' => 'from-emerald-500/20 via-teal-900/20 to-zinc-900',
            ],
            [
                'id' => 2,
                'title' => 'FirstDip — DeFi DLMM Execution Simulator',
                'category' => 'Quantitative & Simulation',
                'badge' => 'firstdip.fi',
                'description' => 'Simulator eksekusi liquidity pool untuk memodelkan distribusi likuiditas diskrit (Discrete Liquidity Market Maker / Meteora DLMM), slippage, dan skenario pergerakan harga secara presisi.',
                'tech' => ['TypeScript', 'Math Modeling', 'Web3', 'Tailwind CSS'],
                'gradient' => 'from-cyan-500/20 via-sky-900/20 to-zinc-900',
            ],
            [
                'id' => 3,
                'title' => 'Multi-Branch Retail POS & Inventory',
                'category' => 'Desktop Systems Architecture',
                'badge' => 'Offline-First Engine',
                'description' => 'Sistem kasir (POS) dan manajemen inventaris ringan untuk 3 cabang toko ritel dan 1 gudang utama. Menggunakan SQLite lokal agar tetap beroperasi penuh saat offline dengan sinkronisasi latar belakang.',
                'tech' => ['Rust', 'Tauri', 'SQLite', 'Tokio', 'WebSocket'],
                'gradient' => 'from-amber-500/20 via-orange-900/20 to-zinc-900',
            ],
        ];
    }

    private function getBlogPosts(): array
    {
        return [
            [
                'id' => 1,
                'slug' => 'arsitektur-offline-first-pos-rust-sqlite',
                'title' => 'Arsitektur Offline-First: Membangun Sistem POS Multi-Cabang dengan Rust dan SQLite',
                'date' => '14 November 2026',
                'category' => 'Systems Engineering',
                'readTime' => '6 menit baca',
                'summary' => 'Mengapa mengandalkan koneksi cloud penuh untuk kasir ritel sering menjadi bottleneck, serta bagaimana kombinasi Rust, Tauri, dan SQLite lokal menjaga transaksi tetap instan.',
                'content' => [
                    'Dalam operasional toko ritel yang memiliki beberapa cabang dan gudang terpisah, latensi jaringan atau gangguan internet tidak boleh menghentikan transaksi di meja kasir. Pendekatan cloud-only sering kali membuat aplikasi terasa lambat saat melakukan pencarian ribuan SKU barang.',
                    'Dengan menempatkan SQLite langsung di mesin lokal masing-masing cabang menggunakan runtime Rust dan Tauri, setiap transaksi baca-tulis dieksekusi dalam hitungan sub-milidetik. Konsumsi memori pun jauh lebih rendah dibandingkan aplikasi berbasis Electron.',
                    'Sinkronisasi stok antar cabang dan pemantauan oleh pemilik dilakukan secara asinkron di latar belakang menggunakan worker Tokio dan WebSocket ketika koneksi tersedia, lengkap dengan antrean event yang menjamin konsistensi data.',
                ],
            ],
            [
                'id' => 2,
                'slug' => 'digitalisasi-kurikulum-interaktif-fluensy',
                'title' => 'Dari Buku Teks ke Kurikulum Interaktif: Struktur Data Pembelajaran di Fluensy',
                'date' => '08 November 2026',
                'category' => 'Web & Automation',
                'readTime' => '5 menit baca',
                'summary' => 'Membedah proses mengubah struktur materi pembelajaran bahasa Jerman (level A1 hingga C1) menjadi skema JSON tervalidasi untuk latihan adaptif dan flashcard SRS.',
                'content' => [
                    'Membangun platform belajar bahasa dari tingkat dasar hingga lanjut seperti Fluensy memiliki tantangan utama pada struktur konten: materi mencakup tata bahasa bertahap, konteks bacaan, hingga simulasi ujian.',
                    'Alih-alih memasukkan soal secara manual satu per satu, saya merancang struktur skema JSON tervalidasi yang memetakan unit pembelajaran, bacaan, dan latihan ke dalam format yang konsisten.',
                    'Data terstruktur ini kemudian langsung dikonsumsi oleh aplikasi web untuk menghasilkan sesi belajar berbasis Spaced Repetition System (SRS) yang menyesuaikan jadwal pengulangan tiap pengguna.',
                ],
            ],
            [
                'id' => 3,
                'slug' => 'memahami-discrete-bin-dlmm-firstdip',
                'title' => 'Memahami Mekanisme Discrete Bin (DLMM) pada Simulasi Likuiditas DeFi',
                'date' => '29 Oktober 2026',
                'category' => 'Simulation & Quant',
                'readTime' => '7 menit baca',
                'summary' => 'Catatan teknis di balik pengembangan FirstDip: bagaimana likuiditas dikelompokkan ke dalam bin harga diskrit dan dampaknya terhadap efisiensi modal.',
                'content' => [
                    'Berbeda dengan Automated Market Maker (AMM) konvensional yang menyebarkan likuiditas secara kontinu dari nol hingga tak hingga, model Discrete Liquidity Market Maker (DLMM) membagi rentang harga ke dalam kotak-kotak (bin) diskrit.',
                    'Di dalam setiap bin, pertukaran aset terjadi pada harga tetap tanpa slippage internal hingga likuiditas pada bin tersebut habis dan berpindah ke bin berikutnya.',
                    'Melalui FirstDip, saya memodelkan distribusi likuiditas lintas bin untuk menguji bagaimana berbagai strategi penyediaan likuiditas bereaksi terhadap volatilitas pasar.',
                ],
            ],
            [
                'id' => 4,
                'slug' => 'mengapa-sqlite-relevan-aplikasi-modern',
                'title' => 'Mengapa SQLite Masih Menjadi Pilihan Utama untuk Aplikasi Self-Hosted Modern',
                'date' => '19 Oktober 2026',
                'category' => 'Backend Architecture',
                'readTime' => '4 menit baca',
                'summary' => 'Meninjau ulang paradigma database server terpisah versus database embedded yang ringan, mudah di-backup, dan sangat cepat dengan mode WAL.',
                'content' => [
                    'Banyak proyek skala kecil hingga menengah langsung menggunakan arsitektur database terpisah yang menambah kompleksitas deployment dan biaya infrastruktur bulanan.',
                    'Dengan mengaktifkan Write-Ahead Logging (WAL) mode, SQLite mampu menangani konkurensi baca yang sangat tinggi sekaligus menjaga integritas transaksi ACID dalam satu berkas tunggal.',
                    'Bagi pengembang yang mengutamakan arsitektur self-hosted dan portabilitas, SQLite memberikan keseimbangan ideal antara kecepatan eksekusi dan kemudahan pemeliharaan.',
                ],
            ],
            [
                'id' => 5,
                'slug' => 'persiapan-computational-science-engineering',
                'title' => 'Persiapan Transisi ke Computational Science Engineering: Matematika, Fisika & C++',
                'date' => '05 Oktober 2026',
                'category' => 'Academic Journey',
                'readTime' => '5 menit baca',
                'summary' => 'Menghubungkan fondasi rekayasa perangkat lunak dengan metode numerik, persamaan diferensial, dan pemrograman ilmiah untuk studi teknik komputasi.',
                'content' => [
                    'Computational Science Engineering (CSE) berada di irisan antara matematika terapan, ilmu komputer, dan rekayasa fisika—mulai dari simulasi dinamika fluida hingga sistem robotika probabilistik.',
                    'Selain menjaga performa akademik di bidang Informatika, saya menyusun peta belajar sistematis yang mencakup kalkulus multivariabel, aljabar linear, mekanika dasar, serta penguatan bahasa C++ untuk komputasi berkinerja tinggi.',
                    'Kombinasi kemampuan rekayasa perangkat lunak modern dan pemodelan matematis menjadi fondasi penting untuk membangun perangkat lunak simulasi yang akurat.',
                ],
            ],
        ];
    }

    public function home()
    {
        return view('pages.home', [
            'portfolios' => $this->getPortfolios(),
            'latestPosts' => array_slice($this->getBlogPosts(), 0, 2),
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }

    public function portfolio()
    {
        return view('pages.portfolio', [
            'portfolios' => $this->getPortfolios(),
        ]);
    }

    public function blog()
    {
        return view('pages.blog', [
            'posts' => $this->getBlogPosts(),
        ]);
    }

    public function blogDetail(string $slug)
    {
        $post = collect($this->getBlogPosts())->firstWhere('slug', $slug);

        abort_if(! $post, 404);

        return view('pages.blog-detail', [
            'post' => $post,
        ]);
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        return back()->with('success', 'Pesan berhasil dikirim! Terima kasih sudah menghubungi.');
    }
}