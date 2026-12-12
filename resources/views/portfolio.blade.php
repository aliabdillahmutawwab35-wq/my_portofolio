@extends('layouts.app')

@php($profile = $data['profile'])

@section('content')

    {{-- HOME / HERO SECTION --}}
    <section id="home" class="relative min-h-screen pt-28 pb-16 flex flex-col justify-between overflow-hidden bg-[#070707]">
        {{-- Background giant PORTFOLIO text watermark --}}
        <div class="absolute inset-0 flex items-center justify-center pointer-events-none select-none opacity-[0.03]" aria-hidden="true">
            <span class="text-[18vw] font-black tracking-widest text-white uppercase">PORTFOLIO</span>
        </div>

        <div class="mx-auto max-w-7xl w-full px-6 grid lg:grid-cols-12 gap-8 items-center relative z-10 my-auto">
            {{-- Left: Text & Buttons --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="space-y-2">
                    <span class="text-lg sm:text-xl tracking-widest text-neutral-400 uppercase font-medium">Hi I'm</span>
                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight">
                        <span class="text-electric-blue text-glow">{{ $profile['name'] }}</span>
                    </h1>
                </div>

                <p class="text-neutral-300 text-base sm:text-lg max-w-xl leading-relaxed">
                    {{ $profile['tagline'] }}
                </p>

                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="{{ route('portfolio.cv') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-neutral-900 border border-neutral-800 text-white font-medium hover:bg-neutral-800 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        Download CV
                    </a>
                    <a href="#projects" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-electric-blue text-white font-medium hover:bg-electric-glow transition-colors box-glow">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        View Projects
                    </a>
                </div>
            </div>

            {{-- Right: Photo / Visual area --}}
            <div class="lg:col-span-5 flex justify-center relative">
                {{-- Decorative glow behind photo --}}
                <div class="absolute inset-0 flex items-center justify-center -z-10 pointer-events-none" aria-hidden="true">
                    <div class="w-[120%] h-[120%] rounded-full bg-electric-blue/15 blur-3xl"></div>
                </div>

                <div class="relative w-72 sm:w-80 lg:w-96 aspect-[3/4] rounded-2xl overflow-hidden bg-gradient-to-br from-electric-blue/20 via-neutral-900 to-neutral-950 border border-neutral-800/80 ring-1 ring-electric-blue/20 shadow-2xl">
                    {{-- Subtle inner ambient lighting for transparent/portrait photos --}}
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_25%,rgba(0,85,255,0.25),transparent_65%)] pointer-events-none"></div>
                    @if ($profile['photo'])
                        <img
                            src="{{ $profile['photo'] }}"
                            alt="Foto {{ $profile['name'] }}"
                            width="1066"
                            height="1600"
                            fetchpriority="high"
                            decoding="async"
                            class="relative z-10 w-full h-full object-cover object-top"
                        >
                    @else
                        {{-- Placeholder avatar potret gelap --}}
                        <div class="relative z-10 absolute inset-0 flex flex-col items-center justify-center text-neutral-600">
                            <svg class="w-24 h-24 mb-3 text-neutral-700" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                            <span class="text-xs tracking-widest uppercase text-neutral-500">Your Photo Here</span>
                        </div>
                    @endif
                    <div class="absolute inset-0 z-20 bg-gradient-to-t from-[#070707] via-transparent to-transparent opacity-60 pointer-events-none"></div>
                </div>

                {{-- Floating Badge Role --}}
                <div class="absolute bottom-6 right-4 lg:right-0 z-30 bg-neutral-900/90 backdrop-blur border border-neutral-800 px-4 py-3 rounded-xl shadow-xl text-right">
                    <span class="block text-xs text-electric-blue font-semibold uppercase tracking-wider">UI/UX DESIGNER</span>
                    <span class="block text-lg font-bold tracking-tight text-white">WEB DEVELOPER</span>
                </div>
            </div>
        </div>

        {{-- Scroll Down Indicator --}}
        <div class="flex flex-col items-center justify-center pb-6 pt-10 text-neutral-500">
            <a href="#about" class="flex flex-col items-center gap-2 hover:text-white transition-colors">
                <div class="w-6 h-10 rounded-full border-2 border-neutral-700 flex justify-center p-1">
                    <div class="w-1.5 h-2 bg-electric-blue rounded-full animate-bounce"></div>
                </div>
                <span class="text-[10px] tracking-widest uppercase">SCROLL DOWN</span>
            </a>
        </div>
    </section>

    {{-- ABOUT SECTION --}}
    <section id="about" class="py-24 bg-[#0c0c0c] border-t border-neutral-900">
        <div class="mx-auto max-w-5xl px-6">
            <h2 class="text-3xl sm:text-4xl font-bold mb-8 text-white flex items-center gap-3">
                <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                {{ $data['about']['heading'] }}
            </h2>
            <div class="grid md:grid-cols-2 gap-10 text-neutral-300 leading-relaxed text-base sm:text-lg">
                @foreach ($data['about']['paragraphs'] as $p)
                    <p>{{ $p }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROJECTS SECTION --}}
    <section id="projects" class="py-24 bg-[#070707] border-t border-neutral-900">
        <div class="mx-auto max-w-6xl px-6">
            <h2 class="text-3xl sm:text-4xl font-bold mb-12 text-white flex items-center gap-3">
                <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                Projects
            </h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($data['projects'] as $project)
                    <div class="group bg-neutral-900/60 border border-neutral-800/80 rounded-2xl p-6 hover:border-electric-blue transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="aspect-video w-full rounded-lg bg-neutral-950 mb-5 overflow-hidden border border-neutral-800 flex items-center justify-center text-neutral-700">
                                <span class="text-xs tracking-wider uppercase">Project Thumbnail</span>
                            </div>
                            <h3 class="text-xl font-bold text-white group-hover:text-electric-blue transition-colors">{{ $project['title'] }}</h3>
                            <p class="mt-2 text-sm text-neutral-400 leading-relaxed">{{ $project['description'] }}</p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-neutral-800 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($project['tags'] as $tag)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs bg-neutral-800 text-neutral-300">{{ $tag }}</span>
                                @endforeach
                            </div>
                            @if ($project['url'])
                                <a href="{{ $project['url'] }}" target="_blank" class="text-xs font-semibold text-electric-blue hover:underline">View &rarr;</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- INTERESTS SECTION --}}
    <section id="interests" class="py-24 bg-[#0c0c0c] border-t border-neutral-900">
        <div class="mx-auto max-w-6xl px-6">
            <h2 class="text-3xl sm:text-4xl font-bold mb-12 text-white flex items-center gap-3">
                <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                Interests
            </h2>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($data['interests'] as $interest)
                    <div class="bg-neutral-900/40 border border-neutral-800/80 p-6 rounded-xl hover:bg-neutral-900 transition-colors">
                        <h3 class="text-lg font-bold text-white mb-2">{{ $interest['title'] }}</h3>
                        <p class="text-sm text-neutral-400 leading-relaxed">{{ $interest['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CONTACT SECTION --}}
    <section id="contact" class="py-24 bg-[#070707] border-t border-neutral-900">
        <div class="mx-auto max-w-5xl px-6">
            <h2 class="text-3xl sm:text-4xl font-bold mb-4 text-white flex items-center gap-3">
                <span class="w-2 h-8 bg-electric-blue rounded-full"></span>
                Contact
            </h2>
            <p class="text-neutral-400 mb-12">Tertarik berkolaborasi atau ingin bertanya? Kirim pesan melalui formulir di bawah.</p>

            <div class="grid md:grid-cols-12 gap-12">
                <div class="md:col-span-5 space-y-6 text-neutral-300">
                    <div>
                        <span class="block text-xs uppercase text-neutral-500 tracking-wider">Email</span>
                        <a href="mailto:{{ $profile['email'] }}" class="text-lg font-medium text-white hover:text-electric-blue transition-colors">{{ $profile['email'] }}</a>
                    </div>
                    <div>
                        <span class="block text-xs uppercase text-neutral-500 tracking-wider">Location</span>
                        <span class="text-lg font-medium text-white">{{ $profile['location'] }}</span>
                    </div>

                    <div class="pt-4 flex gap-3">
                        @foreach ($data['socials'] as $social)
                            <a href="{{ $social['url'] }}" target="_blank" class="w-10 h-10 rounded-full bg-neutral-900 border border-neutral-800 flex items-center justify-center text-neutral-400 hover:text-white hover:border-electric-blue transition-colors">
                                @include('partials.icon', ['name' => $social['icon'], 'class' => 'w-4 h-4'])
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="md:col-span-7 bg-neutral-900/40 border border-neutral-800/80 p-8 rounded-2xl">
                    <form method="POST" action="{{ route('contact.submit') }}" class="space-y-5">
                        @csrf

                        @if (session('status'))
                            <div class="p-4 rounded-xl bg-electric-blue/10 border border-electric-blue/30 text-electric-blue text-sm">
                                {{ session('status') }}
                            </div>
                        @endif

                        <div>
                            <label for="name" class="block text-xs font-medium uppercase tracking-wider text-neutral-400 mb-2">Name</label>
                            <input id="name" name="name" type="text" required value="{{ old('name') }}" class="w-full px-4 py-3 rounded-xl bg-neutral-950 border border-neutral-800 text-white placeholder-neutral-600 focus:outline-none focus:border-electric-blue transition-colors" placeholder="Your name">
                            @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-medium uppercase tracking-wider text-neutral-400 mb-2">Email</label>
                            <input id="email" name="email" type="email" required value="{{ old('email') }}" class="w-full px-4 py-3 rounded-xl bg-neutral-950 border border-neutral-800 text-white placeholder-neutral-600 focus:outline-none focus:border-electric-blue transition-colors" placeholder="your@email.com">
                            @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="message" class="block text-xs font-medium uppercase tracking-wider text-neutral-400 mb-2">Message</label>
                            <textarea id="message" name="message" rows="4" required class="w-full px-4 py-3 rounded-xl bg-neutral-950 border border-neutral-800 text-white placeholder-neutral-600 focus:outline-none focus:border-electric-blue transition-colors" placeholder="Write your message here...">{{ old('message') }}</textarea>
                            @error('message')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="w-full py-3.5 rounded-xl bg-electric-blue text-white font-medium hover:bg-electric-glow transition-colors box-glow">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
