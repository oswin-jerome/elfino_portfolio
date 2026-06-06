<header class="sticky top-0 z-50 border-b border-rose-100/80 bg-white/80 backdrop-blur-md">
    <div class="site-container flex items-center justify-between py-4">
        <a href="{{ route('home') }}" class="group flex items-center gap-3">
            <span class="flex size-10 items-center justify-center rounded-full bg-gradient-to-br from-rose-200 to-lilac-200 text-lg text-rose-600 shadow-sm">✝</span>
            <div>
                <span class="block font-[family-name:var(--font-display)] text-2xl leading-none text-ink group-hover:text-rose-600">Elfino</span>
                <span class="text-xs font-medium uppercase tracking-[0.2em] text-muted">Grace & Joy</span>
            </div>
        </a>

        <nav class="hidden items-center gap-8 md:flex">
            <a href="{{ route('home') }}" class="text-sm font-semibold text-ink/80 hover:text-rose-600 {{ request()->routeIs('home') ? 'text-rose-600' : '' }}">Home</a>
            <a href="{{ route('blogs.index') }}" class="text-sm font-semibold text-ink/80 hover:text-rose-600 {{ request()->routeIs('blogs.*') ? 'text-rose-600' : '' }}">Blogs</a>
            <a href="{{ route('videos.index') }}" class="text-sm font-semibold text-ink/80 hover:text-rose-600 {{ request()->routeIs('videos.*') ? 'text-rose-600' : '' }}">Videos</a>
            <a href="{{ route('instagram.index') }}" class="text-sm font-semibold text-ink/80 hover:text-rose-600 {{ request()->routeIs('instagram.*') ? 'text-rose-600' : '' }}">Instagram</a>
        </nav>

        <button id="mobile-menu-toggle" type="button" class="rounded-lg p-2 text-rose-600 md:hidden" aria-label="Toggle menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-rose-100 bg-white px-4 py-4 md:hidden">
        <div class="flex flex-col gap-3">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-rose-50">Home</a>
            <a href="{{ route('blogs.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-rose-50">Blogs</a>
            <a href="{{ route('videos.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-rose-50">Videos</a>
            <a href="{{ route('instagram.index') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-rose-50">Instagram</a>
        </div>
    </nav>
</header>
