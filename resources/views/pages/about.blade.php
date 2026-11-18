@extends('layouts.app')

@section('title', 'About — Budi')

@section('content')
<div class="space-y-10">
  <div class="border-b border-zinc-200 dark:border-zinc-800 pb-6">
    <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-2">About Me</p>
    <h1 class="text-3xl font-bold tracking-tight">Profil, Latar Belakang &amp; Fokus Rekayasa</h1>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-5 text-zinc-700 dark:text-zinc-300 leading-relaxed">
      <p>
        Saya adalah mahasiswa program studi <strong class="text-zinc-900 dark:text-zinc-100">Informatika di Universitas Ciputra</strong> dengan ketertarikan kuat pada pengembangan perangkat lunak berkinerja tinggi, arsitektur sistem <em class="text-zinc-800 dark:text-zinc-200">self-hosted</em>, dan pemodelan matematis.
      </p>
      <p>
        Dalam membangun perangkat lunak, saya berfokus pada arsitektur yang ringan dan efisien: meminimalkan latensi, menjaga struktur sistem tetap sederhana, serta merancang antarmuka yang bersih dan responsif. Saat ini saya juga tengah mempersiapkan transisi akademik ke bidang <strong class="text-zinc-900 dark:text-zinc-100">Computational Science Engineering</strong> di Jerman dengan mendalami kalkulus, fisika dasar, C++, dan bahasa Jerman (target CEFR C1).
      </p>

      <div class="pt-4 space-y-4">
        <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Pengalaman &amp; Aktivitas Utama</h2>
        <div class="space-y-4 border-l-2 border-zinc-200 dark:border-zinc-800 pl-4">
          <div>
            <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">2026 — Sekarang</span>
            <h3 class="font-semibold text-zinc-900 dark:text-zinc-100">Creator &amp; Lead Developer — Fluensy (fluensy.foldss.xyz)</h3>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">Mengembangkan platform pembelajaran bahasa Jerman interaktif (level A1 hingga C1) yang dilengkapi sistem pengulangan berkala (SRS), latihan tata bahasa adaptif, serta modul simulasi ujian berbasis kurikulum terstruktur.</p>
          </div>
          <div>
            <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">2026 — Sekarang</span>
            <h3 class="font-semibold text-zinc-900 dark:text-zinc-100">System Architect — Multi-Branch Retail POS &amp; Inventory</h3>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">Mengembangkan arsitektur aplikasi desktop Windows berbasis Rust dan Tauri dengan sinkronisasi latar belakang untuk operasional 3 cabang toko ritel dan 1 gudang.</p>
          </div>
          <div>
            <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400">2026</span>
            <h3 class="font-semibold text-zinc-900 dark:text-zinc-100">Builder — FirstDip DeFi Liquidity Simulator</h3>
            <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">Membangun simulator eksekusi likuiditas untuk memodelkan mekanisme discrete bin pada Meteora DLMM.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="space-y-6">
      <div class="p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 space-y-3 shadow-sm dark:shadow-none">
        <h2 class="text-sm font-mono uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Pendidikan</h2>
        <div>
          <h3 class="font-semibold text-zinc-900 dark:text-zinc-100">Universitas Ciputra</h3>
          <p class="text-sm text-zinc-600 dark:text-zinc-400">S1 Informatika (Computer Science)</p>
          <p class="text-xs font-mono text-zinc-500 mt-1">Semester 3</p>
        </div>
        <div class="pt-2 border-t border-zinc-100 dark:border-zinc-800/70">
          <h3 class="font-semibold text-zinc-900 dark:text-zinc-100 text-sm">Academic Roadmap</h3>
          <p class="text-xs text-zinc-600 dark:text-zinc-400 mt-0.5">Persiapan studi lanjut Computational Science Engineering (RWTH Aachen / ETH Zurich) &amp; sertifikasi Goethe/TestDaF.</p>
        </div>
      </div>

      <div class="p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 space-y-4 shadow-sm dark:shadow-none">
        <h2 class="text-sm font-mono uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Keahlian Teknis</h2>
        <div>
          <p class="text-xs text-zinc-500 mb-2">Web &amp; Backend</p>
          <div class="flex flex-wrap gap-1.5 font-mono text-xs">
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Laravel / PHP</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Next.js</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">TypeScript</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Tailwind CSS</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Prisma &amp; SQLite</span>
          </div>
        </div>
        <div>
          <p class="text-xs text-zinc-500 mb-2">Systems &amp; Scientific</p>
          <div class="flex flex-wrap gap-1.5 font-mono text-xs">
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Rust</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Tauri</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">C++</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Python</span>
            <span class="px-2.5 py-1 rounded bg-zinc-100 dark:bg-zinc-800/80 text-zinc-800 dark:text-zinc-200 border border-zinc-200 dark:border-zinc-700">Git / Linux</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection