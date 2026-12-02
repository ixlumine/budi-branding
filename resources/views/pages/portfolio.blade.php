@extends('layouts.app')

@section('title', 'Portfolio — Budi')

@section('content')
<div class="space-y-8">
  <div class="border-b border-zinc-200 dark:border-zinc-800 pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-2">Selected Works</p>
      <h1 class="text-3xl font-bold tracking-tight">Portofolio Proyek</h1>
    </div>
    <p class="text-sm text-zinc-600 dark:text-zinc-400 max-w-md">
      Kumpulan aplikasi web, sistem desktop ritel, dan simulator kuantitatif yang dirancang dengan fokus pada keandalan dan efisiensi.
    </p>
  </div>

  <!-- Search & Sort -->
  <form method="GET" action="{{ route('portfolio') }}" class="flex flex-col sm:flex-row gap-3">
    <input
      type="text"
      name="search"
      value="{{ request('search') }}"
      placeholder="Cari judul, deskripsi, atau teknologi (mis. Rust, Laravel)..."
      class="flex-1 px-3.5 py-2.5 rounded-lg bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-emerald-500"
    />
    <div class="flex gap-2">
      <select
        name="sort"
        onchange="this.form.submit()"
        class="px-3.5 py-2.5 rounded-lg bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-emerald-500"
      >
        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
        <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
        <option value="title_asc" @selected(request('sort') === 'title_asc')>Judul (A–Z)</option>
        <option value="title_desc" @selected(request('sort') === 'title_desc')>Judul (Z–A)</option>
      </select>
      <button type="submit" class="px-4 py-2.5 rounded-lg bg-emerald-600 dark:bg-emerald-500 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-emerald-500 dark:hover:bg-emerald-400 transition">
        Cari
      </button>
      @if (request()->filled('search') || (request()->filled('sort') && request('sort') !== 'latest'))
        <a href="{{ route('portfolio') }}" class="px-3.5 py-2.5 rounded-lg bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 transition">
          Reset
        </a>
      @endif
    </div>
  </form>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse ($portfolios as $item)
      <x-portfolio-card :item="$item" />
    @empty
      <div class="col-span-full p-8 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-center text-sm text-zinc-500">
        Tidak ada proyek portofolio yang cocok dengan pencarianmu.
      </div>
    @endforelse
  </div>

  <div class="pt-4">
    {{ $portfolios->links() }}
  </div>
</div>
@endsection