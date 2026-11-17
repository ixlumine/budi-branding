@extends('layouts.app')

@section('title', 'Home — Budi | Software & Computational Science Engineering')

@section('content')
<div class="space-y-16">
  <!-- Hero Section -->
  <div class="flex flex-col-reverse md:flex-row items-start md:items-center justify-between gap-8 pt-2">
    <div class="space-y-5 max-w-2xl">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/25 text-emerald-400 font-mono text-xs">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
        Informatics @ Universitas Ciputra &rarr; Computational Science Engineering
      </div>
      <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-zinc-50 leading-tight">
        Membangun sistem perangkat lunak ringan, cepat, dan terstruktur.
      </h1>
      <p class="text-zinc-400 text-base sm:text-lg leading-relaxed">
        Halo, saya <strong class="text-zinc-200 font-semibold">Budi</strong>—mahasiswa Informatika dengan fokus pada <span class="text-zinc-200">Full-Stack Web Engineering</span> dan memiliki minat pada <span class="text-zinc-200">pemodelan kuantitatif</span> di bidang <span class="text-zinc-200">Computational Science Engineering</span>.
      </p>
      <div class="flex flex-wrap items-center gap-3 pt-1">
        <a href="{{ route('portfolio') }}" class="px-5 py-2.5 rounded-lg bg-emerald-500 text-zinc-950 font-semibold text-sm hover:bg-emerald-400 transition">
          Lihat Portofolio
        </a>
        <a href="{{ route('about') }}" class="px-5 py-2.5 rounded-lg bg-card border border-border text-zinc-200 font-medium text-sm hover:border-zinc-600 transition">
          Tentang Saya
        </a>
        <a href="{{ route('blog') }}" class="px-4 py-2.5 rounded-lg text-zinc-400 hover:text-zinc-100 text-sm font-medium transition">
          Baca Tulisan &rarr;
        </a>
      </div>
    </div>

    <div class="w-28 h-28 sm:w-36 sm:h-36 shrink-0 rounded-2xl bg-gradient-to-br from-emerald-500/20 via-zinc-900 to-zinc-950 border border-border p-1.5 shadow-xl">
      <div class="w-full h-full rounded-xl bg-card flex flex-col items-center justify-center relative overflow-hidden">
        <div class="absolute inset-0 bg-[radial-gradient(#27272a_1px,transparent_1px)] [background-size:12px_12px] opacity-40"></div>
        <span class="relative font-mono text-3xl sm:text-4xl font-bold text-emerald-400">&lt;/&gt;</span>
        <span class="relative font-mono text-[11px] text-zinc-400 mt-1">foldss.xyz</span>
      </div>
    </div>
  </div>

  <!-- Core Pillars -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="p-5 rounded-xl bg-card border border-border">
      <p class="font-mono text-xs text-emerald-400 mb-1.5">01 / WEB &amp; SYSTEMS</p>
      <h3 class="font-semibold text-zinc-100 mb-1">Full-Stack &amp; Local-First</h3>
      <p class="text-sm text-zinc-400 leading-relaxed">Laravel, Next.js, TypeScript, dan arsitektur SQLite yang efisien tanpa bloatware berlebih.</p>
    </div>
    <div class="p-5 rounded-xl bg-card border border-border">
      <p class="font-mono text-xs text-emerald-400 mb-1.5">02 / DESKTOP &amp; PERFORMANCE</p>
      <h3 class="font-semibold text-zinc-100 mb-1">Rust &amp; Native Workflows</h3>
      <p class="text-sm text-zinc-400 leading-relaxed">Aplikasi desktop ringan berbasis Tauri, Rust, dan Tokio untuk operasional ritel multi-cabang.</p>
    </div>
    <div class="p-5 rounded-xl bg-card border border-border">
      <p class="font-mono text-xs text-emerald-400 mb-1.5">03 / SIMULATION &amp; MATH</p>
      <h3 class="font-semibold text-zinc-100 mb-1">Computational &amp; Quant</h3>
      <p class="text-sm text-zinc-400 leading-relaxed">Simulasi likuiditas DeFi (DLMM), kalkulus terapan, dan fondasi matematika rekayasa.</p>
    </div>
  </div>

  <!-- Ringkasan Portofolio -->
  <div class="space-y-5">
    <div class="flex items-end justify-between">
      <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Karya Unggulan</h2>
        <p class="text-sm text-zinc-400 mt-1">Beberapa sistem dan simulasi yang sedang dan telah dikembangkan.</p>
      </div>
      <a href="{{ route('portfolio') }}" class="text-sm font-medium text-emerald-400 hover:text-emerald-300 transition">
        Semua Proyek &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
      @foreach ($portfolios as $item)
        <x-portfolio-card :item="$item" />
      @endforeach
    </div>
  </div>

  <!-- Ringkasan Blog Terbaru -->
  <div class="space-y-5">
    <div class="flex items-end justify-between">
      <div>
        <h2 class="text-xl sm:text-2xl font-bold tracking-tight">Catatan &amp; Artikel Terbaru</h2>
        <p class="text-sm text-zinc-400 mt-1">Tulisan seputar arsitektur software, simulasi, dan catatan belajar.</p>
      </div>
      <a href="{{ route('blog') }}" class="text-sm font-medium text-emerald-400 hover:text-emerald-300 transition">
        Semua Artikel &rarr;
      </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      @foreach ($latestPosts as $post)
        <x-blog-card :post="$post" />
      @endforeach
    </div>
  </div>
</div>
@endsection