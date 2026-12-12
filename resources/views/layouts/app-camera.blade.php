@php($profile = $data['profile'])
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $profile['name'] }} | Photo Booth</title>
    <meta name="description" content="Photo Booth - Take photos with filters and effects">

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#070707] text-white font-sans antialiased">

<a href="/" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:bg-electric-blue focus:px-4 focus:py-2 focus:text-white rounded-md">
    Kembali ke Portofolio
</a>

<main id="main">
    @yield('content')
</main>

</body>
</html>
