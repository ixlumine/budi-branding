# Personal Branding Website — Budi (`foldss.xyz`)

Website personal branding berbasis **Laravel** dan **MySQL** yang dikembangkan sebagai kelanjutan dari tugas **AFL-1** menuju **AFL-2 Web Development (Universitas Ciputra)**. Website ini berfungsi sebagai ruang digital (*personal digital space*) yang kini mengelola data portofolio, artikel blog, kategori, teknologi, serta komentar secara dinamis melalui database relasional.

## Fitur & Halaman Utama

### 1. Halaman Publik

* **Home (`/`)** — Ringkasan profil, tagline *"Personal digital space: learning, experimenting, solving."*, fokus keahlian utama, serta pratinjau karya unggulan dan artikel terbaru dari database.

* **About (`/about`)** — Latar belakang pendidikan di Informatika Universitas Ciputra, arah minat menuju *Computational Science Engineering*, rekam jejak proyek, dan daftar *tech stack*.

* **Portfolio (`/portfolio` & `/portfolio/{slug}`)** — Katalog proyek dinamis dari MySQL yang dilengkapi fitur **pencarian** (judul, deskripsi, teknologi), **pengurutan** (terbaru, terlama, judul A–Z/Z–A), **pagination**, serta halaman detail proyek berbasis *slug*.

* **Blog (`/blog` & `/blog/{slug}`)** — Daftar tulisan teknis dengan **pencarian** (judul, isi artikel, kategori), **pengurutan**, **pagination**, halaman baca detail berbasis *slug*, serta fitur kirim dan tampil komentar pembaca (`blog_comments`).

* **Contact (`/contact`)** — Tautan langsung ke Email, GitHub, dan LinkedIn, disertai formulir pesan dengan validasi server-side.

### 2. Halaman Pengelolaan Data (`/manage`)

* **Kelola Portofolio (`/manage/portfolios`)** — Operasi CRUD lengkap (tambah, lihat, ubah, hapus) dengan relasi *many-to-many* ke tabel `technologies` (mendukung pilihan checkbox maupun input teknologi baru).

* **Kelola Blog (`/manage/blogs`)** — Operasi CRUD lengkap dengan pembuatan *slug* otomatis dari judul, pemilihan kategori (`categories`), dan pengelolaan isi artikel.

* **Upload Gambar & Manajemen Storage** — Validasi unggahan gambar (`jpg`, `jpeg`, `png`, `webp`, maksimal **5MB**) ke disk `public`, mempertahankan gambar lama saat edit jika tidak diganti, serta otomatis menghapus file lama dari storage saat gambar diperbarui atau data dihapus.

* **Validasi & Konfirmasi** — Pesan validasi per kolom (`@error`), pengisian ulang input otomatis (`old()`), notifikasi status operasi, serta modal konfirmasi sebelum menghapus data.

### 3. Fitur Antarmuka

* **Dual-Theme Switcher (Light & Dark Mode)** — Pergantian tema cerah dan gelap berbasis Tailwind CSS (`darkMode: 'class'`) yang menyimpan preferensi pengguna di `localStorage`, lengkap dengan transisi halus pada elemen UI dan avatar dua tema.

* **Responsive & Modular UI** — Tata letak adaptif untuk desktop maupun mobile menggunakan Blade Layout dan komponen reusable.

## Arsitektur Database & Relasi

Aplikasi menggunakan **MySQL** dengan 6 tabel utama yang dikelola melalui Laravel Migration, Eloquent Model, Factory, dan Seeder:

* **`technologies` & `portfolios` (`portfolio_technologies`)** — Relasi *Many-to-Many* (`belongsToMany`); satu portofolio dapat menggunakan banyak teknologi.

* **`categories` & `blogs`** — Relasi *One-to-Many* (`hasMany` / `belongsTo`); setiap artikel blog terhubung ke satu kategori.

* **`blogs` & `blog_comments`** — Relasi *One-to-Many* (`hasMany` / `belongsTo`) dengan `cascadeOnDelete()`; setiap artikel dapat memiliki banyak komentar.

## Struktur Implementasi Laravel

