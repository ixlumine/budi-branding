@extends('layouts.app')

@section('title', $post->title . ' — Budi')

@php
  $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($post->content)) / 200));
@endphp

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
  <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:underline transition">
    &larr; Kembali ke Daftar Blog
  </a>

  <article class="space-y-6">
    <div class="space-y-3 border-b border-zinc-200 dark:border-zinc-800 pb-6">
      <div class="flex flex-wrap items-center gap-3 text-xs font-mono">
        <span class="px-2.5 py-1 rounded bg-emerald-500/10 border border-emerald-500/30 text-emerald-700 dark:text-emerald-400">
          {{ $post->category->name }}
        </span>
        <span class="text-zinc-500 dark:text-zinc-400">{{ $post->formatted_date }}</span>
        <span class="text-zinc-400">&bull;</span>
        <span class="text-zinc-500 dark:text-zinc-400">{{ $readMinutes }} min read</span>
      </div>
      <h1 class="text-2xl sm:text-4xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 leading-tight">
        {{ $post->title }}
      </h1>
    </div>

    @if ($post->image)
      <div class="rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800">
        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full max-h-[420px] object-cover">
      </div>
    @else
      <div class="h-44 rounded-xl bg-gradient-to-br from-emerald-500/15 via-zinc-100 to-zinc-200 dark:via-zinc-900 dark:to-zinc-950 border border-zinc-200 dark:border-zinc-800 p-6 flex items-end">
        <p class="font-mono text-xs text-zinc-600 dark:text-zinc-400">~/blog/{{ $post->slug }}</p>
      </div>
    @endif

    @php
      $paragraphs = preg_split('/\r\n|\r|\n/', $post->content, -1, PREG_SPLIT_NO_EMPTY);
    @endphp
    <div class="space-y-4 text-zinc-700 dark:text-zinc-300 leading-relaxed text-base">
      @foreach ($paragraphs as $paragraph)
        <p>{{ $paragraph }}</p>
      @endforeach
    </div>
  </article>

  <!-- Komentar Artikel -->
  <section class="pt-8 border-t border-zinc-200 dark:border-zinc-800 space-y-6">
    <h2 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100">
      Komentar ({{ $post->comments->count() }})
    </h2>

    @if (session('success'))
      <div class="p-3 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-xs font-mono text-emerald-700 dark:text-emerald-400">
        {{ session('success') }}
      </div>
    @endif

    <form action="{{ route('blog.comments.store', $post->slug) }}" method="POST" class="p-5 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 space-y-4 shadow-sm dark:shadow-none">
      @csrf
      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">NAMA</label>
        <input
          type="text"
          name="author_name"
          value="{{ old('author_name') }}"
          placeholder="Nama kamu"
          class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-emerald-500"
        />
        @error('author_name')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">KOMENTAR</label>
        <textarea
          name="content"
          rows="3"
          placeholder="Tulis tanggapan atau catatan..."
          class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-900 dark:text-zinc-100 focus:outline-none focus:border-emerald-500"
        >{{ old('content') }}</textarea>
        @error('content')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 dark:bg-emerald-500 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-emerald-500 dark:hover:bg-emerald-400 transition">
        Kirim Komentar
      </button>
    </form>

    <div class="space-y-3">
      @forelse ($post->comments as $comment)
        <div class="p-4 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 space-y-1.5">
          <div class="flex items-center justify-between text-xs font-mono">
            <span class="font-semibold text-zinc-900 dark:text-zinc-100">{{ $comment->author_name }}</span>
            <span class="text-zinc-500">{{ $comment->created_at->diffForHumans() }}</span>
          </div>
          <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ $comment->content }}</p>
        </div>
      @empty
        <p class="text-sm text-zinc-500">Belum ada komentar pada artikel ini.</p>
      @endforelse
    </div>
  </section>
</div>
@endsection