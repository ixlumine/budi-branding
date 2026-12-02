<header class="sticky top-0 z-50 border-b border-zinc-200 dark:border-zinc-800/80 bg-white/85 dark:bg-[#09090b]/85 backdrop-blur-md">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-left group">
      <span class="w-8 h-8 rounded-lg bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center font-mono text-sm font-semibold text-emerald-600 dark:text-emerald-400 group-hover:bg-emerald-500/20 transition">
        f.
      </span>
      <div>
        <span class="font-semibold tracking-tight text-zinc-900 dark:text-zinc-100">foldss</span>
        <span class="hidden sm:inline text-xs font-mono text-zinc-500 ml-2">/ dev &amp; cse</span>
      </div>
    </a>

    <div class="flex items-center gap-2">
      <!-- Desktop Menu -->
      <nav class="hidden md:flex items-center gap-1 text-sm">
        <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('home') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-900 font-medium' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100' }}">Home</a>
        <a href="{{ route('about') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('about') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-900 font-medium' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100' }}">About</a>
        <a href="{{ route('portfolio') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('portfolio*') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-900 font-medium' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100' }}">Portfolio</a>
        <a href="{{ route('blog') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('blog*') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-900 font-medium' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100' }}">Blog</a>
        <a href="{{ route('manage.portfolios.index') }}" class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('manage.*') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-900 font-medium' : 'text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100' }}">Manage</a>
        <a href="{{ route('contact') }}" class="ml-2 px-3.5 py-1.5 rounded-md font-medium transition {{ request()->routeIs('contact') ? 'bg-emerald-500 text-zinc-950' : 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-950 hover:bg-emerald-500 hover:text-zinc-950 dark:hover:bg-emerald-400' }}">Contact</a>
      </nav>

      <!-- Theme Toggle Button -->
      <button onclick="toggleTheme()" class="p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400 hover:text-zinc-900 dark:hover:text-zinc-100 hover:bg-zinc-100 dark:hover:bg-zinc-900 transition" aria-label="Ganti Tema" title="Ganti Tema Cerah / Gelap">
        <!-- Sun Icon (muncul pas Dark Mode aktif) -->
        <svg class="icon-sun hidden w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
        </svg>
        <!-- Moon Icon (muncul pas Light Mode aktif) -->
        <svg class="icon-moon w-4 h-4 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
        </svg>
      </button>

      <!-- Mobile Hamburger -->
      <button onclick="document.getElementById('mobile-menu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg border border-zinc-200 dark:border-zinc-800 text-zinc-600 dark:text-zinc-400" aria-label="Toggle Menu">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>
    </div>
  </div>

  <!-- Mobile Dropdown -->
  <div id="mobile-menu" class="hidden md:hidden border-t border-zinc-200 dark:border-zinc-800 bg-white dark:bg-[#111114] px-4 py-3 space-y-1">
    <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('home') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-800 font-medium' : 'text-zinc-700 dark:text-zinc-300' }}">Home</a>
    <a href="{{ route('about') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('about') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-800 font-medium' : 'text-zinc-700 dark:text-zinc-300' }}">About</a>
    <a href="{{ route('portfolio') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('portfolio*') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-800 font-medium' : 'text-zinc-700 dark:text-zinc-300' }}">Portfolio</a>
    <a href="{{ route('blog') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('blog*') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-800 font-medium' : 'text-zinc-700 dark:text-zinc-300' }}">Blog</a>
    <a href="{{ route('manage.portfolios.index') }}" class="block px-3 py-2 rounded-md text-sm {{ request()->routeIs('manage.*') ? 'text-emerald-600 dark:text-emerald-400 bg-zinc-100 dark:bg-zinc-800 font-medium' : 'text-zinc-700 dark:text-zinc-300' }}">Manage</a>
    <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-md text-sm text-emerald-600 dark:text-emerald-400 font-medium">Contact</a>
  </div>
</header>