@extends('layouts.app')

@section('title', 'Contact — Budi')

@section('content')
<div class="space-y-8">
  <div class="border-b border-zinc-200 dark:border-zinc-800 pb-6">
    <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-2">Get In Touch</p>
    <h1 class="text-3xl font-bold tracking-tight">Kontak &amp; Kolaborasi</h1>
    <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-2 max-w-xl">
      Terbuka untuk diskusi teknis, kolaborasi riset rekayasa perangkat lunak, maupun peluang proyek pengembangan sistem.
    </p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <div class="space-y-4">
      <a href="mailto:hello@foldss.xyz" class="block p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 hover:border-emerald-500/60 transition group shadow-sm dark:shadow-none">
        <p class="font-mono text-xs text-zinc-500">EMAIL</p>
        <p class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition mt-1">hello@foldss.xyz</p>
        <p class="text-xs text-zinc-500 mt-1">Respon tercepat untuk pertanyaan teknis &amp; kolaborasi.</p>
      </a>

      <a href="https://github.com/ixlumine" target="_blank" rel="noopener" class="block p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 hover:border-emerald-500/60 transition group shadow-sm dark:shadow-none">
        <p class="font-mono text-xs text-zinc-500">GITHUB</p>
        <p class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition mt-1">github.com/ixlumine</p>
        <p class="text-xs text-zinc-500 mt-1">Source code proyek web, simulasi, dan eksplorasi Rust/C++.</p>
      </a>

      <a href="https://linkedin.com/in/budimanurhadi" target="_blank" rel="noopener" class="block p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 hover:border-emerald-500/60 transition group shadow-sm dark:shadow-none">
        <p class="font-mono text-xs text-zinc-500">LINKEDIN</p>
        <p class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition mt-1">linkedin.com/in/budimanurhadi</p>
        <p class="text-xs text-zinc-500 mt-1">Profil akademik, rekam jejak proyek, dan jaringan profesional.</p>
      </a>
    </div>

    <form action="{{ route('contact.send') }}" method="POST" class="p-6 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 space-y-4 shadow-sm dark:shadow-none">
      @csrf
      <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">Kirim Pesan Langsung</h2>

      @if (session('success'))
        <div class="p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-xs font-mono text-emerald-700 dark:text-emerald-400">
          {{ session('success') }}
        </div>
      @endif

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">NAMA PENGIRIM</label>
        <input type="text" name="name" required placeholder="Nama atau instansi" class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-emerald-500" />
      </div>
      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">EMAIL</label>
        <input type="email" name="email" required placeholder="email@domain.com" class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-emerald-500" />
      </div>
      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">PESAN</label>
        <textarea name="message" rows="4" required placeholder="Tulis detail diskusi atau pesan di sini..." class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-emerald-500"></textarea>
      </div>
      <button type="submit" class="w-full py-2.5 rounded-lg bg-emerald-600 dark:bg-emerald-500 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-emerald-500 dark:hover:bg-emerald-400 transition">
        Kirim Pesan
      </button>
    </form>
  </div>
</div>
@endsection