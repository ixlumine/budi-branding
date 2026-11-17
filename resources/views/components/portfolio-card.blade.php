@props(['item'])

<article class="group rounded-xl bg-card border border-border overflow-hidden flex flex-col hover:border-emerald-500/50 transition">
  <div class="h-36 bg-gradient-to-br {{ $item['gradient'] }} border-b border-border p-5 flex flex-col justify-between relative overflow-hidden">
    <div class="absolute inset-0 bg-[radial-gradient(#ffffff12_1px,transparent_1px)] [background-size:14px_14px]"></div>
    <div class="relative flex items-center justify-between">
      <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-surface/80 border border-border text-zinc-300">
        {{ $item['category'] }}
      </span>
      <span class="font-mono text-xs text-emerald-400">{{ $item['badge'] }}</span>
    </div>
    <div class="relative font-mono text-xs text-zinc-400 truncate">
      ~/projects/{{ strtolower(strtok($item['title'], ' ')) }}
    </div>
  </div>

  <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
    <div class="space-y-2">
      <h3 class="text-lg font-semibold text-zinc-100 group-hover:text-emerald-400 transition">
        {{ $item['title'] }}
      </h3>
      <p class="text-sm text-zinc-400 leading-relaxed">{{ $item['description'] }}</p>
    </div>
    <div class="flex flex-wrap gap-1.5 pt-2 border-t border-border/60">
      @foreach ($item['tech'] as $tech)
        <span class="font-mono text-[11px] px-2 py-0.5 rounded bg-surface border border-border text-zinc-300">
          {{ $tech }}
        </span>
      @endforeach
    </div>
  </div>
</article>