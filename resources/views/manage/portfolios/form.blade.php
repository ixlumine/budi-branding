@extends('layouts.app')

@section('title', ($portfolio->exists ? 'Edit' : 'Tambah') . ' Portofolio — Budi')

@php
  $checkedTechs = old('technologies', $selectedTechIds);
@endphp

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
  <a href="{{ route('manage.portfolios.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:underline">
    &larr; Kembali ke Kelola Portofolio
  </a>

  <div class="p-6 rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 space-y-5">
    <div>
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 uppercase">Portfolio Form</p>
      <h1 class="text-2xl font-bold mt-1">{{ $portfolio->exists ? 'Edit Portofolio' : 'Tambah Portofolio Baru' }}</h1>
    </div>

    <form
      action="{{ $portfolio->exists ? route('manage.portfolios.update', $portfolio) : route('manage.portfolios.store') }}"
      method="POST"
      enctype="multipart/form-data"
      class="space-y-4"
    >
      @csrf
      @if ($portfolio->exists)
        @method('PUT')
      @endif

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">JUDUL PORTOFOLIO *</label>
        <input
          type="text"
          name="title"
          value="{{ old('title', $portfolio->title) }}"
          class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
        />
        @error('title')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">DESKRIPSI PROYEK *</label>
        <textarea
          name="description"
          rows="5"
          class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
        >{{ old('description', $portfolio->description) }}</textarea>
        @error('description')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-mono text-zinc-500 mb-1.5">TANGGAL PUBLIKASI *</label>
          <input
            type="date"
            name="published_at"
            value="{{ old('published_at', $portfolio->published_at?->format('Y-m-d')) }}"
            class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
          />
          @error('published_at')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>

        <div>
          <label class="block text-xs font-mono text-zinc-500 mb-1.5">URL PROYEK (OPSIONAL)</label>
          <input
            type="url"
            name="project_url"
            value="{{ old('project_url', $portfolio->project_url) }}"
            placeholder="https://github.com/..."
            class="w-full px-3.5 py-2.5 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
          />
          @error('project_url')
            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
          @enderror
        </div>
      </div>

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-2">TEKNOLOGI YANG DIGUNAKAN *</label>
        <div class="flex flex-wrap gap-2">
          @foreach ($technologies as $tech)
            <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-[#09090b] text-xs font-mono cursor-pointer">
              <input
                type="checkbox"
                name="technologies[]"
                value="{{ $tech->id }}"
                @checked(in_array($tech->id, $checkedTechs))
                class="accent-emerald-500"
              />
              <span>{{ $tech->name }}</span>
            </label>
          @endforeach
        </div>
        <input
          type="text"
          name="new_technologies"
          value="{{ old('new_technologies') }}"
          placeholder="Atau ketik teknologi baru dipisah koma (mis. Docker, Redis)"
          class="mt-2.5 w-full px-3.5 py-2 rounded-lg bg-zinc-50 dark:bg-[#09090b] border border-zinc-200 dark:border-zinc-800 text-xs font-mono focus:outline-none focus:border-emerald-500"
        />
        @error('technologies')
          <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label class="block text-xs font-mono text-zinc-500 mb-1.5">GAMBAR PORTOFOLIO (JPG/PNG/WEBP, MAX 5MB)</label>
        @if ($portfolio->image)
          <div class="mb-2 flex items-center gap-3">
            <img src="{{ asset('storage/' . $portfolio->image) }}" alt="Current image" class="w-24 h-16 rounded object-cover border border-zinc-200 dark:border-zinc-800">
            <span class="text-xs text-zinc-500">Gambar saat ini (biarkan kosong jika tidak ingin mengganti)</span>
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
          {{ $portfolio->exists ? 'Simpan Perubahan' : 'Simpan Portofolio' }}
        </button>
        <a href="{{ route('manage.portfolios.index') }}" class="px-4 py-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 text-sm">
          Batal
        </a>
      </div>
    </form>
  </div>
</div>
@endsection