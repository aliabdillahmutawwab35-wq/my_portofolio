<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Portfolio Saya</title>

    @fonts

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen">

<!-- Navigation -->
<nav class="fixed top-0 left-0 right-0 z-50 bg-white/90 dark:bg-[#1a1a1a] border-b border-gray-200/50 dark:border-gray-700/50">
    <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
        <a href="#" class="text-xl font-semibold tracking-wide">NAME PLACEHOLDER</a>

        <ul class="flex items-center gap-6 text-sm">
            <li><a href="#about" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-300 dark:hover:text-gray-200 after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:transition-all after:duration-300 after:border-b-2 after:text-primary after:hover:w-full after:border-primary">About</a></li>
            <li><a href="#skills" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-300 dark:hover:text-gray-200 after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:transition-all after:border-b-2 after:text-primary after:hover:w-full after:border-primary">Skills</a></li>
            <li><a href="#work" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-300 dark:hover:text-gray-300 after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:transition-all after:border-b-2 after:text-primary after:hover:w-full after:border-primary">Work</a></li>
            <li><a href="#contact" class="relative text-gray-700 dark:text-gray-300 hover:text-gray-300 dark:hover:text-gray-200 after:content-[''] after:absolute after:-bottom-1 after:left-0 after:w-0 after:h-0.5 after:transition-all after:border-b-2 after:text-primary after:hover:w-full after:border-primary">Contact</a></li>
        </ul>
    </div>
</nav>

<!-- Hero Section -->
<header class="pt-32 pb-24 md:pt-48 md:pb-32">
    <div class="max-w-4xl mx-auto text-center">
        <h1 class="mb-4 text-4xl md:text-5xl lg:text-6xl font-bold leading-tight tracking-tight">HELLO, I'M NAME PLACEHOLDER</h1>
        <p class="mb-8 text-lg md:text-xl max-w-2xl mx-auto text-gray-600 dark:text-gray-400">Frontend Developer | Building pixel-perfect interfaces with clean code and accessible design.</p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#work" class="inline-block px-6 py-3 bg-primary text-white font-medium rounded-md hover:bg-primary/90 transition-colors">View My Work</a>
            <a href="#contact" class="inline-block px-6 py-3 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">Get in Touch</a>
        </div>
    </div>
</header>

<!-- About Section -->
<section id="about" class="py-24 md:py-32 bg-white dark:bg-[#1a1a1a]">
    <div class="max-w-5xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="mb-4 text-3xl font-bold leading-snug">About Me</h2>
                <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                    Saya seorang Frontend Developer dengan keperminaan membangun antarmuka yang tidak hanya indah tetapi juga ramah aksesibilitas. Suka menganimasi detail, mengoptimalkan performa, dan mentransformasi desain menjadi kode yang bersih.
                </p>
                <p class="mt-6 text-gray-600 dark:text-gray-400 leading-relaxed">
                    Selalu haus akan pembelajaran baru dan mencoba teknologi terbaru untuk menyelesaikan masalah nyata.
                </p>
            </div>
            <div class="relative">
                <div class="aspect-square w-64 md:w-80 rounded-2xl overflow-hidden bg-gray-200 dark:bg-gray-700">
                    <svg class="w-full h-full object-cover" viewBox="0 0 400 400" fill="none">
                        <circle cx="200" cy="200" r="180" fill="#e0e0e0"/>
                        <text x="200" y="200" text-anchor="middle" dominant-baseline="middle" font-size="120" fill="#777">FOTO</text>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="py-24 md:py-32 bg-gray-50 dark:bg-[#1a1a1a]">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="mb-12 text-3xl font-bold leading-snug text-center">Skills</h2>

        <div class="grid grid-cols-2 gap-4">
            <div class="bg-white dark:bg-[#1a1a1a] rounded-lg p-6 border border-gray-200/50 dark:border-gray-700/50 hover:shadow-lg hover:shadow-black/5 transition-shadow">
                <h3 class="mb-3 text-xl font-medium">HTML5</h3>
                <p class="text-gray-500 dark:text-gray-400">Structuring meaningful content for the web.</p>
            </div>
            <div class="bg-white dark:bg-[#1a1a1a] rounded-lg p-6 border border-gray-200/50 dark:border-gray-700/50 hover:shadow-lg hover:shadow-black/5 transition-shadow">
                <h3 class="mb-3 text-xl font-medium">CSS3</h3>
                <p class="text-gray-500 dark:text-gray-400">Styling with modern layout techniques and design systems.</p>
            </div>
            <div class="bg-white dark:bg-[#1a1a1a] rounded-lg p-6 border border-gray-200/50 dark:border-gray-700/50 hover:shadow-lg hover:shadow-black/5 transition-shadow">
                <h3 class="mb-3 text-xl font-medium">JavaScript</h3>
                <p class="text-gray-500 dark:text-gray-400">Building interactive experiences with modern vanilla JS.</p>
            </div>
            <div class="bg-white dark:bg-[#1a1a1a] rounded-lg p-6 border border-gray-200/50 dark:border-gray-700/50 hover:shadow-lg hover:shadow-black/5 transition-shadow">
                <h3 class="mb-3 text-xl font-medium">Tailwind CSS</h3>
                <p class="text-gray-500 dark:text-gray-400">Utility-first styling for rapid, maintainable interfaces.</p>
            </div>
        </div>
    </div>
