<?php

return [
    [
        'id' => 1,
        'slug' => 'arsitektur-offline-first-pos-rust-sqlite',
        'title' => 'Arsitektur Offline-First: Membangun Sistem POS Multi-Cabang dengan Rust dan SQLite',
        'date' => '14 November 2026',
        'category' => 'Systems Engineering',
        'readTime' => '6 menit baca',
        'summary' => 'Mengapa mengandalkan koneksi cloud penuh untuk kasir ritel sering menjadi bottleneck, serta bagaimana kombinasi Rust, Tauri, dan penyimpanan lokal menjaga transaksi tetap instan.',
        'content' => [
            'Dalam operasional toko ritel yang memiliki beberapa cabang dan gudang terpisah, latensi jaringan atau gangguan internet tidak boleh menghentikan transaksi di meja kasir. Pendekatan cloud-only sering kali membuat aplikasi terasa lambat saat melakukan pencarian ribuan SKU barang.',
            'Dengan menempatkan mesin database langsung di komputer lokal masing-masing cabang menggunakan runtime Rust dan Tauri, setiap transaksi baca-tulis dieksekusi dalam hitungan sub-milidetik. Konsumsi memori pun jauh lebih rendah dibandingkan aplikasi berbasis Electron.',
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
        'slug' => 'arsitektur-lightweight-self-hosted-modern',
        'title' => 'Prinsip Kesederhanaan Arsitektur untuk Aplikasi Self-Hosted Modern',
        'date' => '19 Oktober 2026',
        'category' => 'Backend Architecture',
        'readTime' => '4 menit baca',
        'summary' => 'Meninjau ulang paradigma infrastruktur terdistribusi yang kompleks versus arsitektur ringan yang mudah dipelihara, cepat, dan hemat sumber daya.',
        'content' => [
            'Banyak proyek skala kecil hingga menengah langsung mengadopsi arsitektur microservices berlapis yang justru menambah latensi jaringan serta kompleksitas pemeliharaan.',
            'Dengan memprioritaskan desain monolitik yang modular dan penyimpanan lokal berkecepatan tinggi, aplikasi mampu menangani ribuan permintaan per detik dengan jejak memori minimal.',
            'Pendekatan ini memberikan keseimbangan ideal antara kecepatan eksekusi, portabilitas deployment, dan keandalan operasional jangka panjang.',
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