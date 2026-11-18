@extends('layouts.app')

@section('title', 'Home — Budi | Software & Computational Science Engineering')

@section('content')
<div class="space-y-16">
  <!-- Hero Section -->
  <div class="flex flex-col-reverse md:flex-row items-start md:items-center justify-between gap-10 pt-2">
    <div class="space-y-5 max-w-xl">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 dark:text-emerald-400 font-mono text-xs">
        <span class="w-2 h-2 rounded-full bg-emerald-500/60 dark:bg-emerald-500 animate-pulse"></span>
        Informatics @ Universitas Ciputra &rarr; Computational Science Engineering
      </div>
        <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 leading-tight">
        Personal digital space: <span class="text-emerald-600 dark:text-emerald-400">learning, experimenting, solving.</span>
        </h1>
      <p class="text-zinc-600 dark:text-zinc-400 text-base sm:text-lg leading-relaxed">
        Halo, saya <strong class="text-zinc-900 dark:text-zinc-200 font-semibold">Budi</strong>—mahasiswa Informatika dengan fokus pada <span class="text-zinc-900 dark:text-zinc-200 font-medium">Full-Stack Web Engineering</span> dan memiliki minat pada <span class="text-zinc-900 dark:text-zinc-200 font-medium">pemodelan kuantitatif</span> di bidang <span class="text-zinc-900 dark:text-zinc-200 font-medium">Computational Science Engineering</span>.
      </p>
      <div class="flex flex-wrap items-center gap-3 pt-1">
        <a href="{{ route('portfolio') }}" class="px-5 py-2.5 rounded-lg bg-emerald-600 dark:bg-emerald-500 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-emerald-500 dark:hover:bg-emerald-400 transition-all duration-300">
          Lihat Portofolio
        </a>
        <a href="{{ route('about') }}" class="px-5 py-2.5 rounded-lg bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-zinc-800 dark:text-zinc-200 font-medium text-sm hover:border-zinc-400 dark:hover:border-zinc-600 transition-all duration-300">
          Tentang Saya
        </a>
        <a href="{{ route('blog') }}" class="px-4 py-2.5 rounded-lg text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 text-sm font-medium transition-all duration-300">
          Baca Tulisan &rarr;
        </a>
      </div>
    </div>

    <!-- Dual-Theme Avatar (Larger: 288px - 320px on Desktop) -->
    <div class="relative w-44 h-44 sm:w-56 sm:h-56 md:w-72 md:h-72 lg:w-80 lg:h-80 shrink-0 rounded-3xl bg-zinc-100/50 dark:bg-zinc-900/30 border border-zinc-200/60 dark:border-zinc-800/40 p-1.5 shadow-sm dark:shadow-none overflow-hidden">
      <div class="relative w-full h-full rounded-2xl overflow-hidden">
        <img
          src="{{ asset('images/avatar_light.jpg') }}"
          alt="Foto Profil Budi (Light)"
          fetchpriority="high"
          class="absolute inset-0 w-full h-full object-cover transition-all duration-500 ease-out opacity-100 scale-100 dark:opacity-0 dark:scale-95"
        >
        <img
          src="{{ asset('images/avatar_dark.jpg') }}"
          alt="Foto Profil Budi (Dark)"
          fetchpriority="high"
          class="absolute inset-0 w-full h-full object-cover transition-all duration-500 ease-out opacity-0 scale-105 dark:opacity-100 dark:scale-100"
        >
      </div>
    </div>
  </div>

  <!-- Core Pillars -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 shadow-sm dark:shadow-none">
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 mb-1.5">01 / WEB &amp; SYSTEMS</p>
      <h3 class="font-semibold text-zinc-900 dark:text-zinc-100 mb-1">Full-Stack &amp; Lightweight</h3>
      <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">Laravel, Next.js, dan TypeScript untuk aplikasi web yang cepat, bersih, dan terukur.</p>
    </div>
    <div class="p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 shadow-sm dark:shadow-none">
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 mb-1.5">02 / DESKTOP &amp; PERFORMANCE</p>
      <h3 class="font-semibold text-zinc-900 dark:text-zinc-100 mb-1">Rust &amp; Native Workflows</h3>
      <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">Aplikasi desktop ringan berbasis Tauri dan Rust untuk operasional ritel multi-cabang.</p>
    </div>
    <div class="p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 shadow-sm dark:shadow-none">
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 mb-1.5">03 / SIMULATION &amp; MATH</p>
      <h3 class="font-semibold text-zinc-900 dark:text-zinc-100 mb-1">Computational &amp; Quant</h3>
      <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">Simulasi likuiditas DeFi (DLMM), kalkulus terapan, dan pemodelan rekayasa komputasi.</p>
    </div>
  </div>

  <!-- Ringkasan Portofolio -->
  <div class="space-y-5">
    <div class="flex items-end justify-between">
      <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Karya Unggulan</h2>
        <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">Beberapa sistem dan simulasi yang sedang dan telah dikembangkan.</p>
      </div>
      <a href="{{ route('portfolio') }}" class="text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:underline transition">
        Semua Proyek &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      @forelse ($portfolios as $item)
        <x-portfolio-card :item="$item" />
      @empty
        <p class="text-sm text-zinc-500">Belum ada portofolio tersedia.</p>
      @endforelse
    </div>
  </div>

  <!-- Ringkasan Blog Terbaru -->
  <div class="space-y-5">
    <div class="flex items-end justify-between">
      <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Catatan &amp; Artikel Terbaru</h2>
        <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">Tulisan seputar arsitektur software, simulasi, dan catatan belajar.</p>
      </div>
      <a href="{{ route('blog') }}" class="text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:underline transition">
        Semua Artikel &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      @forelse ($latestPosts as $post)
        <x-blog-card :post="$post" />
      @empty
        <p class="text-sm text-zinc-500">Belum ada artikel tersedia.</p>
      @endforelse
    </div>
  </div>
</div>
@endsection