</section>

<!-- Work Section -->
<section id="work" class="py-24 md:py-32 bg-white dark:bg-[#1a1a1a]">
    <div class="max-w-5xl mx-auto px-6">
        <h2 class="mb-12 text-3xl font-bold leading-snug text-center">Work</h2>

        <div class="grid grid-cols-2 gap-6 md:grid-cols-3">
            <!-- Project 1 -->
            <article class="group bg-white dark:bg-[#1a1a1a] rounded-lg overflow-hidden hover:shadow-lg hover:shadow-black/5 transition-shadow cursor-pointer">
                <a href="#" class="block">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSI+SGVscG8gZGUg8JLHxIn0iPjwvc3ZnPgAA" alt="Project thumbnail" class="w-full h-48 object-cover transition-opacity duration-300 group-hover:opacity-90"/>
                </a>
                <div class="p-5">
                    <h3 class="mb-1 text-lg font-medium">Project Name Placeholder</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">Description of the project goes here, highlighting the key features and goals. This is where you'd normally summarize what was built.</p>
                </div>
            </article>

            <!-- Project 2 -->
            <article class="group bg-white dark:bg-[#1a1a1a] rounded-lg overflow-hidden hover:shadow-lg hover:shadow-black/5 transition-shadow cursor-pointer">
                <a href="#" class="block">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSI+SGVscG8gZGUg8JLHxIn0iPjwvc3ZnPgAA" alt="Project thumbnail" class="w-full h-48 object-cover transition-opacity duration-300 group-hover:opacity-90"/>
                </a>
                <div class="p-5">
                    <h3 class="mb-1 text-lg font-medium">Another Project</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">Another project description focusing on the problem solved and the approach taken.</p>
                </div>
            </article>

            <!-- Project 3 -->
            <article class="group bg-white dark:bg-[#1a1a1a] rounded-lg overflow-hidden hover:shadow-lg hover:shadow-black/5 transition-shadow cursor-pointer">
                <a href="#" class="block">
                    <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHZpZXdCb3g9IjAgMCA0MCA0MCIgZmlsbD0ibm9uZSI+SGVscG8gZGUg8JLHxIn0iPjwvc3ZnPgAA" alt="Project thumbnail" class="w-full h-48 object-cover transition-opacity duration-300 group-hover:opacity-90"/>
                </a>
                <div class="p-5">
                    <h3 class="mb-1 text-lg font-medium">Web Application</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2">A full-stack web application built with modern tools and practices.</p>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-24 md:py-32 bg-gray-50 dark:bg-[#1a1a1a]">
    <div class="max-w-4xl mx-auto px-6">
        <h2 class="mb-8 text-3xl font-bold leading-snug text-center">Contact</h2>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <address class="space-y-4">
                    <p class="text-gray-600 dark:text-gray-400">
                        <strong class="text-gray-900 dark:text-gray-100">Email:</strong> placeholder@email.com
                    </p>
                    <p class="text-gray-600 dark:text-gray-400">
                        <strong class="text-gray-900 dark:text-gray-100">GitHub:</strong> <a href="#" class="text-primary hover:underline">github.com/username</a>
                    </p>
                    <p class="text-gray-600 dark:text-gray-400">
                        <strong class="text-gray-900 dark:text-gray-100">LinkedIn:</strong> <a href="#" class="text-primary hover:underline">linkedin.com/in/username</a>
                    </p>
                </address>
            </div>
            <form class="bg-white dark:bg-[#1a1a1a] rounded-lg p-8 max-w-md">
                <h3 class="mb-6 text-lg font-medium text-center">Send me a message</h3>

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">Name</label>
                    <input id="name" name="name" type="text" required class="w-full px-4 py-3 rounded-md border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-[#1a1a1a] dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary transition-colors" placeholder="Your name">
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">Email</label>
                    <input id="email" name="email" type="email" required class="w-full px-4 py-3 rounded-md border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-[#1a1a1a] dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary transition-colors" placeholder="your@email.com">
                </div>

                <div class="mb-6">
                    <label for="message" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">Message</label>
                    <textarea id="message" name="message" rows="4" required class="w-full px-4 py-3 rounded-md border border-gray-300 dark:border-gray-700 bg-gray-50 dark:bg-[#1a1a1a] dark:text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary transition-colors"></textarea>
                </div>

                <button type="submit" class="w-full py-3 bg-primary text-white font-medium rounded-md hover:bg-primary/90 transition-colors">
                    Send Message
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-12 bg-gray-900 dark:bg-[#1a1a1a] text-center">
    <div class="max-w-7xl mx-auto px-6">
        <p class="text-gray-400 dark:text-gray-50 text-sm">2024 NAME PLACEHOLDER. All rights reserved.</p>
    </div>
</footer>

</body>
</html>