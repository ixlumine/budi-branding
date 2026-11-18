@props(['item'])

<article class="group rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 overflow-hidden flex flex-col shadow-sm dark:shadow-none hover:border-emerald-500/60 transition">
  <div class="h-36 bg-gradient-to-br {{ $item['gradient'] }} bg-zinc-100 dark:bg-zinc-900/60 border-b border-zinc-200 dark:border-zinc-800 p-5 flex flex-col justify-between relative overflow-hidden">
    <div class="relative flex items-center justify-between gap-2">
      <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-white/90 dark:bg-zinc-950/80 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300">
        {{ $item['category'] }}
      </span>
      <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400 font-medium">{{ $item['badge'] }}</span>
    </div>
    <div class="relative font-mono text-xs text-zinc-500 dark:text-zinc-400 truncate">
      ~/projects/{{ strtolower(strtok($item['title'], ' ')) }}
    </div>
  </div>

  <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
    <div class="space-y-2">
      <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">
        {{ $item['title'] }}
      </h3>
      <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed">{{ $item['description'] }}</p>
    </div>
    <div class="flex flex-wrap gap-1.5 pt-2 border-t border-zinc-100 dark:border-zinc-800/60">
      @foreach ($item['tech'] as $tech)
        <span class="font-mono text-[11px] px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300">
          {{ $tech }}
        </span>
      @endforeach
    </div>
  </div>
</article>