@extends('layouts.app')

@php($profile = $data['profile'])

@section('content')

    {{-- HEADER / PERSONAL INFO --}}
    <header class="max-w-3xl mx-auto px-6 py-12">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            {{-- Left: Profile --}}
            <div>
                <span class="text-xs uppercase tracking-widest text-neutral-500">Ali Abdillah Mutawwab</span>
                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight text-white mt-2">
                    <span class="text-electric-blue text-glow">Web Developer & UI/UX Designer</span>
                </h1>
                <p class="text-neutral-300 text-base mt-4 leading-relaxed">
                    {{ $profile['tagline'] }}
                </p>
            </div>

            {{-- Right: Photo --}}
            <div class="relative w-72 sm:w-80 lg:w-96 aspect-[3/4] rounded-2xl overflow-hidden bg-gradient-to-b from-neutral-800 to-neutral-950 border border-neutral-800 shadow-xl">
                @if ($profile['photo'])
                    <img src="{{ $profile['photo'] }}" alt="Foto Ali Abdillah Mutawwab" class="w-full h-full object-cover grayscale contrast-110">
                @else
                    {{-- Placeholder avatar potret gelap --}}
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-neutral-600">
                        <svg class="w-24 h-24 mb-3 text-neutral-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        <span class="text-xs tracking-widest uppercase text-neutral-500">Foto Profile</span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-t from-neutral-800 via-transparent to-transparent opacity-70"></div>
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT --}}
    <main class="max-w-5xl mx-auto px-6 pb-20">
        {{-- EXPERIENCE / WORK EXPERIENCE --}}
        <section id="experience" class="py-24 md:py-32 bg-[#070707] border-t border-neutral-900">
            <div class="mx-auto max-w-6xl">
                <h2 class="text-3xl sm:text-4xl font-bold mb-12 text-white flex items-center gap-3">
                    <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                    Experience
                </h2>

                @foreach ($data['experience'] as $exp)
                <div class="group mb-12">
                    {{-- Role + Company + Period --}}
                    <div class="flex items-baseline gap-4 mb-4">
                        <h3 class="text-2xl font-bold text-white group-hover:text-electric-blue transition-colors">
                            {{ $exp['role'] }}
                        </h3>
                        <p class="text-sm text-neutral-400">{{ $exp['company'] }}</p>
                    </div>

                    <p class="text-sm text-neutral-500">
                        {{ $exp['period'] }} {{ $exp['location'] }}
                    </p>

                    {{-- Bullet points --}}
                    <ul class="list-disc list-inside space-y-2 text-neutral-300 leading-relaxed">
                        @foreach ($exp['points'] as $point)
                            <li class="px-2">{{ $point }}</li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
        </section>

        {{-- EDUCATION --}}
        <section id="education" class="py-24 md:py-32 bg-[#0c0c0c] border-t border-neutral-900">
            <div class="mx-auto max-w-6xl">
                <h2 class="text-3xl sm:text-4xl font-bold mb-12 text-white flex items-center gap-3">
                    <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                    Education
                </h2>

                @foreach ($data['education'] as $edu)
                <div class="group mb-12">
                    <div class="flex items-baseline gap-4 mb-4">
                        <h3 class="text-2xl font-bold text-white group-hover:text-electric-blue transition-colors">
                            {{ $edu['degree'] }}
                        </h3>
                        <p class="text-sm text-neutral-400">{{ $edu['school'] }}</p>
                    </div>

                    <p class="text-sm text-neutral-500">
                        {{ $edu['period'] }} {{ $edu['location'] }}
                    </p>

                    @if ($edu['note'])
                        <p class="text-xs text-neutral-500 mt-2">{{ $edu['note'] }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </section>

        {{-- SKILLS --}}
        <section id="skills" class="py-24 md:py-32 bg-[#070707] border-t border-neutral-900">
            <div class="mx-auto max-w-6xl">
                <h2 class="text-3xl sm:text-4xl font-bold mb-12 text-white flex items-center gap-3">
                    <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                    Skills
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($data['skills'] as $skillGroup)
                        <div class="bg-neutral-900/60 border border-neutral-800/80 rounded-xl p-5">
                            <h3 class="text-lg font-bold text-white mb-4 uppercase tracking-wider">
                                {{ $skillGroup['group'] }}
                            </h3>
                            <div class="space-y-1">
                                @foreach ($skillGroup['items'] as $skill)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs bg-neutral-800 text-neutral-300">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CERTIFICATIONS --}}
        <section id="certifications" class="py-24 md:py-32 bg-[#0c0c0c] border-t border-neutral-900">
            <div class="mx-auto max-w-6xl">
                <h2 class="text-3xl sm:text-4xl font-bold mb-12 text-white flex items-center gap-3">
                    <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                    Certifications
                </h2>

                <div class="grid grid-cols-2 gap-6">
                    @foreach ($data['certifications'] as $cert)
                        <div class="bg-neutral-900/60 border border-neutral-800/80 rounded-xl p-6 hover:border-electric-blue transition-all duration-300">
                            <h3 class="text-lg font-bold text-white mb-1">{{ $cert['name'] }}</h3>
                            <p class="text-sm text-neutral-500">{{ $cert['issuer'] }} • {{ $cert['year'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

@endsection