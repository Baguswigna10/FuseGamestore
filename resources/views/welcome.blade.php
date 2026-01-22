<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>FuseGamestore - Top-up Game Terpercaya & Tercepat</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
        
        <!-- Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            * {
                scroll-behavior: smooth;
            }
            
            body {
                font-family: 'Poppins', sans-serif;
            }
            
            /* Fade-in animation */
            .fade-in {
                opacity: 0;
                transform: translateY(30px);
                transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            }
            
            .fade-in.visible {
                opacity: 1;
                transform: translateY(0);
            }
            
            /* Stagger animation delays */
            .fade-in:nth-child(1) { transition-delay: 0.1s; }
            .fade-in:nth-child(2) { transition-delay: 0.2s; }
            .fade-in:nth-child(3) { transition-delay: 0.3s; }
            .fade-in:nth-child(4) { transition-delay: 0.4s; }
            .fade-in:nth-child(5) { transition-delay: 0.5s; }
            .fade-in:nth-child(6) { transition-delay: 0.6s; }
            .fade-in:nth-child(7) { transition-delay: 0.7s; }
            .fade-in:nth-child(8) { transition-delay: 0.8s; }
            
            /* Gradient text */
            .gradient-text {
                background: linear-gradient(135deg, #ffffff 0%, #9ca3af 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            
            /* Card hover effect */
            .game-card {
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }

            /* Filter Button Hover Logic - Faster & Snappier */
            .filter-btn {
                transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .filter-btn:not(.active):hover {
                transform: scale(1.03);
                background-color: rgba(255, 255, 255, 0.08);
                color: white;
            }
            .filter-btn.active {
                cursor: default;
            }
            .filter-btn:not(.active) {
                cursor: pointer;
            }
            
            .game-card:hover {
                transform: translateY(-8px);
            }
            
            /* Navbar backdrop blur */
            .navbar-blur {
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
            }

            @keyframes marquee {
                0% { transform: translateX(0%); }
                100% { transform: translateX(-100%); }
            }
            .animate-marquee {
                display: inline-block;
                animation: marquee 20s linear infinite;
            }

            /* FAQ Accordion Styles */
            .faq-details {
                margin-bottom: 1rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 1.25rem;
                overflow: hidden;
                background: rgba(255, 255, 255, 0.03);
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
            }

            .faq-details[open] {
                border-color: rgba(255, 255, 255, 0.3);
                background: rgba(255, 255, 255, 0.05);
            }

            .faq-summary {
                padding: 1.25rem 1.5rem;
                cursor: pointer;
                font-weight: 600;
                list-style: none;
                display: flex;
                justify-content: space-between;
                align-items: center;
                transition: all 0.2s ease;
            }

            .faq-summary::-webkit-details-marker {
                display: none;
            }

            .faq-summary:hover {
                background: rgba(255, 255, 255, 0.05);
            }

            .faq-summary::after {
                content: '+';
                font-size: 1.5rem;
                font-weight: 300;
                transition: transform 0.3s ease;
            }

            .faq-details[open] .faq-summary::after {
                transform: rotate(45deg);
            }

            .faq-content {
                padding: 0 1.5rem 1.5rem;
                color: #9ca3af;
                line-height: 1.6;
            }
        </style>
    </head>
    <body class="bg-black text-white antialiased">
        <!-- Live Wallpaper Background (Fixed) -->
        <div class="fixed inset-0 z-0">
            <!-- Video -->
            <video autoplay muted loop playsinline class="w-full h-full object-cover blur-[2px]">
                <source src="{{ asset('videos/live-wallpaper.mp4') }}" type="video/mp4">
                <img src="{{ asset('images/hero-bg.jpg') }}" class="w-full h-full object-cover">
            </video>
            
            <!-- Dark Overlay & Gradient -->
            <!-- Atas: Gelap transparan (40%) -->
            <!-- Tengah: Semakin gelap -->
            <!-- Bawah: Hitam pekat (100%) untuk menyatu dengan section berikutnya -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/80 to-black"></div>
            
            <!-- Tambahan grain/texture jika perlu (opsional) -->
            <div class="absolute inset-0 bg-black/20 mix-blend-overlay"></div>
        </div>

        <!-- Desktop Navbar (hidden on mobile) -->


        <!-- Global Top Bar (visible on all screens) -->
        <div class="fixed top-0 left-0 right-0 z-50 navbar-blur bg-black/90 border-b border-gray-800">
            <div class="flex items-center justify-between px-6 md:px-12 h-20">
                <a href="#" class="flex items-center space-x-3 flex-shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="FuseGamestore Logo" class="w-8 h-8 md:w-10 md:h-10 object-contain">
                    <span class="text-xl md:text-2xl font-bold tracking-tight">Fuse<span class="font-light">Gamestore</span></span>
                </a>
                
                <!-- Right Actions: Search & Menu -->
                <div class="flex items-center space-x-2 md:space-x-4">
                    <!-- Search Bar (Icon becomes long) -->
                    <div class="relative flex items-center">
                        <input 
                            type="text" 
                            id="headerSearch" 
                            placeholder="Cari game..." 
                            class="w-11 h-11 bg-white/5 backdrop-blur-md border border-white/10 rounded-full pl-11 pr-0 text-white placeholder-transparent focus:placeholder-gray-500 focus:w-48 sm:focus:w-64 md:focus:w-80 focus:pr-4 focus:bg-white/10 focus:border-white/30 transition-all duration-500 outline-none cursor-pointer focus:cursor-text overflow-hidden"
                        >
                        <div class="absolute left-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Hamburger Menu Button -->
                    <button onclick="toggleMobileMenu()" class="p-2 text-white hover:bg-white/10 rounded-full transition-colors focus:outline-none">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar (hidden by default) -->
        <div id="mobile-sidebar" class="fixed inset-0 z-[60] translate-x-full transition-transform duration-300 invisible">
            <!-- Backdrop -->
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
            
            <!-- Sidebar Panel -->
            <div class="absolute right-0 top-0 bottom-0 w-64 bg-black border-l border-gray-800 p-6 flex flex-col shadow-2xl">
                <div class="flex justify-between items-center mb-8">
                    <span class="text-xl font-bold">Menu</span>
                    <button onclick="toggleMobileMenu()" class="text-gray-400 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                
                <div class="flex flex-col space-y-6">
                    <a href="#home" class="text-lg text-gray-400 hover:text-white transition-colors font-medium" onclick="toggleMobileMenu()">Home</a>
                    <a href="#games" class="text-lg text-gray-400 hover:text-white transition-colors font-medium" onclick="toggleMobileMenu()">Games</a>
                    <a href="#features" class="text-lg text-gray-400 hover:text-white transition-colors font-medium" onclick="toggleMobileMenu()">Features</a>
                    <a href="#faq" class="text-lg text-gray-400 hover:text-white transition-colors font-medium" onclick="toggleMobileMenu()">FAQ</a>
                    <a href="#testimonials" class="text-lg text-gray-400 hover:text-white transition-colors font-medium" onclick="toggleMobileMenu()">Reviews</a>
                </div>

                <!-- Mobile Auth Buttons -->
                <div class="mt-8 border-t border-gray-800 pt-8">
                    @auth
                        <a href="{{ url('/home') }}" class="block w-full py-3 bg-white text-black font-bold text-center rounded-lg uppercase tracking-widest hover:bg-gray-200 transition-colors">Dashboard</a>
                    @else
                        <div class="flex flex-col gap-4">
                            <a href="{{ route('login') }}" class="w-full px-8 py-4 bg-transparent border border-white/30 text-white font-bold text-center rounded-full uppercase tracking-widest hover:bg-white/10 hover:border-white transition-all duration-300">Login</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="group block w-full inline-flex items-center justify-center gap-3 py-4 px-6 bg-white text-black font-bold text-center rounded-full uppercase tracking-widest shadow-[0_8px_25px_-8px_rgba(255,255,255,0.4)] hover:shadow-[0_10px_30px_-6px_rgba(255,255,255,0.6)] hover:border hover:border-gray-300 transition-all duration-300 active:scale-[0.98]">
                                    <svg stroke-linejoin="round" stroke-linecap="round" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-5 h-5">
                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                                        <path d="M7 11l5 5l5 -5"></path>
                                        <path d="M12 4l0 12"></path>
                                    </svg>
                                    <span>Register</span>
                                </a>
                            @endif
                        </div>
                    @endauth
                </div>

                <div class="mt-auto border-t border-gray-800 pt-6">
                    <p class="text-xs text-gray-500 text-center">&copy; {{ date('Y') }} FuseGamestore</p>
                </div>
            </div>
        </div>

        <script>
            function toggleMobileMenu() {
                const sidebar = document.getElementById('mobile-sidebar');
                
                if (sidebar.classList.contains('translate-x-full')) {
                    // Open
                    sidebar.classList.remove('invisible');
                    // Small delay to allow display change before transform for animation
                    setTimeout(() => {
                        sidebar.classList.remove('translate-x-full');
                    }, 10);
                } else {
                    // Close
                    sidebar.classList.add('translate-x-full');
                    setTimeout(() => {
                        sidebar.classList.add('invisible');
                    }, 300); // Wait for transition
                }
            }
        </script>

        <!-- Hero Section -->
        <section id="home" class="relative pt-24 pb-10 lg:pt-28 lg:pb-16 overflow-hidden z-10">
            <!-- Content Container -->
            <!-- Content Container -->
            <div class="w-full max-w-[95%] md:max-w-[90%] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-12 lg:gap-16 items-center">
                    <!-- Left Panel: Text & Content -->
                    <div class="text-left order-2 lg:order-1">
                        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl 2xl:text-8xl font-bold mb-6 fade-in leading-tight min-h-[1.2em]">
                            <span id="typing-text" class="text-white border-r-4 border-white pr-2"></span>
                        </h1>
                        <p class="text-base sm:text-lg text-gray-400 mb-8 max-w-xl fade-in leading-relaxed">
                            Platform top up game dan voucher legal 100% aman, proses instan hitungan detik, dan tersedia layanan CS 24/7 siap membantu Anda.
                        </p>
                        
                        <div class="flex flex-col sm:flex-row items-start gap-4 fade-in mb-12">
                            <a href="#games" class="group w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 bg-white text-black font-bold text-sm tracking-widest uppercase rounded-full hover:border hover:border-gray-300 transition-all duration-300 shadow-[0_8px_25px_-8px_rgba(255,255,255,0.4)] hover:shadow-[0_10px_30px_-6px_rgba(255,255,255,0.6)] active:scale-[0.98] text-center">
                                <svg stroke-linejoin="round" stroke-linecap="round" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-5 h-5">
                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                                    <path d="M7 11l5 5l5 -5"></path>
                                    <path d="M12 4l0 12"></path>
                                </svg>
                                <span>Top Up Sekarang</span>
                            </a>
                            <a href="#features" class="w-full sm:w-auto px-8 py-4 bg-transparent border border-white/30 text-white font-bold text-sm tracking-widest uppercase rounded-full hover:bg-white/10 hover:border-white transition-all duration-300 text-center">
                                Cek Promo
                            </a>
                        </div>
                        
                        <!-- Stats -->
                        <div class="grid grid-cols-3 gap-8 max-w-lg fade-in border-t border-white/10 pt-8">
                            <div>
                                <div class="text-3xl font-bold text-white mb-1">100+</div>
                                <div class="text-sm text-gray-400">Game Resmi</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-white mb-1">1M+</div>
                                <div class="text-sm text-gray-400">Transaksi Sukses</div>
                            </div>
                            <div>
                                <div class="text-3xl font-bold text-white mb-1">24/7</div>
                                <div class="text-sm text-gray-400">Layanan Pelanggan</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Panel: Banner (Instagram Feed Size) -->
                    <div class="order-1 lg:order-2 fade-in">
                        <div class="w-full max-w-md mx-auto aspect-[4/5] rounded-3xl overflow-hidden shadow-2xl border border-white/20 relative group">
                            <!-- Slides Track -->
                            <div id="banner-track" class="flex transition-transform duration-700 ease-in-out h-full">
                                <!-- Slide 1 -->
                                <div class="min-w-full h-full relative">
                                    <img src="{{ asset('images/banner1.png') }}" class="w-full h-full object-cover" alt="Free Fire Promo">
                                </div>
                                <!-- Slide 2 -->
                                <div class="min-w-full h-full relative">
                                    <img src="{{ asset('images/banner2.png') }}" class="w-full h-full object-cover" alt="Mobile Legends Promo">
                                </div>
                                <!-- Slide 3 -->
                                <div class="min-w-full h-full relative">
                                    <img src="{{ asset('images/banner3.png') }}" class="w-full h-full object-cover" alt="PUBG Mobile Promo">
                                </div>
                                <!-- Clone First Slide -->
                                <div class="min-w-full h-full relative">
                                    <img src="{{ asset('images/banner1.png') }}" class="w-full h-full object-cover" alt="Free Fire Promo">
                                </div>
                            </div>
        
                            <!-- Navigation Dots -->
                            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-2 z-20">
                                <button onclick="goToSlide(0)" class="w-2 h-2 rounded-full bg-white transition-all duration-300 hover:scale-125 slide-dot shadow-lg"></button>
                                <button onclick="goToSlide(1)" class="w-2 h-2 rounded-full bg-white/40 transition-all duration-300 hover:scale-125 slide-dot shadow-lg"></button>
                                <button onclick="goToSlide(2)" class="w-2 h-2 rounded-full bg-white/40 transition-all duration-300 hover:scale-125 slide-dot shadow-lg"></button>
                            </div>
                            
                            <!-- Gradient Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Games Section with Filters & Search -->
        <section id="games" class="py-12 sm:py-16 md:py-20 bg-black border-t border-gray-900">
            <div class="w-full max-w-[95%] md:max-w-[90%] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Header: Search & Filter -->
                <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6 fade-in">
                    <div class="text-left w-full md:w-auto">
                        <h2 class="text-3xl sm:text-4xl font-bold mb-2 text-white">Katalog Produk</h2>
                        <p class="text-gray-400">Top up game aman, murah, dan terpercaya</p>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto items-center">
                        <!-- Search (Expandable like Header) -->
                        <div class="relative flex items-center">
                            <input 
                                type="text" 
                                id="gameSearch" 
                                placeholder="Cari game..." 
                                class="w-11 h-11 bg-black/40 backdrop-blur-md border border-gray-800 rounded-full pl-11 pr-0 text-white placeholder-transparent focus:placeholder-gray-500 focus:w-48 sm:focus:w-64 md:focus:w-80 lg:focus:w-96 focus:pr-4 focus:bg-black/60 focus:border-gray-600 transition-all duration-500 outline-none cursor-pointer focus:cursor-text overflow-hidden shadow-lg"
                            >
                            <div class="absolute left-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                        
                        <!-- Filter Buttons -->
                        <div class="flex bg-black/50 backdrop-blur-md p-1 rounded-full border border-gray-800 overflow-x-auto max-w-full">
                            <button class="filter-btn active px-5 py-2 rounded-full text-sm font-medium bg-white text-black shrink-0 shadow-lg" data-filter="all">Semua</button>
                            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium text-gray-400 shrink-0" data-filter="Mobile">Mobile</button>
                            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium text-gray-400 shrink-0" data-filter="PC">PC</button>
                            <button class="filter-btn px-5 py-2 rounded-full text-sm font-medium text-gray-400 shrink-0" data-filter="Voucher">Voucher</button>
                        </div>
                    </div>
                </div>
                
                <!-- Games Grid -->
                <div id="gamesGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-3 sm:gap-4 md:gap-6 lg:gap-8">
                    @foreach($games as $game)
                    <a href="{{ route('game.show', $game->slug) }}" class="game-item group relative flex flex-col p-4 sm:p-5 aspect-square w-full bg-white/5 backdrop-blur-sm rounded-[2rem] border border-white/10 hover:border-white/30 transition-all duration-300 hover:-translate-y-2" data-name="{{ strtolower($game->name) }}" data-category="{{ $game->category ?? 'Mobile' }}">
                        <!-- Top Section -->
                        <div class="flex justify-between items-start mb-2 align-top z-10">
                            <!-- Icon Box -->
                            <div class="w-8 h-8 sm:w-10 sm:h-10 bg-black/40 rounded-xl border border-white/10 flex items-center justify-center group-hover:border-white/30 transition-colors duration-200">
                                @if(isset($game->category) && strtolower($game->category) == 'pc')
                                    <!-- Desktop/Monitor Icon for PC -->
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                @elseif(isset($game->category) && strtolower($game->category) == 'voucher')
                                    <!-- Gift/Voucher Icon -->
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                                @else
                                    <!-- Mobile Phone Icon for Mobile -->
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                @endif
                            </div>
                            <!-- Label -->
                            <span class="text-[10px] font-bold tracking-widest text-gray-500 uppercase group-hover:text-white transition-colors duration-200">#{{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <!-- Image (Floating Poster) -->
                        <div class="relative flex-grow flex items-center justify-center mb-2 overflow-hidden">
                            <div class="relative h-full w-auto aspect-[3/4] rounded-xl overflow-hidden shadow-2xl group-hover:scale-105 transition-transform duration-300 ease-out max-h-full">
                                <img src="{{ asset('images/' . $game->slug . '.png') }}" 
                                     onerror="this.src='https://dummyimage.com/400x600/18181b/52525b&text={{ urlencode($game->name) }}'"
                                     alt="{{ $game->name }}" 
                                     class="w-full h-full object-cover">
                                <!-- Shine Effect -->
                                <div class="absolute inset-0 bg-gradient-to-tr from-white/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>
                            </div>
                        </div>

                        <!-- Footer Info -->
                        <div class="text-center mt-auto z-10">
                            <h3 class="text-sm sm:text-base font-bold text-white mb-1 leading-tight group-hover:text-gray-200 transition-colors truncate px-1">{{ $game->name }}</h3>
                            <span class="inline-block px-2 py-0.5 rounded-full bg-white/5 text-[9px] font-bold tracking-widest uppercase text-gray-400 border border-white/5 group-hover:border-white/20 transition-all duration-200">
                                {{ $game->category ?? 'COLLECTION' }}
                            </span>
                        </div>
                    </a>
                    @endforeach
                </div>
                
                <!-- No Results Message -->
                <div id="noResults" class="hidden text-center py-20">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-xl font-bold text-gray-400">Game tidak ditemukan</h3>
                    <p class="text-gray-500">Coba kata kunci lain atau ubah filter.</p>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="features" class="py-24 bg-black border-t border-gray-900">
            <div class="w-full max-w-[95%] md:max-w-[90%] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4 fade-in text-white">Layanan Premium</h2>
                    <p class="text-gray-400 text-lg fade-in">Standar kualitas terbaik untuk kepuasan Anda</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center fade-in group">
                        <div class="w-20 h-20 bg-neutral-900 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-neutral-800 group-hover:border-white transition-colors duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-white">Proses Kilat</h3>
                        <p class="text-gray-400 text-sm">Pesanan masuk langsung diproses sistem otomatis detik itu juga.</p>
                    </div>
                    
                    <div class="text-center fade-in group">
                        <div class="w-20 h-20 bg-neutral-900 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-neutral-800 group-hover:border-white transition-colors duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-white">Jaminan Aman</h3>
                        <p class="text-gray-400 text-sm">Legalitas 100% dan terenkripsi. Uang kembali jika pesanan gagal.</p>
                    </div>
                    
                    <div class="text-center fade-in group">
                        <div class="w-20 h-20 bg-neutral-900 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-neutral-800 group-hover:border-white transition-colors duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-white">Metode Lengkap</h3>
                        <p class="text-gray-400 text-sm">QRIS, E-Wallet, Pulsa, hingga Virtual Account Bank tersedia.</p>
                    </div>
                    
                    <div class="text-center fade-in group">
                        <div class="w-20 h-20 bg-neutral-900 rounded-2xl flex items-center justify-center mx-auto mb-6 border border-neutral-800 group-hover:border-white transition-colors duration-300">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-3 text-white">Layanan 24/7</h3>
                        <p class="text-gray-400 text-sm">Kendala saat transaksi? CS kami siap membantu kapanpun.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="py-20 bg-black">
            <div class="w-full max-w-[95%] md:max-w-[90%] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="fade-in">
                        <h2 class="text-4xl md:text-5xl font-bold mb-6">Tentang FuseGamestore</h2>
                        <p class="text-gray-400 text-lg mb-6">
                            FuseGamestore adalah platform top-up game terpercaya dan tercepat di Indonesia. Kami menyediakan berbagai layanan top-up untuk game mobile, PC, dan berbagai voucher digital.
                        </p>
                        <p class="text-gray-400 text-lg mb-8">
                            Dengan sistem otomatis yang canggih, transaksi Anda akan diproses dalam hitungan detik. Kami berkomitmen untuk memberikan pengalaman terbaik bagi para gamers Indonesia.
                        </p>
                        <a href="#games" class="inline-block px-8 py-4 bg-white text-black rounded-lg hover:bg-gray-200 transition-all duration-200 font-semibold">
                            Mulai Sekarang
                        </a>
                    </div>
                    
                    <div class="fade-in">
                        <div class="bg-neutral-900 rounded-2xl border border-neutral-800 p-8 shadow-xl">
                            <div class="space-y-6">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-neutral-800 rounded-xl flex items-center justify-center flex-shrink-0 border border-neutral-700">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold mb-2 text-white">Terpercaya</h3>
                                        <p class="text-gray-400">Sudah dipercaya oleh jutaan gamers di Indonesia</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-neutral-800 rounded-xl flex items-center justify-center flex-shrink-0 border border-neutral-700">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold mb-2 text-white">Harga Terbaik</h3>
                                        <p class="text-gray-400">Dapatkan harga kompetitif untuk setiap transaksi</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-neutral-800 rounded-xl flex items-center justify-center flex-shrink-0 border border-neutral-700">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-bold mb-2 text-white">Mudah & Cepat</h3>
                                        <p class="text-gray-400">Proses top-up yang simple dan user-friendly</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="py-24 bg-black border-t border-gray-900">
            <div class="max-w-4xl mx-auto px-8 sm:px-10 lg:px-12">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4 fade-in text-white">Pertanyaan Umum</h2>
                    <p class="text-gray-400 text-lg fade-in">Punya pertanyaan? Mungkin jawabannya ada di sini.</p>
                </div>

                <div class="space-y-4 fade-in">
                    <details class="faq-details group">
                        <summary class="faq-summary text-white">Bagaimana cara melakukan top-up?</summary>
                        <div class="faq-content">
                            Caranya sangat mudah: 1. Pilih game favorit Anda, 2. Masukkan User ID & Server (jika diperlukan), 3. Pilih nominal yang diinginkan, 4. Pilih metode pembayaran, 5. Masukkan email untuk bukti bayar, 6. Klik "Bayar Sekarang" dan selesaikan pembayaran.
                        </div>
                    </details>

                    <details class="faq-details group">
                        <summary class="faq-summary text-white">Apa saja metode pembayaran yang tersedia?</summary>
                        <div class="faq-content">
                            Kami menyediakan berbagai pilihan pembayaran mulai dari QRIS, E-Wallet (OVO, Dana, GoPay), Transfer Bank (BCA, Mandiri), hingga pulsa. Semua transaksi diproses secara aman.
                        </div>
                    </details>

                    <details class="faq-details group">
                        <summary class="faq-summary text-white">Berapa lama proses top-up berlangsung?</summary>
                        <div class="faq-content">
                            Sistem kami bekerja secara otomatis 24 jam. Sebagian besar pesanan akan diproses secara instan dalam waktu 1-3 detik setelah pembayaran terverifikasi oleh sistem.
                        </div>
                    </details>

                    <details class="faq-details group">
                        <summary class="faq-summary text-white">Apakah layanan ini legal dan aman?</summary>
                        <div class="faq-content">
                            Tentu saja! Kami bekerja sama dengan mitra resmi untuk setiap produk game. Kami menjamin legalitas 100% dan keamanan data akun Anda.
                        </div>
                    </details>

                    <details class="faq-details group">
                        <summary class="faq-summary text-white">Bagaimana jika top-up saya belum masuk?</summary>
                        <div class="faq-content">
                            Jika dalam 10 menit pesanan belum masuk, silakan hubungi Customer Service kami melalui WhatsApp dengan melampirkan Nomor Order atau Bukti Pembayaran. Kami siap membantu 24/7.
                        </div>
                    </details>
                </div>
            </div>
        </section>

        <!-- Footer -->
            <footer class="relative z-10 bg-black border-t border-neutral-900 py-16 mt-20">
                <div class="w-full max-w-[95%] md:max-w-[90%] 2xl:max-w-[1600px] mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                        <div class="col-span-1 md:col-span-2 text-left">
                            <a href="{{ route('welcome') }}" class="flex items-center space-x-3 mb-6">
                                <img src="{{ asset('images/logo.png') }}" alt="FuseGamestore Logo" class="w-10 h-10 object-contain">
                                <span class="text-2xl font-bold">Fuse<span class="font-light">Gamestore</span></span>
                            </a>
                            <p class="text-gray-400 mb-6">Platform top-up game terpercaya dan tercepat di Indonesia. Nikmati pengalaman top-up yang mudah, cepat, dan aman.</p>
                        
                        <!-- Social Media Icons -->
                        <ul class="flex justify-start space-x-4">
                            <!-- Instagram -->
                            <li>
                                <a href="#" class="group relative flex justify-center items-center w-12 h-12 bg-white rounded-full overflow-hidden border-2 border-white z-10 transition-transform hover:-translate-y-1">
                                    <i class="fab fa-instagram text-gray-900 text-xl relative z-20 transition-all duration-500 group-hover:text-white group-hover:[transform:rotateY(360deg)]"></i>
                                    <div class="absolute top-full left-0 w-full h-full bg-neutral-900 transition-all duration-500 z-10 group-hover:top-0"></div>
                                </a>
                            </li>
                            <!-- Facebook -->
                            <li>
                                <a href="#" class="group relative flex justify-center items-center w-12 h-12 bg-white rounded-full overflow-hidden border-2 border-white z-10 transition-transform hover:-translate-y-1">
                                    <i class="fab fa-facebook-f text-gray-900 text-xl relative z-20 transition-all duration-500 group-hover:text-white group-hover:[transform:rotateY(360deg)]"></i>
                                    <div class="absolute top-full left-0 w-full h-full bg-neutral-900 transition-all duration-500 z-10 group-hover:top-0"></div>
                                </a>
                            </li>
                            <!-- WhatsApp -->
                            <li>
                                <a href="#" class="group relative flex justify-center items-center w-12 h-12 bg-white rounded-full overflow-hidden border-2 border-white z-10 transition-transform hover:-translate-y-1">
                                    <i class="fab fa-whatsapp text-gray-900 text-xl relative z-20 transition-all duration-500 group-hover:text-white group-hover:[transform:rotateY(360deg)]"></i>
                                    <div class="absolute top-full left-0 w-full h-full bg-neutral-900 transition-all duration-500 z-10 group-hover:top-0"></div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="font-bold text-lg mb-4">Quick Links</h3>
                        <ul class="space-y-2">
                            <li><a href="#home" class="text-gray-400 hover:text-white transition-colors duration-200">Home</a></li>
                            <li><a href="#games" class="text-gray-400 hover:text-white transition-colors duration-200">Games</a></li>
                            <li><a href="#features" class="text-gray-400 hover:text-white transition-colors duration-200">Features</a></li>
                            <li><a href="#about" class="text-gray-400 hover:text-white transition-colors duration-200">About</a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h3 class="font-bold text-lg mb-4">Support</h3>
                        <ul class="space-y-2">
                            <li><a href="#faq" class="text-gray-400 hover:text-white transition-colors duration-200">FAQ</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Contact Us</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Terms of Service</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="border-t border-gray-800 pt-8 text-center">
                    <p class="text-gray-400">&copy; 2026 FuseGamestore. All rights reserved.</p>
                </div>
            </div>
        </footer>

        <!-- Scroll to Top Button -->
        <button id="scrollToTopBtn" class="fixed bottom-20 right-4 md:bottom-8 md:right-8 z-50 bg-white text-black p-3 rounded-full shadow-lg transition-all duration-300 opacity-0 invisible hover:bg-gray-200 hover:scale-110 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
            </svg>
        </button>

        <!-- Fade-in Animation Script -->
        <script>
            // Intersection Observer for fade-in animation
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            // Observe all elements with fade-in class
            document.addEventListener('DOMContentLoaded', () => {
                const fadeElements = document.querySelectorAll('.fade-in');
                fadeElements.forEach(element => {
                    observer.observe(element);
                });
            });

            // Smooth scroll for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Banner Slider Logic
            let currentSlide = 0;
            const totalSlides = 3;
            const track = document.getElementById('banner-track');
            const dots = document.querySelectorAll('.slide-dot');
            let slideInterval;

            function updateDots() {
                dots.forEach((dot, index) => {
                    if (index === currentSlide % totalSlides) {
                        dot.classList.remove('bg-white/40');
                        dot.classList.add('bg-white');
                    } else {
                        dot.classList.remove('bg-white');
                        dot.classList.add('bg-white/40');
                    }
                });
            }

            function goToSlide(index) {
                currentSlide = index;
                updateSlider();
                resetTimer();
            }
            
            // Expose goToSlide to global scope so onclick works
            window.goToSlide = goToSlide;

            function updateSlider() {
                const translateX = -(currentSlide * 100);
                track.style.transform = `translateX(${translateX}%)`;
                
                // Handle transition end for infinite loop
                if (currentSlide === totalSlides) {
                    setTimeout(() => {
                        track.style.transition = 'none';
                        currentSlide = 0;
                        track.style.transform = `translateX(0%)`;
                        updateDots();
                        // Force reflow
                        track.offsetHeight; 
                        track.style.transition = 'transform 700ms cubic-bezier(0.4, 0, 0.2, 1)';
                    }, 700);
                }
                
                updateDots();
            }

            function nextSlide() {
                currentSlide++;
                updateSlider();
                
                if (currentSlide === totalSlides) {
                    // The updateSlider function handles the reset after transition
                    // But we want to reflect the dot change immediately for visual consistency
                    dots.forEach((dot, index) => {
                        if (index === 0) {
                            dot.classList.remove('bg-white/40');
                            dot.classList.add('bg-white');
                        } else {
                            dot.classList.remove('bg-white');
                            dot.classList.add('bg-white/40');
                        }
                    });
                }
            }

            function resetTimer() {
                clearInterval(slideInterval);
                slideInterval = setInterval(nextSlide, 5000);
            }


            // Start Slider
            resetTimer();

            // Scroll to Top Logic
            const scrollToTopBtn = document.getElementById('scrollToTopBtn');

            window.addEventListener('scroll', () => {
                if (window.scrollY > 300) {
                    scrollToTopBtn.classList.remove('opacity-0', 'invisible');
                    scrollToTopBtn.classList.add('opacity-100', 'visible');
                } else {
                    scrollToTopBtn.classList.add('opacity-0', 'invisible');
                    scrollToTopBtn.classList.remove('opacity-100', 'visible');
                }
            });

            scrollToTopBtn.addEventListener('click', () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Game Filter & Search Logic
            const searchInput = document.getElementById('gameSearch');
            const filterBtns = document.querySelectorAll('.filter-btn');
            const gamesGrid = document.getElementById('gamesGrid');
            const gameItems = document.querySelectorAll('.game-item');
            const noResults = document.getElementById('noResults');

            function filterGames() {
                const searchTerm = searchInput.value.toLowerCase().trim();
                const activeBtn = document.querySelector('.filter-btn.active');
                const activeCategory = activeBtn ? activeBtn.dataset.filter.toLowerCase() : 'all';
                let visibleCount = 0;

                requestAnimationFrame(() => {
                    gameItems.forEach(item => {
                        const name = (item.dataset.name || '').toLowerCase();
                        const category = (item.dataset.category || '').toLowerCase();
                        
                        const matchesSearch = !searchTerm || name.includes(searchTerm);
                        const matchesCategory = activeCategory === 'all' || category === activeCategory;
                        
                        if (matchesSearch && matchesCategory) {
                            item.style.display = 'flex';
                            visibleCount++;
                        } else {
                            item.style.display = 'none';
                        }
                    });

                    if (visibleCount === 0) {
                        gamesGrid.classList.add('hidden');
                        noResults.classList.remove('hidden');
                    } else {
                        gamesGrid.classList.remove('hidden');
                        noResults.classList.add('hidden');
                    }
                });
            }

            if(searchInput) {
                searchInput.addEventListener('input', filterGames);
                
                filterBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        // Update active state
                        filterBtns.forEach(b => {
                            b.classList.remove('active', 'bg-white', 'text-black');
                            b.classList.add('text-gray-400');
                        });
                        btn.classList.add('active', 'bg-white', 'text-black');
                        btn.classList.remove('text-gray-400');
                        
                        filterGames();
                    });
                });
            }

            // Typing Effect Logic
            const textToType = "Topup Game Tercepat dan Terpercaya";
            const typingElement = document.getElementById('typing-text');
            let typeIndex = 0;
            let isDeleting = false;

            function typeEffect() {
                if(!typingElement) return;

                let speed = isDeleting ? 50 : 100;

                if (!isDeleting && typeIndex < textToType.length) {
                    // Typing
                    typingElement.textContent = textToType.substring(0, typeIndex + 1);
                    typeIndex++;
                } else if (isDeleting && typeIndex > 0) {
                    // Deleting
                    typingElement.textContent = textToType.substring(0, typeIndex - 1);
                    typeIndex--;
                } 

                // Pause logic
                if (!isDeleting && typeIndex === textToType.length) {
                    speed = 2000; // Wait before deleting
                    isDeleting = true;
                } else if (isDeleting && typeIndex === 0) {
                    isDeleting = false;
                    speed = 500; // Wait before retyping
                }

                setTimeout(typeEffect, speed);
            }

            // Start typing
            typeEffect();

            // Sync Header Search with Game Search
            const headerSearch = document.getElementById('headerSearch');
            if(headerSearch && searchInput) {
                headerSearch.addEventListener('input', (e) => {
                    searchInput.value = e.target.value;
                    filterGames();
                    
                    // If not on games section, maybe scroll to it? 
                    // But usually users just type and see.
                });

                // Handle Enter key on Header Search to scroll to games
                headerSearch.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        document.getElementById('games').scrollIntoView({ behavior: 'smooth' });
                    }
                });
            }

            // Handle URL Search Parameter
            window.addEventListener('DOMContentLoaded', () => {
                const urlParams = new URLSearchParams(window.location.search);
                const searchParam = urlParams.get('search');
                if (searchParam && searchInput) {
                    searchInput.value = searchParam;
                    if(headerSearch) headerSearch.value = searchParam;
                    filterGames();
                    
                    // Scroll to games section if searching
                    setTimeout(() => {
                        document.getElementById('games').scrollIntoView({ behavior: 'smooth' });
                    }, 500);
                }
            });
        </script>
    </body>
</html>
