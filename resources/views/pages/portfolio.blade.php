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

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($portfolios as $item)
      <x-portfolio-card :item="$item" />
    @endforeach
  </div>
</div>
@endsection