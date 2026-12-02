@extends('layouts.app')

@section('title', $portfolio->title . ' — Budi')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
  <a href="{{ route('portfolio') }}" class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:underline transition">
    &larr; Kembali ke Daftar Portofolio
  </a>

  <article class="space-y-6">
    <div class="space-y-3 border-b border-zinc-200 dark:border-zinc-800 pb-6">
      <div class="flex flex-wrap items-center gap-2 text-xs font-mono">
        <span class="text-zinc-500 dark:text-zinc-400">{{ $portfolio->formatted_date }}</span>
        @foreach ($portfolio->technologies as $tech)
          <span class="px-2.5 py-0.5 rounded bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400">
            {{ $tech->name }}
          </span>
        @endforeach
      </div>
      <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 leading-tight">
        {{ $portfolio->title }}
      </h1>
    </div>

    @if ($portfolio->image)
      <div class="rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800">
        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-full max-h-[420px] object-cover">
      </div>
    @else
      <div class="h-44 rounded-xl bg-gradient-to-br from-emerald-500/15 via-zinc-100 to-zinc-200 dark:via-zinc-900 dark:to-zinc-950 border border-zinc-200 dark:border-zinc-800 p-6 flex items-end">
        <p class="font-mono text-xs text-zinc-600 dark:text-zinc-400">~/projects/{{ $portfolio->slug }}</p>
      </div>
    @endif

    @php
      $paragraphs = preg_split('/\r\n|\r|\n/', $portfolio->description, -1, PREG_SPLIT_NO_EMPTY);
    @endphp
    <div class="space-y-4 text-zinc-700 dark:text-zinc-300 leading-relaxed text-base">
      @foreach ($paragraphs as $paragraph)
        <p>{{ $paragraph }}</p>
      @endforeach
    </div>

    @if ($portfolio->project_url)
      <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800">
        <a href="{{ $portfolio->project_url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-emerald-600 dark:bg-emerald-500 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-emerald-500 dark:hover:bg-emerald-400 transition">
          Kunjungi Repository / Demo &nearr;
        </a>
      </div>
    @endif
  </article>
</div>
@endsection