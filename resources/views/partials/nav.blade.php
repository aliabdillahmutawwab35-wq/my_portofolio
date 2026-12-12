@php($isCameraPage = $isCameraPage ?? false)

<header class="fixed top-0 left-0 right-0 z-50 bg-[#070707]/80 backdrop-blur-md border-b border-white/5">
    <div class="mx-auto flex h-20 max-w-7xl items-center justify-center px-6">
        @if ($isCameraPage)
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-neutral-900 border border-neutral-800 text-white text-sm font-medium hover:bg-neutral-800 hover:border-electric-blue transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Portofolio
            </a>
        @else
            {{-- Pilled Navigation --}}
            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-2">
                <ul class="list-none flex items-center gap-2">
                    @include('partials.nav-links')
                </ul>
            </nav>

            <button
                type="button"
                id="menu-toggle"
                class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-neutral-800 text-white md:hidden"
                aria-expanded="false"
                aria-controls="mobile-menu"
                aria-label="Buka menu"
            >
                <svg id="menu-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg id="menu-icon-close" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        @endif
    </div>

    @if (!$isCameraPage)
        <nav id="mobile-menu" aria-label="Navigasi seluler" class="hidden border-t border-neutral-800 bg-[#070707] md:hidden">
            <ul class="list-none mx-auto flex max-w-7xl flex-col px-6 py-4 space-y-2">
                @include('partials.nav-links', ['mobile' => true])
            </ul>
        </nav>
    @endif
</header>
