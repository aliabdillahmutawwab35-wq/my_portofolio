@php($profile = $data['profile'])
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $profile['name'] }} | {{ $profile['role'] }}</title>
    <meta name="description" content="{{ $profile['tagline'] }}">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#070707] text-white font-sans antialiased">

<a href="#home" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-electric-blue focus:px-4 focus:py-2 focus:text-white rounded-md">
    Langsung ke konten
</a>

@include('partials.nav', ['profile' => $profile])

<main id="main">
    @yield('content')
</main>

@include('partials.footer', ['profile' => $profile])

</body>
</html>
