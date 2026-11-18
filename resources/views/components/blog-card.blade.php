@props(['post'])

<article class="rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 p-5 flex flex-col justify-between space-y-4 shadow-sm dark:shadow-none hover:border-emerald-500/60 transition">
  <div class="space-y-3">
    <div class="h-28 rounded-lg bg-gradient-to-r from-zinc-100 via-zinc-100 to-emerald-500/10 dark:from-zinc-900 dark:via-zinc-800/70 dark:to-emerald-950/30 border border-zinc-200 dark:border-zinc-800/80 p-4 flex items-end justify-between">
      <span class="font-mono text-xs px-2.5 py-1 rounded bg-emerald-500/10 border border-emerald-500/25 text-emerald-700 dark:text-emerald-400">
        {{ $post['category'] }}
      </span>
      <span class="font-mono text-xs text-zinc-500 dark:text-zinc-400">{{ $post['readTime'] }}</span>
    </div>

    <div class="flex items-center gap-2 text-xs font-mono text-zinc-500">
      <span>{{ $post['date'] }}</span>
    </div>

    <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 leading-snug">
      {{ $post['title'] }}
    </h3>

    <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">
      {{ $post['summary'] }}
    </p>
  </div>

  <div class="pt-2">
    <a href="{{ route('blog.detail', $post['slug']) }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-emerald-600 dark:text-emerald-400 hover:text-emerald-500 dark:hover:text-emerald-300 transition">
      Baca Selengkapnya <span>&rarr;</span>
    </a>
  </div>
</article>