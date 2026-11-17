@extends('layouts.app')

@section('title', $post['title'] . ' — Budi')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
  <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm font-medium text-emerald-400 hover:text-emerald-300 transition">
    &larr; Kembali ke Daftar Blog
  </a>

  <article class="space-y-6">
    <div class="space-y-3 border-b border-border pb-6">
      <div class="flex flex-wrap items-center gap-3 text-xs font-mono">
        <span class="px-2.5 py-1 rounded bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
          {{ $post['category'] }}
        </span>
        <span class="text-zinc-400">{{ $post['date'] }}</span>
        <span class="text-zinc-600">&bull;</span>
        <span class="text-zinc-400">{{ $post['readTime'] }}</span>
      </div>
      <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-zinc-50 leading-tight">
        {{ $post['title'] }}
      </h1>
    </div>

    <div class="h-44 rounded-xl bg-gradient-to-br from-emerald-500/15 via-zinc-900 to-zinc-950 border border-border p-6 flex items-end">
      <p class="font-mono text-xs text-zinc-400">~/blog/{{ $post['slug'] }}</p>
    </div>

    <div class="space-y-4 text-zinc-300 leading-relaxed text-base">
      @foreach ($post['content'] as $paragraph)
        <p>{{ $paragraph }}</p>
      @endforeach
    </div>
  </article>
</div>
@endsection