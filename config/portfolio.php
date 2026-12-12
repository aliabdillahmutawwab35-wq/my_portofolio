<?php

return [

    'profile' => [
        'name' => 'Ali Abdillah Mutawwab',
        'role' => 'Web Developer & UI/UX Designer',
        'tagline' => 'I blend structured engineering with visual storytelling to build immersive, responsive web experiences. Specializing in modern web technologies and minimalist UI/UX design.',
        'location' => 'Jakarta, Indonesia',
        'email' => 'ali@email.com',
        'initials' => 'AAM',
        'photo' => '/images/profile.png',
    ],

    'about' => [
        'heading' => 'About Me',
        'paragraphs' => [
            'Saya seorang pengembang web dan desainer antarmuka yang berfokus pada performa, estetika, dan pengalaman pengguna yang mulus.',
            'Dengan pengalaman dalam merancang dan membangun aplikasi web modern, saya selalu memastikan setiap kode dan piksel berada di tempat yang tepat.',
        ],
    ],

    'projects' => [
        [
            'title' => 'Project Alpha',
            'description' => 'Aplikasi web interaktif dengan arsitektur modern dan performa tinggi.',
            'tags' => ['Laravel', 'Tailwind', 'Vue'],
            'url' => null,
            'image' => null,
        ],
        [
            'title' => 'Project Beta',
            'description' => 'Dashboard analitik real-time dengan visualisasi data yang bersih.',
            'tags' => ['PHP', 'JavaScript', 'Chart.js'],
            'url' => null,
            'image' => null,
        ],
        [
            'title' => 'Project Gamma',
            'description' => 'Sistem e-commerce minimalis dengan fokus pada konversi pengguna.',
            'tags' => ['Fullstack', 'UI/UX'],
            'url' => null,
            'image' => null,
        ],
    ],

    'interests' => [
        ['title' => 'UI/UX Design', 'desc' => 'Mempelajari psikologi pengguna dan menciptakan alur interaksi yang natural.'],
        ['title' => 'Web Performance', 'desc' => 'Mengoptimalkan kecepatan muat halaman dan efisiensi aset.'],
        ['title' => 'AI Integration', 'desc' => 'Eksplorasi penggunaan kecerdasan buatan dalam pengembangan produk web.'],
        ['title' => 'Open Source', 'desc' => 'Berkontribusi dan membangun alat yang membantu komunitas developer.'],
    ],

    'skills' => [
        ['group' => 'Languages', 'items' => ['PHP', 'JavaScript', 'TypeScript', 'SQL', 'HTML5', 'CSS3']],
        ['group' => 'Framework & Tools', 'items' => ['Laravel', 'Tailwind CSS', 'Vite', 'Vue.js', 'Node.js', 'Git']],
        ['group' => 'Design', 'items' => ['Figma', 'Responsive Layout', 'Design System', 'Accessibility (WCAG)']],
        ['group' => 'Soft Skills', 'items' => ['Problem Solving', 'Time Management', 'Team Collaboration', 'Self Learning']],
    ],

    'experience' => [
        [
            'role' => 'Web Developer',
            'company' => 'Nama Perusahaan',
            'period' => '2024 - Sekarang',
            'location' => 'Jakarta, Indonesia',
            'points' => [
                'Membangun dan memelihara aplikasi web menggunakan Laravel dan Tailwind CSS.',
                'Berkolaborasi dengan tim desain untuk menerjemahkan UI menjadi kode produksi.',
            ],
        ],
        [
            'role' => 'Junior Web Developer',
            'company' => 'Nama Perusahaan',
            'period' => '2022 - 2024',
            'location' => 'Jakarta, Indonesia',
            'points' => [
                'Mengembangkan landing page dan dashboard internal dengan fokus performa.',
                'Melakukan code review dan menulis dokumentasi teknis untuk tim.',
            ],
        ],
    ],

    'education' => [
        [
            'degree' => 'Sarjana Ilmu Komputer',
            'school' => 'Nama Universitas',
            'period' => '2018 - 2022',
            'location' => 'Jakarta, Indonesia',
            'note' => 'IPK 3.65 / 4.00',
        ],
    ],

    'certifications' => [
        ['name' => 'Web Development Professional', 'issuer' => 'Nama Penerbit', 'year' => '2024'],
        ['name' => 'UI/UX Design Fundamentals', 'issuer' => 'Nama Penerbit', 'year' => '2023'],
    ],

    'socials' => [
        ['label' => 'GitHub', 'handle' => 'username', 'url' => 'https://github.com/username', 'icon' => 'github'],
        ['label' => 'LinkedIn', 'handle' => 'in/username', 'url' => 'https://linkedin.com/in/username', 'icon' => 'linkedin'],
        ['label' => 'Instagram', 'handle' => '@username', 'url' => 'https://instagram.com/username', 'icon' => 'instagram'],
    ],

];
