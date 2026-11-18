@extends('layouts.app')

@section('title', 'Blog — Budi')

@section('content')
<div class="space-y-8">
  <div class="border-b border-zinc-200 dark:border-zinc-800 pb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-2">Engineering Notes</p>
      <h1 class="text-3xl font-bold tracking-tight">Blog &amp; Tulisan Teknis</h1>
    </div>
    <p class="text-sm text-zinc-600 dark:text-zinc-400 max-w-md">
      Dokumentasi pembelajaran seputar pengembangan sistem, simulasi, dan persiapan rekayasa komputasi.
    </p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @foreach ($posts as $post)
      <x-blog-card :post="$post" />
    @endforeach
  </div>
</div>
@endsection