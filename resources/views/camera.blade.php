@extends('layouts.app-camera')

@php($profile = $data['profile'])

@section('content')

<div class="min-h-screen pt-8 pb-16 bg-[#070707]">
    <div class="mx-auto max-w-6xl px-6">
        {{-- Header --}}
        <div class="text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-4">
                <span class="text-electric-blue text-glow">Photo Booth</span>
            </h1>
            <p class="text-neutral-400 text-lg">Ambil foto dengan berbagai filter dan efek keren!</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            {{-- Camera Preview (Left) --}}
            <div class="lg:col-span-2">
                <div class="relative bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden aspect-video">
                    {{-- Video Preview --}}
                    <video id="camera-preview" autoplay playsinline class="w-full h-full object-cover"></video>
                    
                    {{-- Canvas for capturing --}}
                    <canvas id="camera-canvas" class="hidden"></canvas>

                    {{-- Camera Status --}}
                    <div id="camera-status" class="absolute top-4 left-4 px-4 py-2 bg-neutral-900/90 backdrop-blur border border-neutral-800 rounded-lg text-sm text-neutral-400">
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                            <span>Initializing camera...</span>
                        </div>
                    </div>

                    {{-- Filter Overlay --}}
                    <div id="filter-overlay" class="absolute inset-0 pointer-events-none"></div>

                    {{-- Camera Controls (Bottom) --}}
                    <div class="absolute bottom-6 left-0 right-0 flex justify-center items-center gap-4 px-4">
                        {{-- Start Camera --}}
                        <button id="start-camera-btn" class="px-6 py-3 rounded-full bg-electric-blue text-white font-medium hover:bg-electric-glow transition-colors shadow-xl">
                            <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            Start Camera
                        </button>

                        {{-- Capture Photo --}}
                        <button id="capture-btn" disabled class="hidden px-6 py-3 rounded-full bg-white text-neutral-900 font-medium hover:bg-neutral-200 transition-colors shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="w-6 h-6 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
                        </button>

                        {{-- Stop Camera --}}
                        <button id="stop-camera-btn" disabled class="hidden px-6 py-3 rounded-full bg-red-600 text-white font-medium hover:bg-red-700 transition-colors shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5 inline-block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Filters & Effects Panel (Right) --}}
            <div class="lg:col-span-1 space-y-6">
                {{-- Filters --}}
                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-electric-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path></svg>
                        Filters
                    </h3>
                    <div class="grid grid-cols-3 gap-2">
                        <button class="filter-btn active" data-filter="none">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-neutral-800 to-neutral-700 border-2 border-electric-blue flex items-center justify-center text-xs font-medium text-white">
                                None
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="grayscale">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-gray-600 to-gray-800 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                B&W
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="sepia">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-amber-700 to-amber-900 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                Sepia
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="invert">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-purple-600 to-pink-600 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                Invert
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="blur">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-blue-600 to-cyan-600 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                Blur
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="contrast">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-yellow-600 to-orange-600 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                Contrast
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="saturate">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-red-600 to-pink-600 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                Vibrant
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="hue">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-green-600 to-teal-600 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                Hue
                            </div>
                        </button>
                        <button class="filter-btn" data-filter="vintage">
                            <div class="aspect-square rounded-lg bg-gradient-to-br from-amber-800 to-stone-800 border-2 border-transparent hover:border-electric-blue transition-colors flex items-center justify-center text-xs font-medium text-white">
                                Vintage
                            </div>
                        </button>
                    </div>
                </div>

                {{-- Mirror/Flip --}}
                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                    <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-electric-blue" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                        Mirror
                    </h3>
                    <div class="flex gap-2">
                        <button id="flip-horizontal-btn" class="flex-1 px-4 py-2 rounded-lg bg-neutral-800 text-white text-sm font-medium hover:bg-neutral-700 transition-colors">
                            Flip Horizontal
                        </button>
                        <button id="flip-vertical-btn" class="flex-1 px-4 py-2 rounded-lg bg-neutral-800 text-white text-sm font-medium hover:bg-neutral-700 transition-colors">
                            Flip Vertical
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Photo Gallery --}}
        <div class="mt-12">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white flex items-center gap-2">
                    <span class="w-2 h-6 bg-electric-blue rounded-full"></span>
                    Your Photos
                </h2>
                <button id="clear-all-btn" class="px-4 py-2 rounded-lg bg-red-600/20 border border-red-600/50 text-red-400 text-sm font-medium hover:bg-red-600/30 transition-colors">
                    Clear All
                </button>
            </div>

            <div id="photo-gallery" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                {{-- Photos will be inserted here via JS --}}
            </div>

            <div id="empty-gallery" class="text-center py-16 text-neutral-500">
                <svg class="w-16 h-16 mx-auto mb-4 text-neutral-700" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"></path></svg>
                <p>Belum ada foto. Ambil foto pertama Anda!</p>
            </div>
        </div>

        {{-- Footer dengan tombol kembali --}}
        <div class="mt-12 pt-8 border-t border-neutral-800">
            <div class="text-center">
                <a href="{{ route('portfolio.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-neutral-900 border border-neutral-800 text-white text-sm font-medium hover:bg-neutral-800 hover:border-electric-blue transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Portofolio
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const video = document.getElementById('camera-preview');
    const canvas = document.getElementById('camera-canvas');
    const ctx = canvas.getContext('2d');
    const filterOverlay = document.getElementById('filter-overlay');
    const startBtn = document.getElementById('start-camera-btn');
    const captureBtn = document.getElementById('capture-btn');
    const stopBtn = document.getElementById('stop-camera-btn');
    const cameraStatus = document.getElementById('camera-status');
    const photoGallery = document.getElementById('photo-gallery');
    const emptyGallery = document.getElementById('empty-gallery');
    const clearAllBtn = document.getElementById('clear-all-btn');
    const flipHorizontalBtn = document.getElementById('flip-horizontal-btn');
    const flipVerticalBtn = document.getElementById('flip-vertical-btn');

    let stream = null;
    let currentFilter = 'none';
    let flipH = false;
    let flipV = false;

    // Filter definitions
    const filters = {
        none: '',
        grayscale: 'grayscale(100%)',
        sepia: 'sepia(100%)',
        invert: 'invert(100%)',
        blur: 'blur(3px)',
        contrast: 'contrast(200%)',
        saturate: 'saturate(200%)',
        hue: 'hue-rotate(180deg)',
        vintage: 'sepia(50%) contrast(120%) brightness(90%)'
    };

    // Load photos from localStorage
    function loadPhotos() {
        const photos = JSON.parse(localStorage.getItem('camera-photos') || '[]');
        photoGallery.innerHTML = '';
        
        if (photos.length === 0) {
            emptyGallery.classList.remove('hidden');
        } else {
            emptyGallery.classList.add('hidden');
            photos.forEach((photo, index) => {
                const photoCard = createPhotoCard(photo, index);
                photoGallery.appendChild(photoCard);
            });
        }
    }

    // Create photo card
    function createPhotoCard(photoData, index) {
        const div = document.createElement('div');
        div.className = 'group relative bg-neutral-900 border border-neutral-800 rounded-xl overflow-hidden hover:border-electric-blue transition-all';
        div.innerHTML = `
            <img src="${photoData}" alt="Photo ${index + 1}" class="w-full aspect-square object-cover">
            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                <button class="download-btn p-2 bg-electric-blue rounded-lg hover:bg-electric-glow transition-colors" data-index="${index}">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                </button>
                <button class="delete-btn p-2 bg-red-600 rounded-lg hover:bg-red-700 transition-colors" data-index="${index}">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </div>
        `;
        return div;
    }

    // Start camera
    startBtn.addEventListener('click', async () => {
        try {
            stream = await navigator.mediaDevices.getUserMedia({ 
                video: { facingMode: 'user', width: 1280, height: 720 } 
            });
            video.srcObject = stream;
            
            startBtn.classList.add('hidden');
            captureBtn.classList.remove('hidden');
            captureBtn.disabled = false;
            stopBtn.classList.remove('hidden');
            stopBtn.disabled = false;
            
            cameraStatus.innerHTML = `
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <span>Camera Active</span>
                </div>
            `;
        } catch (error) {
            cameraStatus.innerHTML = `
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                    <span>Camera Error: ${error.message}</span>
                </div>
            `;
        }
    });

    // Stop camera
    stopBtn.addEventListener('click', () => {
        if (stream) {
            stream.getTracks().forEach(track => track.stop());
            video.srcObject = null;
            stream = null;
        }
        
        startBtn.classList.remove('hidden');
        captureBtn.classList.add('hidden');
        stopBtn.classList.add('hidden');
        
        cameraStatus.innerHTML = `
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 bg-neutral-500 rounded-full"></div>
                <span>Camera Stopped</span>
            </div>
        `;
    });

    // Capture photo
    captureBtn.addEventListener('click', () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        
        // Apply transformations
        ctx.save();
        
        if (flipH || flipV) {
            const scaleX = flipH ? -1 : 1;
            const scaleY = flipV ? -1 : 1;
            const translateX = flipH ? canvas.width : 0;
            const translateY = flipV ? canvas.height : 0;
            ctx.translate(translateX, translateY);
            ctx.scale(scaleX, scaleY);
        }
        
        ctx.filter = filters[currentFilter];
        ctx.drawImage(video, 0, 0);
        ctx.restore();
        
        const photoData = canvas.toDataURL('image/png');
        
        // Save to localStorage
        const photos = JSON.parse(localStorage.getItem('camera-photos') || '[]');
        photos.unshift(photoData); // Add to beginning
        localStorage.setItem('camera-photos', JSON.stringify(photos));
        
        loadPhotos();
        
        // Flash effect
        filterOverlay.style.backgroundColor = 'white';
        setTimeout(() => filterOverlay.style.backgroundColor = '', 100);
    });

    // Filter buttons
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => {
                b.querySelector('div').classList.remove('border-electric-blue');
                b.classList.remove('active');
            });
            btn.querySelector('div').classList.add('border-electric-blue');
            btn.classList.add('active');
            
            currentFilter = btn.dataset.filter;
            video.style.filter = filters[currentFilter];
        });
    });

    // Flip buttons
    flipHorizontalBtn.addEventListener('click', () => {
        flipH = !flipH;
        updateVideoTransform();
        flipHorizontalBtn.classList.toggle('bg-electric-blue', flipH);
    });

    flipVerticalBtn.addEventListener('click', () => {
        flipV = !flipV;
        updateVideoTransform();
        flipVerticalBtn.classList.toggle('bg-electric-blue', flipV);
    });

    function updateVideoTransform() {
        const scaleX = flipH ? -1 : 1;
        const scaleY = flipV ? -1 : 1;
        video.style.transform = `scale(${scaleX}, ${scaleY})`;
    }

    // Gallery actions
    photoGallery.addEventListener('click', (e) => {
        const downloadBtn = e.target.closest('.download-btn');
        const deleteBtn = e.target.closest('.delete-btn');
        
        if (downloadBtn) {
            const index = parseInt(downloadBtn.dataset.index);
            const photos = JSON.parse(localStorage.getItem('camera-photos') || '[]');
            const link = document.createElement('a');
            link.href = photos[index];
            link.download = `photo-${Date.now()}.png`;
            link.click();
        }
        
        if (deleteBtn) {
            const index = parseInt(deleteBtn.dataset.index);
            const photos = JSON.parse(localStorage.getItem('camera-photos') || '[]');
            photos.splice(index, 1);
            localStorage.setItem('camera-photos', JSON.stringify(photos));
            loadPhotos();
        }
    });

    // Clear all photos
    clearAllBtn.addEventListener('click', () => {
        if (confirm('Hapus semua foto? Tindakan ini tidak dapat dibatalkan.')) {
            localStorage.removeItem('camera-photos');
            loadPhotos();
        }
    });

    // Load photos on page load
    loadPhotos();
});
</script>

@endsection
