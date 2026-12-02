@props(['item'])

<article class="group rounded-xl bg-white dark:bg-[#111114] border border-zinc-200 dark:border-zinc-800 overflow-hidden flex flex-col shadow-sm dark:shadow-none hover:border-emerald-500/60 transition">
  @if ($item->image)
    <div class="h-40 relative overflow-hidden border-b border-zinc-200 dark:border-zinc-800">
      <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
      <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
      <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
        <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-white/90 dark:bg-zinc-950/85 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300">
          {{ $item->technologies->first()?->name ?? 'Project' }}
        </span>
        <span class="font-mono text-[11px] px-2 py-0.5 rounded bg-zinc-950/75 text-emerald-400">
          {{ $item->formatted_date }}
        </span>
      </div>
    </div>
  @else
    <div class="h-36 bg-gradient-to-br from-emerald-500/15 via-zinc-100 to-zinc-200 dark:via-zinc-900/60 dark:to-zinc-950 border-b border-zinc-200 dark:border-zinc-800 p-5 flex flex-col justify-between relative overflow-hidden">
      <div class="relative flex items-center justify-between gap-2">
        <span class="font-mono text-[11px] px-2.5 py-0.5 rounded-full bg-white/90 dark:bg-zinc-950/80 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300">
          {{ $item->technologies->first()?->name ?? 'Project' }}
        </span>
        <span class="font-mono text-xs text-emerald-600 dark:text-emerald-400 font-medium">{{ $item->formatted_date }}</span>
      </div>
      <div class="relative font-mono text-xs text-zinc-500 dark:text-zinc-400 truncate">
        ~/projects/{{ $item->slug }}
      </div>
    </div>
  @endif

  <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
    <div class="space-y-2">
      <h3 class="text-lg font-semibold text-zinc-900 dark:text-zinc-100 group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition">
        <a href="{{ route('portfolio.detail', $item->slug) }}">
          {{ $item->title }}
        </a>
      </h3>
      <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed line-clamp-3">{{ $item->description }}</p>
    </div>

    <div class="space-y-3 pt-2 border-t border-zinc-100 dark:border-zinc-800/60">
      <div class="flex flex-wrap gap-1.5">
        @foreach ($item->technologies as $tech)
          <span class="font-mono text-[11px] px-2 py-0.5 rounded bg-zinc-100 dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-300">
            {{ $tech->name }}
          </span>
        @endforeach
      </div>
      <div>
        <a href="{{ route('portfolio.detail', $item->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-mono font-medium text-emerald-600 dark:text-emerald-400 hover:underline">
          Detail Proyek &rarr;
        </a>
      </div>
    </div>
  </div>
</article>