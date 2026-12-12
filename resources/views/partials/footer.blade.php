@php($year = date('Y'))
@php($isCvPage = request()->route() && request()->route()->named('portfolio.cv'))
@php($isCameraPage = request()->route() && request()->route()->named('portfolio.camera'))
<footer class="border-t border-neutral-900 bg-[#050505] py-10 text-neutral-500">
    <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-6 text-xs sm:flex-row">
        <p>&copy; {{ $year }} {{ $profile['name'] }}. All rights reserved.</p>

        @if ($isCvPage)
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-neutral-900 border border-neutral-800 text-xs sm:text-sm font-medium text-neutral-300 hover:text-white hover:border-electric-blue transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Portofolio
            </a>
        @endif

        @if ($isCameraPage)
            <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-neutral-900 border border-neutral-800 text-xs sm:text-sm font-medium text-neutral-300 hover:text-white hover:border-electric-blue transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Portofolio
            </a>
        @endif
    </div>
</footer>
