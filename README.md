# Personal Branding Website — Budi (`foldss.xyz`)

Website personal branding berbasis **Laravel** yang dikembangkan untuk memenuhi tugas **AFL-1 Web Development (Universitas Ciputra)**. Website ini berfungsi sebagai ruang digital (*personal digital space*) untuk memperkenalkan identitas, latar belakang akademik, keahlian teknis, portofolio proyek, serta catatan pembelajaran.

---

## Fitur & Halaman Utama

### Halaman
* **Home (`/`)** — Ringkasan profil, tagline *"Personal digital space: learning, experimenting, solving."*, fokus keahlian utama, serta pratinjau karya unggulan dan artikel terbaru.
* **About (`/about`)** — Latar belakang pendidikan di Informatika Universitas Ciputra, arah minat menuju *Computational Science Engineering*, rekam jejak proyek, dan daftar *tech stack*.
* **Portfolio (`/portfolio`)** — Katalog proyek yang dirender secara dinamis menggunakan Blade Component, menampilkan **Fluensy**, **FirstDip**, dan **Multi-Branch Retail POS & Inventory**.
* **Blog (`/blog` & `/blog/{slug}`)** — Daftar tulisan teknis lengkap dengan halaman baca detail berbasis *slug* serta penanganan `404 Not Found` untuk URL yang tidak valid.
* **Contact (`/contact`)** — Tautan langsung ke Email, GitHub, dan LinkedIn, disertai formulir pesan dengan validasi server-side di Controller.

### Fitur Antarmuka
* **Dual-Theme Switcher (Light & Dark Mode)** — Pergantian tema cerah dan gelap berbasis Tailwind CSS (`darkMode: 'class'`) yang menyimpan preferensi pengguna di `localStorage`, lengkap dengan transisi halus pada elemen UI dan avatar.
* **Responsive & Modular UI** — Tata letak adaptif untuk desktop maupun mobile dengan komponen antarmuka yang dapat digunakan kembali (*reusable Blade components*).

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
