@extends('layouts.app')

@section('title', 'Manage Blog — Budi')

@section('content')
<div class="space-y-6">
  <div class="border-b border-zinc-200 dark:border-zinc-800 pb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <p class="font-mono text-xs text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-1">Content Management</p>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Kelola Artikel Blog</h1>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      <a href="{{ route('manage.portfolios.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-mono bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100">
        Portfolios
      </a>
      <a href="{{ route('manage.blogs.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-mono bg-emerald-500/15 border border-emerald-500/40 text-emerald-700 dark:text-emerald-400 font-semibold">
        Blogs
      </a>
      <a href="{{ route('manage.blogs.create') }}" class="px-4 py-2 rounded-lg bg-emerald-600 dark:bg-emerald-500 text-white dark:text-zinc-950 font-semibold text-sm hover:bg-emerald-500 dark:hover:bg-emerald-400 transition">
        + Tambah Artikel
      </a>
    </div>
  </div>

  @if (session('success'))
    <div class="p-3.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-xs font-mono text-emerald-700 dark:text-emerald-400">
      {{ session('success') }}
    </div>
  @endif

  <!-- Search & Sort -->
  <form method="GET" action="{{ route('manage.blogs.index') }}" class="flex flex-col sm:flex-row gap-3">
    <input
      type="text"
      name="search"
      value="{{ request('search') }}"
      placeholder="Cari judul, isi artikel, atau kategori..."
      class="flex-1 px-3.5 py-2 rounded-lg bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-sm focus:outline-none focus:border-emerald-500"
    />
    <div class="flex gap-2">
      <select name="sort" onchange="this.form.submit()" class="px-3 py-2 rounded-lg bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 text-sm">
        <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
        <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
        <option value="title_asc" @selected(request('sort') === 'title_asc')>Judul (A–Z)</option>
        <option value="title_desc" @selected(request('sort') === 'title_desc')>Judul (Z–A)</option>
      </select>
      <button type="submit" class="px-4 py-2 rounded-lg bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-950 font-medium text-sm">
        Cari
      </button>
      @if (request()->filled('search') || (request()->filled('sort') && request('sort') !== 'latest'))
        <a href="{{ route('manage.blogs.index') }}" class="px-3 py-2 rounded-lg border border-zinc-200 dark:border-zinc-800 text-sm text-zinc-500">
          Reset
        </a>
      @endif
    </div>
  </form>

  <!-- Tabel Data Blog -->
  <div class="overflow-x-auto rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-[#111114]">
    <table class="w-full text-left text-sm">
      <thead class="border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900/50 font-mono text-xs text-zinc-500">
        <tr>
          <th class="px-4 py-3">Sampul</th>
          <th class="px-4 py-3">Judul &amp; Kategori</th>
          <th class="px-4 py-3">Publikasi</th>
          <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
        @forelse ($blogs as $blog)
          <tr>
            <td class="px-4 py-3 w-20">
              @if ($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-14 h-10 rounded object-cover border border-zinc-200 dark:border-zinc-800">
              @else
                <div class="w-14 h-10 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 flex items-center justify-center font-mono text-[10px] text-zinc-400">
                  N/A
                </div>
              @endif
            </td>
            <td class="px-4 py-3">
              <a href="{{ route('blog.detail', $blog->slug) }}" class="font-semibold text-zinc-900 dark:text-zinc-100 hover:text-emerald-600 dark:hover:text-emerald-400">
                {{ $blog->title }}
              </a>
              <div class="flex items-center gap-2 mt-1 text-xs font-mono text-zinc-500">
                <span class="px-1.5 py-0.5 rounded bg-emerald-500/10 text-emerald-700 dark:text-emerald-400">
                  {{ $blog->category->name }}
                </span>
                <span>&bull; {{ $blog->comments_count }} komentar</span>
              </div>
            </td>
            <td class="px-4 py-3 font-mono text-xs text-zinc-500 whitespace-nowrap">
              {{ $blog->formatted_date }}
            </td>
            <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
              <a href="{{ route('manage.blogs.edit', $blog) }}" class="inline-block px-3 py-1.5 rounded-md text-xs font-medium bg-zinc-100 dark:bg-zinc-800 hover:bg-emerald-500/20 hover:text-emerald-600 dark:hover:text-emerald-400 transition">
                Edit
              </a>
              <button
                type="button"
                onclick="openDeleteModal('{{ route('manage.blogs.destroy', $blog) }}', '{{ addslashes($blog->title) }}')"
                class="px-3 py-1.5 rounded-md text-xs font-medium bg-red-500/10 text-red-600 dark:text-red-400 hover:bg-red-500/20 transition"
              >
                Hapus
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="px-4 py-8 text-center text-zinc-500">Belum ada artikel blog.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div>
    {{ $blogs->links() }}
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="delete-modal" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="w-full max-w-md rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 p-6 space-y-4 shadow-xl">
    <h3 class="text-lg font-bold text-zinc-900 dark:text-zinc-100">Konfirmasi Hapus Artikel</h3>
    <p class="text-sm text-zinc-600 dark:text-zinc-400">
      Yakin ingin menghapus artikel <span id="delete-item-name" class="font-semibold text-zinc-900 dark:text-zinc-100"></span>? Gambar sampul dan seluruh komentarnya juga akan ikut dihapus.
    </p>
    <form id="delete-form" method="POST" class="flex justify-end gap-2 pt-2">
      @csrf
      @method('DELETE')
      <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 rounded-lg border border-zinc-200 dark:border-zinc-800 text-sm">
        Batal
      </button>
      <button type="submit" class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-semibold hover:bg-red-500">
        Ya, Hapus
      </button>
    </form>
  </div>
</div>

<script>
  function openDeleteModal(actionUrl, title) {
    document.getElementById('delete-form').action = actionUrl;
    document.getElementById('delete-item-name').textContent = title;
    document.getElementById('delete-modal').classList.remove('hidden');
  }
  function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
  }
</script>
@endsection