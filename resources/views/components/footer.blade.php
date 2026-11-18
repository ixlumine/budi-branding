<footer class="border-t border-zinc-200 dark:border-zinc-800/80 bg-white/60 dark:bg-[#111114]/50 mt-auto">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
    <p class="font-mono">&copy; {{ date('Y') }} Budi (foldss.xyz) &mdash; Built with Laravel &amp; Tailwind CSS.</p>
    <div class="flex items-center gap-5 font-mono">
      <a href="{{ route('home') }}" class="hover:text-zinc-900 dark:hover:text-zinc-300 transition">Home</a>
      <a href="{{ route('portfolio') }}" class="hover:text-zinc-900 dark:hover:text-zinc-300 transition">Portfolio</a>
      <a href="{{ route('blog') }}" class="hover:text-zinc-900 dark:hover:text-zinc-300 transition">Blog</a>
      <a href="{{ route('contact') }}" class="hover:text-zinc-900 dark:hover:text-zinc-300 transition">Contact</a>
    </div>
  </div>
</footer>