```
app/
├── Http/Controllers/
│   ├── PageController.php             # Mengelola halaman publik, search, sort, pagination, & komentar
│   ├── ManagePortfolioController.php  # Mengelola CRUD portofolio, relasi teknologi, & upload gambar
│   └── ManageBlogController.php       # Mengelola CRUD artikel blog, slug otomatis, & upload sampul
└── Models/
    ├── Portfolio.php                  # Model Portofolio (relasi technologies, casts, formatted_date)
    ├── Technology.php                 # Model Teknologi (relasi portfolios)
    ├── Blog.php                   # Model Blog (relasi category & comments, casts, formatted_date)
    ├── Category.php                   # Model Kategori (relasi blogs)
    └── BlogComment.php                # Model Komentar Blog (relasi blog)

database/
├── factories/                         # Factory Faker untuk Technology, Portfolio, Category, Blog, BlogComment
├── migrations/                        # 6 file migration skema tabel & foreign key constraints
└── seeders/
    ├── DatabaseSeeder.php             # Entry point pemanggilan seeder
    ├── PortfolioSeeder.php            # Seeder 10 teknologi & 15 portofolio (3 unggulan + 12 dummy)
    └── BlogSeeder.php                 # Seeder 4 kategori, 25 artikel blog, & komentar acak

public/
├── css/style.css                      # Custom CSS & aksesibilitas (prefers-reduced-motion)
├── images/
│   ├── avatar_light.jpg               # Avatar tema cerah
│   └── avatar_dark.jpg                # Avatar tema gelap
└── favicon.svg                        # Ikon tab browser

resources/views/
├── components/
│   ├── navbar.blade.php               # Navigasi responsif (publik + menu Manage) & theme switcher
│   ├── footer.blade.php               # Komponen footer
│   ├── portfolio-card.blade.php       # Komponen card portofolio dinamis
│   └── blog-card.blade.php            # Komponen card artikel blog dinamis
├── layouts/
│   └── app.blade.php                  # Layout utama (@yield, tema, preload aset)
├── manage/
│   ├── portfolios/                    # Halaman daftar (index), form tambah/edit, & modal hapus portofolio
│   └── blogs/                         # Halaman daftar (index), form tambah/edit, & modal hapus blog
└── pages/
    ├── home.blade.php                 # Halaman Beranda
    ├── about.blade.php                # Halaman Tentang Saya
    ├── portfolio.blade.php            # Halaman Daftar Portofolio (search, sort, pagination)
    ├── portfolio-detail.blade.php     # Halaman Detail Proyek
    ├── blog.blade.php                 # Halaman Daftar Blog (search, sort, pagination)
    ├── blog-detail.blade.php          # Halaman Detail Artikel & Komentar
    └── contact.blade.php              # Halaman Kontak

routes/
└── web.php                            # Definisi named routes publik & grup resource /manage

```

## Cara Menjalankan Proyek

### Prasyarat

* PHP >= 8.5

* Composer

* MySQL Server (dapat dijalankan via DBngin, Laragon, XAMPP, atau standalone MySQL 8.0+)

* Web server lokal (Laravel Herd, Laragon, atau PHP built-in server)

### Langkah Instalasi

1. **Clone repository ini**

   ```
   git clone https://github.com/ixlumine/budi-branding.git
   cd budi-branding
   
   ```

2. **Install dependensi PHP**

   ```
   composer install
   
   ```

3. **Salin file konfigurasi environment dan generate application key**

   ```
   cp .env.example .env
   php artisan key:generate
   
   ```

4. **Buat database MySQL dan sesuaikan konfigurasi `.env`**
   Pastikan service MySQL aktif pada port `3306`, buat database kosong bernama `budi_branding`, lalu sesuaikan bagian database di file `.env`:

   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=budi_branding
   DB_USERNAME=root
   DB_PASSWORD=
   
   ```

5. **Jalankan migration dan seeder database**
   Perintah berikut akan membuat seluruh tabel beserta data awal (15 portofolio, 4 kategori, 25 artikel blog, dan komentar):

   ```
   php artisan migrate --seed
   
   ```

6. **Buat symbolic link untuk public storage**
   Langkah ini wajib dijalankan agar gambar yang diunggah melalui halaman pengelolaan dapat diakses oleh browser:

   ```
   php artisan storage:link
   
   ```

7. **Jalankan server lokal Laravel**

   ```
   php artisan serve
   
   ```

8. **Buka di browser**

   * Halaman Publik: `http://127.0.0.1:8000` (atau `http://budi-branding.test` jika menggunakan Laravel Herd/Laragon)

   * Halaman Pengelolaan Data: `http://127.0.0.1:8000/manage/portfolios` dan `http://127.0.0.1:8000/manage/blogs`

## Penjelasan Penggunaan AI

Dalam pengembangan proyek ini, AI generatif (**Gemini**) digunakan sebagai alat bantu pembelajaran dan asisten pengembangan dengan rincian pemanfaatan sebagai berikut:

* **Perancangan Arsitektur Database & Eloquent:** Membantu memetakan struktur 6 tabel relasional pada Migration, mendefinisikan relasi `belongsToMany`, `hasMany`, dan `belongsTo` pada Model, serta menyusun Factory dan Seeder agar memenuhi skenario pengujian pagination, search, dan sort.

* **Implementasi CRUD, Validasi, & Manajemen File:** Membantu menyusun alur validasi server-side, pengelolaan *slug* unik otomatis, serta penanganan unggah dan hapus file gambar pada disk `public` Laravel Storage.

* **Integrasi Antarmuka & Debugging:** Membantu mengintegrasikan komponen Blade AFL-1 dengan objek Eloquent Model, membangun halaman pengelolaan (`/manage`) beserta modal konfirmasi hapus yang konsisten dengan tema Light/Dark, serta mendiagnosis kendala koneksi MySQL lokal dan cache Blade.

Seluruh struktur database, relasi antarmodel, alur *routing*, *controller*, validasi, serta tampilan Blade telah ditinjau, diuji, dan dipahami sepenuhnya untuk keperluan evaluasi proyek.