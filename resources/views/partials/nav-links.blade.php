@php($mobile = $mobile ?? false)

@if ($mobile)
    <li class="list-none"><a href="#home" class="block py-2.5 px-4 rounded-xl text-sm font-medium text-white bg-neutral-900">HOME</a></li>
    <li class="list-none"><a href="#about" class="block py-2.5 px-4 rounded-xl text-sm font-medium text-neutral-400 hover:text-white">ABOUT</a></li>
    <li class="list-none"><a href="#projects" class="block py-2.5 px-4 rounded-xl text-sm font-medium text-neutral-400 hover:text-white">PROJECTS</a></li>
    <li class="list-none"><a href="#interests" class="block py-2.5 px-4 rounded-xl text-sm font-medium text-neutral-400 hover:text-white">INTERESTS</a></li>
    <li class="list-none"><a href="{{ route('portfolio.camera') }}" class="block py-2.5 px-4 rounded-xl text-sm font-medium text-neutral-400 hover:text-white">CAMERA</a></li>
    <li class="list-none"><a href="#contact" class="block py-2.5 px-4 rounded-xl text-sm font-medium text-neutral-400 hover:text-white">CONTACT</a></li>
@else
    <li class="list-none">
        <a href="#home" data-spy="home" class="nav-pill px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-colors bg-neutral-800 text-white border border-electric-blue/50">HOME</a>
    </li>
    <li class="list-none">
        <a href="#about" data-spy="about" class="nav-pill px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-colors text-neutral-400 hover:text-white">ABOUT</a>
    </li>
    <li class="list-none">
        <a href="#projects" data-spy="projects" class="nav-pill px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-colors text-neutral-400 hover:text-white">PROJECTS</a>
    </li>
    <li class="list-none">
        <a href="#interests" data-spy="interests" class="nav-pill px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-colors text-neutral-400 hover:text-white">INTERESTS</a>
    </li>
    <li class="list-none">
        <a href="{{ route('portfolio.camera') }}" class="nav-pill px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-colors text-neutral-400 hover:text-white">CAMERA</a>
    </li>
    <li class="list-none">
        <a href="#contact" data-spy="contact" class="nav-pill px-4 py-1.5 rounded-full text-xs font-semibold tracking-wider uppercase transition-colors text-neutral-400 hover:text-white">CONTACT</a>
    </li>
@endif
