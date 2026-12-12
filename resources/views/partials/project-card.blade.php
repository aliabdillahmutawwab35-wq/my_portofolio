@props(['project', 'index'])

@php($placeholderNumber = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT))

<div class="group relative">
    @if ($project['image'])
        <img
            src="{{ $project['image'] }}"
            alt="Pratinjau {{ $project['title'] }}"
            width="400"
            height="300"
            loading="lazy"
            class="aspect-[4/3] w-full object-cover grayscale transition-all duration-300 group-hover:opacity-75"
        >
    @else
        {{-- Placeholder: ganti 'image' di config/portfolio.php dengan tangkapan layar proyek. --}}
        <div class="diag-light flex aspect-[4/3] w-full items-center justify-center bg-[#33332f] transition-all duration-300 group-hover:opacity-75">
            <span class="font-serif text-6xl text-paper/25">{{ $placeholderNumber }}</span>
        </div>
    @endif

    @if ($project['url'])
        <div class="absolute inset-0 hidden items-center justify-center bg-black/55 p-4 text-center group-hover:flex group-focus-within:flex">
            <span class="font-serif text-lg text-paper">{{ $project['title'] }}</span>
        </div>
    @endif

    <div class="mt-4">
        <h3 class="font-serif text-lg text-paper">{{ $project['title'] }}</h3>
        <p class="mt-1 text-sm leading-relaxed text-neutral-400">{{ $project['description'] }}</p>
        <ul class="mt-3 flex flex-wrap gap-2" aria-label="Teknologi {{ $project['title'] }}">
            @foreach ($project['tags'] as $tag)
                <li class="rounded-sm border border-paper/20 px-2 py-0.5 text-xs text-neutral-300">{{ $tag }}</li>
            @endforeach
        </ul>
    </div>
</div>
