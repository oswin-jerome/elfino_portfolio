<footer class="mt-20 border-t border-rose-100 bg-white/70">
    <div class="site-container py-12">
        <div class="cross-divider">
            <span aria-hidden="true">✝</span>
        </div>

        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <h2 class="font-[family-name:var(--font-display)] text-2xl text-rose-600">Elfino</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    A little corner of the internet for faith, flowers, and following Jesus with a soft heart.
                </p>
            </div>

            <div>
                <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-ink">Blog Themes</h3>
                <ul class="space-y-2 text-sm text-muted">
                    @foreach ($themes ?? \App\Enums\BlogTheme::all() as $theme)
                        <li>
                            <a href="{{ route('blogs.theme', $theme->value) }}" class="hover:text-rose-600">
                                {{ $theme->label() }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-ink">Connect</h3>
                <ul class="space-y-2 text-sm text-muted">
                    <li><a href="{{ route('videos.index') }}" class="hover:text-rose-600">YouTube</a></li>
                    <li><a href="{{ route('instagram.index') }}" class="hover:text-rose-600">Instagram</a></li>
                </ul>
            </div>
        </div>

        <p class="mt-10 text-center text-xs text-muted">
            &copy; {{ date('Y') }} Elfino. Made with love and grace.
        </p>
    </div>
</footer>
