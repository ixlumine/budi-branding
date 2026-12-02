@extends('layouts.app')

@section('title', ($blog->exists ? 'Edit' : 'Tambah') . ' Artikel — Budi')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
  <a href="{{ route('manage.blogs.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:underline">
    &larr; Kembali ke Kelola Blog
  </a>

  <div class="p-6 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 space-y-5">
    <div>
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 uppercase">Blog Editor</p>
      <h1 class="text-2xl font-bold mt-1">{{ $blog->exists ? 'Edit Artikel' : 'Tulis Artikel Baru' }}</h1>
    </div>

    <form
      action="{{ $blog->exists ? route('manage.blogs.update', $blog) : route('manage.blogs.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-4"
    >
      @csrf
      @if ($blog->exists)
        @method('PUT')
      @endif

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">JUDUL ARTIKEL *</label>
        <input
          type="text"
          name="title"
          value="{{ old('title', $blog->title) }}"
          class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
        />
        @error('title')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-mono text-zinc-500 mb-1.5">KATEGORI *</label>
          <select
            name="category_id"
            class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
          >
            <option value="">-- Pilih Kategori --</option>
            @foreach ($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id', $blog->category_id) == $category->id)>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          @error('category_id')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-xs font-mono text-zinc-500 mb-1.5">TANGGAL PUBLIKASI *</label>
          <input
            type="date"
            name="published_at"
            value="{{ old('published_at', $blog->published_at?->format('Y-m-d')) }}"
            class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
          />
          @error('published_at')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">ISI ARTIKEL *</label>
        <textarea
          name="content"
          rows="8"
          class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
        >{{ old('content', $blog->content) }}</textarea>
        @error('content')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">GAMBAR SAMPUL (JPG/PNG/WEBP, MAX 5MB)</label>
        @if ($blog->image)
          <div class="mb-2 flex items-center gap-3">
            <img src="{{ asset('storage/' . $blog->image) }}" alt="Current cover" class="w-24 h-16 rounded object-cover border border-zinc-200 dark:border-zinc-800">
            <span class="text-xs text-zinc-500">Sampul saat ini (biarkan kosong jika tidak ingin mengganti)</span>
          </div>
        @endif
        <input
          type="file"
          name="image"
          accept="image/jpeg,image/png,image/webp"
          class="w-full text-sm text-zinc-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-mono file:bg-zinc-100 dark:file:bg-zinc-800 file:text-zinc-800 dark:file:text-zinc-200"
        />
        @error('image')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="pt-3 flex items-center gap-3">
        <button type="submit" class="px-5 py-2.5 rounded-lg bg-emerald-600 dark:bg-emerald-500 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-emerald-500 dark:hover:bg-emerald-400 transition">
          {{ $blog->exists ? 'Simpan Perubahan' : 'Publikasikan Artikel' }}
        </button>
        <a href="{{ route('manage.blogs.index') }}" class="px-4 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 text-sm">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>
@endsection