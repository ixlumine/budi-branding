<header class="sticky top-0 z-50 border-b border-border/80 bg-surface/85 backdrop-blur-md">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-left group">
      <span class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center font-mono text-sm font-semibold text-emerald-400 group-hover:bg-emerald-500/20 transition">
        f.
      </span>
      <div>
        <span class="font-semibold tracking-tight text-zinc-100">foldss</span>
        <span class="hidden sm:inline text-xs font-mono text-zinc-500 ml-2">/ dev &amp; cse</span>
      </div>
    </a>

    <nav class="hidden md:flex items-center gap-1 text-sm">
      <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('home') ? 'text-emerald-400 bg-zinc-900' : 'text-zinc-400 hover:text-zinc-100' }}">Home</a>
      <a href="{{ route('about') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('about') ? 'text-emerald-400 bg-zinc-900' : 'text-zinc-400 hover:text-zinc-100' }}">About</a>
      <a href="{{ route('portfolio') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('portfolio') ? 'text-emerald-400 bg-zinc-900' : 'text-zinc-400 hover:text-zinc-100' }}">Portfolio</a>
      <a href="{{ route('blog') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('blog*') ? 'text-emerald-400 bg-zinc-900' : 'text-zinc-400 hover:text-zinc-100' }}">Blog</a>
      <a href="{{ route('contact') }}" class="ml-2 px-3.5 py-1.5 rounded-md font-medium transition {{ request()->routeIs('contact') ? 'bg-emerald-400 text-zinc-950' : 'bg-zinc-100 text-zinc-950 hover:bg-emerald-400' }}">Contact</a>
    </nav>

    <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg border border-border text-zinc-400 hover:text-zinc-100" aria-label="Toggle Menu">
      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
    </button>
  </div>

  <div id="mobile-menu" class="hidden md:hidden border-t border-border bg-card px-4 py-3 space-y-1">
    <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('home') ? 'text-emerald-400 bg-zinc-800' : 'text-zinc-300 hover:bg-zinc-800' }}">Home</a>
    <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('about') ? 'text-emerald-400 bg-zinc-800' : 'text-zinc-300 hover:bg-zinc-800' }}">About</a>
    <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('portfolio') ? 'text-emerald-400 bg-zinc-800' : 'text-zinc-300 hover:bg-zinc-800' }}">Portfolio</a>
    <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('blog*') ? 'text-emerald-400 bg-zinc-800' : 'text-zinc-300 hover:bg-zinc-800' }}">Blog</a>
    <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-sm text-emerald-400 font-medium hover:bg-zinc-800">Contact</a>
  </div>
</header>