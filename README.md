# Personal Branding Website — Budi (`foldss.xyz`)

Website personal branding berbasis **Laravel** yang dikembangkan untuk memenuhi tugas **AFL-1 Web Development (Universitas Ciputra)**. Website ini berfungsi sebagai ruang digital (*personal digital space*) untuk memperkenalkan identitas, latar belakang akademik, keahlian teknis, portofolio proyek, serta catatan pembelajaran.

---

## Fitur & Halaman Utama

1. **Home (`/`)**
   - Hero section dengan identitas singkat, tagline *"Personal digital space: learning, experimenting, solving."*, serta avatar responsif yang menyesuaikan tema (Light/Dark Mode).
   - Ringkasan bidang keahlian (*Full-Stack Web*, *Desktop Systems*, dan *Computational & Quant*).
   - Pratinjau karya unggulan dan artikel blog terbaru.
2. **About (`/about`)**
   - Profil lengkap mahasiswa Informatika Universitas Ciputra dan fokus rekayasa perangkat lunak menuju bidang *Computational Science Engineering*.
   - Riwayat pengalaman pengembangan proyek serta daftar keahlian teknis (*tech stack*).
3. **Portfolio (`/portfolio`)**
   - Menampilkan daftar karya/proyek menggunakan data terstruktur dari `database/dummyportfolios.php` dan komponen Blade `<x-portfolio-card />`.
   - Mencakup 3 proyek utama: **Fluensy**, **FirstDip**, dan **Multi-Branch Retail POS & Inventory**.
4. **Blog (`/blog` & `/blog/{slug}`)**
   - Menampilkan 5 artikel teknis dari `database/dummyblogs.php` menggunakan komponen `<x-blog-card />`.
   - Dilengkapi halaman detail artikel dinamis berdasarkan parameter `{slug}` dengan penanganan `404 Not Found` apabila artikel tidak ditemukan.
5. **Contact (`/contact`)**
   - Informasi kontak langsung (Email, GitHub, LinkedIn) dan formulir pengiriman pesan dengan validasi request pada Controller.
6. **Light & Dark Mode Switcher**
   - Pergantian tema cerah dan gelap berbasis Tailwind CSS (`darkMode: 'class'`) dengan penyimpanan preferensi di `localStorage` dan transisi halus pada elemen UI maupun avatar.

---

## Struktur Implementasi Laravel

Proyek ini menerapkan konsep dasar pengembangan web dengan Laravel:

```text
app/Http/Controllers/
└── PageController.php          # Mengelola logika halaman, validasi form, dan pengambilan data dummy

database/
├── dummyportfolios.php         # Data dummy portofolio (3 proyek)
└── dummyblogs.php              # Data dummy artikel blog (5 artikel)

public/
├── css/style.css               # Custom CSS & aksesibilitas (prefers-reduced-motion)
├── images/
│   ├── avatar-light.jpg        # Avatar tema cerah
│   └── avatar-dark.jpg         # Avatar tema gelap
└── favicon.svg                 # Ikon tab browser

resources/views/
├── components/
│   ├── navbar.blade.php        # Komponen navigasi responsif + tombol ganti tema
│   ├── footer.blade.php        # Komponen footer
│   ├── portfolio-card.blade.php# Komponen card portofolio reusable
│   └── blog-card.blade.php     # Komponen card artikel blog reusable
├── layouts/
│   └── app.blade.php           # Layout utama (@yield, tema, preload aset)
└── pages/
    ├── home.blade.php          # Halaman Beranda
    ├── about.blade.php         # Halaman Tentang Saya
    ├── portfolio.blade.php     # Halaman Portofolio
    ├── blog.blade.php          # Halaman Daftar Blog
    ├── blog-detail.blade.php   # Halaman Detail Artikel Blog
    └── contact.blade.php       # Halaman Kontak

routes/
└── web.php                     # Definisi named routes yang dikelompokkan ke PageController
```

---

## Cara Menjalankan Proyek

### Prasyarat
- PHP >= 8.2
- Composer
- Web server lokal (Laravel Herd, Laragon, XAMPP, atau PHP built-in server)

### Langkah Instalasi

1. **Clone repository ini**
   ```bash
   git clone https://github.com/ixlumine/budi-branding.git
   cd budi-branding
   ```

2. **Install dependensi PHP**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi environment dan generate key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Jalankan server lokal Laravel**
   ```bash
   php artisan serve
   ```

5. **Buka di browser**
   Akses `http://127.0.0.1:8000` (atau domain lokal seperti `http://budi-branding.test` jika menggunakan Laravel Herd/Laragon).

---

## Penjelasan Penggunaan AI

Dalam pengembangan proyek ini, AI generatif (**Gemini**) digunakan sebagai alat bantu pembelajaran dan asisten pengembangan dengan rincian pemanfaatan sebagai berikut:

- **Perancangan Struktur & Prototyping UI:** Membantu menyusun kerangka awal HTML/Tailwind CSS yang responsif serta memecahnya ke dalam arsitektur Blade Layout (`@extends`, `@section`, `@yield`) dan Anonymous Blade Components (`<x-... />`).
- **Penyempurnaan Copywriting:** Membantu menyusun redaksi teks profil, ringkasan proyek, dan struktur artikel dummy agar lebih jelas dan profesional.
- **Debugging & Aset Visual:** Membantu mengidentifikasi kesalahan pemanggilan *named route* (`RouteNotFoundException`), mengimplementasikan transisi tema gelap/terang, serta menghasilkan ilustrasi avatar dua tema (`avatar-light.jpg` dan `avatar-dark.jpg`).

Seluruh struktur kode, alur *routing*, *controller*, pemisahan data dummy, dan komponen Blade telah ditinjau, disesuaikan, serta dipahami sepenuhnya untuk keperluan evaluasi proyek.