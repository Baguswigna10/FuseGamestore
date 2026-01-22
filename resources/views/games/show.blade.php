<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $game->name }} - FuseGamestore</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        
        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.6.3/css/all.css" integrity="sha384-UHRtZLI+pbxtHCWp1t77Bi1L4ZtiqrqD80Kn4Z8NTSRyMA2Fd33n5dQ8lWUE00s/" crossorigin="anonymous">
        
        <!-- Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body { font-family: 'Poppins', sans-serif; }
            .navbar-blur { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
            .glass-card { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.05); }
            
            /* Custom Scrollbar for better aesthetics */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: #000; }
            ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #444; }

            .payment-card input:checked + div {
                border-color: white;
                background: rgba(255, 255, 255, 0.1);
                transform: scale(1.02);
            }

            .nominal-card input:checked + div {
                border-color: white;
                background: rgba(255, 255, 255, 0.1);
                box-shadow: 0 0 20px rgba(255, 255, 255, 0.1);
            }
        </style>
    </head>
    <body class="bg-black text-white selection:bg-white/20">
        
        <!-- Live Wallpaper Background -->
        <div class="fixed inset-0 z-0">
            <video autoplay muted loop playsinline class="w-full h-full object-cover blur-[3px] opacity-40">
                <source src="{{ asset('videos/' . $game->slug . '.mp4') }}" type="video/mp4">
                <img src="{{ asset('images/auth-bg.png') }}" class="w-full h-full object-cover">
            </video>
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/80 to-black"></div>
            <div class="absolute inset-0 bg-black/40"></div>
        </div>

        <div class="relative z-10">
            <!-- Global Top Bar -->
            <div class="fixed top-0 left-0 right-0 z-50 navbar-blur bg-black/90 border-b border-gray-800">
                <div class="flex items-center justify-between px-6 md:px-12 h-20">
                    <a href="{{ route('welcome') }}" class="flex items-center space-x-3 flex-shrink-0 group">
                        <img src="{{ asset('images/logo.png') }}" alt="FuseGamestore Logo" class="w-8 h-8 md:w-10 md:h-10 object-contain group-hover:scale-110 transition-transform duration-200">
                        <span class="text-xl md:text-2xl font-bold tracking-tight">Fuse<span class="font-light">Gamestore</span></span>
                    </a>
                    
                    <div class="flex items-center space-x-2 md:space-x-4">
                        <div class="relative flex items-center">
                            <form action="{{ route('welcome') }}#games" method="GET" class="relative flex items-center">
                                <input type="text" name="search" placeholder="Cari game..." 
                                    class="w-11 h-11 bg-white/5 backdrop-blur-md border border-white/10 rounded-full pl-11 pr-0 text-white placeholder-transparent focus:placeholder-gray-500 focus:w-48 sm:focus:w-64 md:focus:w-80 focus:pr-4 focus:bg-white/10 focus:border-white/30 transition-all duration-200 outline-none cursor-pointer focus:cursor-text overflow-hidden">
                                <div class="absolute left-3 pointer-events-none text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                            </form>
                        </div>
                        <button onclick="toggleMobileMenu()" class="p-2 text-white hover:bg-white/10 rounded-full transition-colors focus:outline-none">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div id="mobile-sidebar" class="fixed inset-0 z-[60] translate-x-full transition-transform duration-200 invisible">
                <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="toggleMobileMenu()"></div>
                <div class="absolute right-0 top-0 bottom-0 w-64 bg-black border-l border-gray-800 p-6 flex flex-col shadow-2xl">
                    <div class="flex justify-between items-center mb-8">
                        <span class="text-xl font-bold">Menu</span>
                        <button onclick="toggleMobileMenu()" class="text-gray-400 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <div class="flex flex-col space-y-6">
                        <a href="{{ route('welcome') }}#home" class="text-lg text-gray-400 hover:text-white transition-colors font-medium">Home</a>
                        <a href="{{ route('welcome') }}#games" class="text-lg text-gray-400 hover:text-white transition-colors font-medium">Games</a>
                        <a href="{{ route('welcome') }}#features" class="text-lg text-gray-400 hover:text-white transition-colors font-medium">Features</a>
                        <a href="{{ route('welcome') }}#testimonials" class="text-lg text-gray-400 hover:text-white transition-colors font-medium">Reviews</a>
                    </div>
                    <div class="mt-8 border-t border-gray-800 pt-8">
                        @auth
                            <a href="{{ url('/home') }}" class="block w-full py-3 bg-white text-black font-bold text-center rounded-lg uppercase tracking-widest hover:bg-gray-200 transition-colors">Dashboard</a>
                        @else
                            <div class="flex flex-col gap-4">
                                <a href="{{ route('login') }}" class="w-full px-8 py-4 bg-transparent border border-white/30 text-white font-bold text-center rounded-full uppercase tracking-widest hover:bg-white/10 hover:border-white transition-all duration-300">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="group block w-full inline-flex items-center justify-center gap-3 py-4 px-6 bg-white text-black font-bold text-center rounded-full transition-all duration-300 active:scale-[0.98]">
                                        <svg stroke-linejoin="round" stroke-linecap="round" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" class="w-5 h-5 uppercase">
                                            <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"></path>
                                            <path d="M7 11l5 5l5 -5"></path>
                                            <path d="M12 4l0 12"></path>
                                        </svg>
                                        <span class="ml-3 uppercase tracking-widest">Register</span>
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

            <!-- Main Form -->
            <form action="{{ route('order.store') }}" method="POST">
                @csrf
                <input type="hidden" name="game_id" value="{{ $game->id }}">

                <!-- Page Header / Hero -->
                <div class="relative pt-32 pb-16 md:pt-40 md:pb-20 overflow-hidden">
                    <div class="max-w-7xl mx-auto px-6 md:px-12 relative">
                        <a href="{{ route('welcome') }}" class="inline-flex items-center text-sm font-medium text-gray-400 hover:text-white transition-all duration-150 mb-8 group bg-white/5 backdrop-blur-md border border-white/10 rounded-full px-4 py-2.5 hover:bg-white/10 hover:border-white/30">
                            <svg class="w-5 h-5 -translate-x-0 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            <span class="max-w-0 overflow-hidden whitespace-nowrap group-hover:max-w-xs group-hover:ml-3 transition-all duration-200 ease-out">Kembali</span>
                        </a>

                        <div class="flex flex-col md:flex-row items-center md:items-start gap-8 md:gap-12 animate-fade-in">
                            <div class="relative w-48 h-64 md:w-56 md:h-72 rounded-[2rem] overflow-hidden shadow-2xl border border-white/10 group">
                                <img src="{{ asset('images/' . $game->slug . '.png') }}" alt="{{ $game->name }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <div class="inline-block px-4 py-1.5 rounded-full bg-white/5 border border-white/10 text-[10px] font-bold tracking-[0.2em] uppercase text-gray-400 mb-4">Topup {{ $game->category ?? 'Game' }}</div>
                                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4 tracking-tight drop-shadow-lg leading-tight">{{ $game->name }}</h1>
                                <p class="text-gray-400 text-base md:text-lg max-w-2xl leading-relaxed">{{ $game->description ?? 'Top-up ' . $game->name . ' instan, aman, dan harga termurah hanya di FuseGamestore.' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="max-w-7xl mx-auto px-6 md:px-12 pb-32">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 text-left">
                        <!-- Left: Selection & Info -->
                        <div class="lg:col-span-2 space-y-12">
                            <!-- Step 1: Nominal -->
                            <div class="space-y-6">
                                <div class="flex items-center gap-3 md:gap-4">
                                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-base md:text-lg shadow-xl shrink-0">1</div>
                                    <h2 class="text-xl md:text-2xl font-bold tracking-tight px-3 py-1 bg-white/5 rounded-lg border border-white/5">Pilih Nominal</h2>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-3 md:gap-6">
                                    @foreach($game->items as $item)
                                    <label class="nominal-card cursor-pointer group h-full">
                                        <input type="radio" name="game_item_id" value="{{ $item->id }}" class="sr-only" required onchange="updateSummary('{{ $item->name }}', {{ $item->price }})">
                                        <div class="relative flex flex-col p-5 md:p-8 bg-white/5 backdrop-blur-sm rounded-[1.25rem] md:rounded-[2rem] border border-white/10 hover:border-white/30 transition-all duration-300 hover:-translate-y-2 overflow-hidden h-full"> 
                                            
                                            <!-- Top Section -->
                                            <div class="flex justify-between items-start mb-4 md:mb-10">
                                                <div class="w-8 h-8 md:w-12 md:h-12 bg-black/40 rounded-lg md:rounded-xl border border-white/10 flex items-center justify-center group-hover:border-white/30 transition-colors duration-200">
                                                    <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                    </svg>
                                                </div>
                                                <span class="text-[8px] md:text-[10px] font-bold tracking-widest text-gray-500 uppercase group-hover:text-white transition-colors duration-200">#{{ str_pad($loop->iteration, 3, '0', STR_PAD_LEFT) }}</span>
                                            </div>

                                            <!-- Content Section -->
                                            <div class="flex flex-col flex-grow">
                                                <h3 class="text-sm md:text-xl font-bold text-white mb-2 group-hover:text-gray-200 transition-colors leading-tight">{{ $item->name }}</h3>
                                                <div class="flex items-baseline gap-1 mt-auto">
                                                    <span class="text-[10px] md:text-xs font-medium text-gray-500 italic">Rp</span>
                                                    <span class="text-lg md:text-3xl font-bold text-white tracking-tight">{{ number_format($item->price, 0, ',', '.') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Step 2: Account Info -->
                            <div class="space-y-6">
                                <div class="flex items-center gap-3 md:gap-4">
                                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-base md:text-lg shadow-xl shrink-0">2</div>
                                    <h2 class="text-xl md:text-2xl font-bold tracking-tight px-3 py-1 bg-white/5 rounded-lg border border-white/5">Data Akun</h2>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 p-8 bg-white/5 backdrop-blur-md rounded-[2.5rem] border border-white/10 shadow-2xl">
                                    <div class="space-y-2">
                                        <label class="text-xs font-bold uppercase tracking-[0.2em] text-gray-500 ml-2">User ID / Nickname</label>
                                        <input type="text" name="game_user_id" required 
                                            class="w-full px-6 py-4 bg-black/40 border border-white/10 rounded-2xl text-white placeholder-gray-600 focus:outline-none focus:border-white/40 focus:bg-black/60 transition-all"
                                            placeholder="Contoh: 12345678 (1234)">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-xs font-bold uppercase tracking-[0.2em] text-gray-500 ml-2">Server (Opsional)</label>
                                        <input type="text" name="game_server"
                                            class="w-full px-6 py-4 bg-black/40 border border-white/10 rounded-2xl text-white placeholder-gray-600 focus:outline-none focus:border-white/40 focus:bg-black/60 transition-all"
                                            placeholder="Contoh: Asia / Indonesia">
                                    </div>
                                </div>
                            </div>

                            <!-- Step 3: Payment -->
                            <div class="space-y-6">
                                <div class="flex items-center gap-3 md:gap-4">
                                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-base md:text-lg shadow-xl shrink-0">3</div>
                                    <h2 class="text-xl md:text-2xl font-bold tracking-tight px-3 py-1 bg-white/5 rounded-lg border border-white/5">Pilih Pembayaran</h2>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 md:gap-6">
                                    @php
                                        $methods = [
                                            ['id' => 'gopay', 'name' => 'GoPay', 'icon' => 'https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg'],
                                            ['id' => 'ovo', 'name' => 'OVO', 'icon' => 'https://upload.wikimedia.org/wikipedia/commons/e/eb/Logo_ovo_purple.svg'],
                                            ['id' => 'dana', 'name' => 'DANA', 'icon' => 'https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg'],
                                            ['id' => 'qris', 'name' => 'QRIS', 'icon' => 'https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg'],
                                            ['id' => 'bca', 'name' => 'Transfer BCA', 'icon' => 'https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg'],
                                            ['id' => 'mandiri', 'name' => 'Mandiri', 'icon' => 'https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg'],
                                        ];
                                    @endphp
                                    @foreach($methods as $method)
                                    <label class="payment-card cursor-pointer group h-full">
                                        <input type="radio" name="payment_method" value="{{ $method['id'] }}" class="sr-only" required>
                                        <div class="flex flex-col items-center justify-center p-5 md:p-6 bg-white/5 backdrop-blur-sm rounded-[1.25rem] md:rounded-[2rem] border border-white/10 hover:border-white/30 transition-all duration-300 hover:-translate-y-2 h-full">
                                            <div class="h-8 md:h-10 mb-4 flex items-center justify-center">
                                                <img src="{{ $method['icon'] }}" alt="{{ $method['name'] }}" class="max-h-full max-w-full brightness-0 invert opacity-40 group-hover:opacity-100 transition-opacity p-1">
                                            </div>
                                            <span class="text-[10px] font-black uppercase tracking-widest text-gray-500 group-hover:text-white transition-colors">{{ $method['name'] }}</span>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Step 4: Contact -->
                            <div class="space-y-6">
                                <div class="flex items-center gap-3 md:gap-4">
                                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-white text-black flex items-center justify-center font-bold text-base md:text-lg shadow-xl shrink-0">4</div>
                                    <h2 class="text-xl md:text-2xl font-bold tracking-tight px-3 py-1 bg-white/5 rounded-lg border border-white/5">Kontak & Bayar</h2>
                                </div>
                                <div class="p-8 bg-white/5 backdrop-blur-md rounded-[2.5rem] border border-white/10 shadow-2xl space-y-6">
                                    <div class="space-y-2">
                                        <label class="text-xs font-bold uppercase tracking-[0.2em] text-gray-500 ml-2">Email (Untuk Bukti)</label>
                                        <input type="email" name="customer_email" required 
                                            class="w-full px-6 py-4 bg-black/40 border border-white/10 rounded-2xl text-white placeholder-gray-600 focus:outline-none focus:border-white/40 focus:bg-black/60 transition-all font-medium"
                                            placeholder="email@anda.com">
                                    </div>

                                    <!-- Mobile Summary -->
                                    <div class="lg:hidden p-6 bg-black/40 rounded-[2rem] border border-white/5 space-y-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-16 h-16 rounded-xl overflow-hidden border border-white/10 shrink-0">
                                                <img src="{{ asset('images/' . $game->slug . '.png') }}" class="w-full h-full object-cover">
                                            </div>
                                            <div class="text-left">
                                                <div class="text-base font-bold">{{ $game->name }}</div>
                                                <div class="summary-nom-name text-xs text-gray-500 font-medium italic">Belum pilih nominal</div>
                                            </div>
                                        </div>
                                        <div class="space-y-2 pt-2 border-t border-white/5">
                                            <div class="flex justify-between items-center text-xs">
                                                <span class="text-gray-500 font-medium">Harga</span>
                                                <span class="summary-price font-bold text-white">Rp 0</span>
                                            </div>
                                            <div class="flex justify-between items-center text-xs">
                                                <span class="text-gray-500 font-medium">Biaya Admin</span>
                                                <span class="font-bold text-green-500 uppercase">Gratis</span>
                                            </div>
                                            <div class="flex justify-between items-center pt-2 border-t border-white/5">
                                                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Total</span>
                                                <span class="summary-total text-xl font-bold text-white tracking-tighter">Rp 0</span>
                                            </div>
                                        </div>
                                    </div>

                                    <button type="submit" class="group block w-full inline-flex items-center justify-center gap-3 py-4 px-6 bg-white text-black font-bold text-center rounded-full transition-all duration-300 shadow-[0_8px_25px_-8px_rgba(255,255,255,0.4)] hover:shadow-[0_10px_30px_-6px_rgba(255,255,255,0.6)] hover:border hover:border-gray-300 active:scale-[0.98]">
                                        <span>Bayar Sekarang</span>
                                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Summary (Sticky) -->
                        <div class="hidden lg:col-span-1 lg:block">
                            <div class="sticky top-28 p-8 bg-black/60 backdrop-blur-xl rounded-[3rem] border border-white/10 shadow-3xl text-center">
                                <h3 class="text-xl font-bold tracking-[0.2em] text-gray-500 mb-8 border-b border-white/5 pb-4">Checkout</h3>
                                
                                <div class="space-y-6">
                                    <div class="flex flex-col items-center">
                                        <div class="w-24 h-24 rounded-3xl overflow-hidden border-2 border-white/10 shadow-2xl mb-4 group overflow-hidden">
                                            <img src="{{ asset('images/' . $game->slug . '.png') }}" class="w-full h-full object-cover">
                                        </div>
                                        <div class="text-xl font-bold">{{ $game->name }}</div>
                                        <div class="summary-nom-name text-gray-500 font-medium">Belum pilih nominal</div>
                                    </div>

                                    <div class="space-y-3 pt-6 border-t border-white/5">
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-gray-500 font-medium">Harga</span>
                                            <span class="summary-price font-bold">Rp 0</span>
                                        </div>
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-gray-500 font-medium">Biaya Admin</span>
                                            <span class="font-bold text-green-500">GRATIS</span>
                                        </div>
                                    </div>

                                    <div class="pt-6 border-t-2 border-white/10">
                                        <div class="text-xs font-bold uppercase tracking-[0.3em] text-gray-500 mb-2">Total Pembayaran</div>
                                        <div class="summary-total text-4xl font-bold tracking-tighter">Rp 0</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Footer -->
            <footer class="relative z-10 bg-black border-t border-neutral-900 py-16 mt-20">
                <div class="max-w-7xl mx-auto px-8 sm:px-10 lg:px-12">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                        <div class="col-span-1 md:col-span-2 text-left">
                            <a href="{{ route('welcome') }}" class="flex items-center space-x-3 mb-6">
                                <img src="{{ asset('images/logo.png') }}" alt="FuseGamestore Logo" class="w-10 h-10 object-contain">
                                <span class="text-2xl font-bold">Fuse<span class="font-light">Gamestore</span></span>
                            </a>
                            <p class="text-gray-400 mb-6">Platform top-up game terpercaya dan tercepat di Indonesia. Nikmati pengalaman top-up yang mudah, cepat, dan aman.</p>
                            
                            <ul class="flex justify-start space-x-4">
                                <li>
                                    <a href="#" class="group relative flex justify-center items-center w-12 h-12 bg-white rounded-full overflow-hidden border-2 border-white z-10 transition-transform hover:-translate-y-1">
                                        <i class="fab fa-instagram text-gray-900 text-xl relative z-20 transition-all duration-500 group-hover:text-white group-hover:[transform:rotateY(360deg)]"></i>
                                        <div class="absolute top-full left-0 w-full h-full bg-neutral-900 transition-all duration-500 z-10 group-hover:top-0"></div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="group relative flex justify-center items-center w-12 h-12 bg-white rounded-full overflow-hidden border-2 border-white z-10 transition-transform hover:-translate-y-1">
                                        <i class="fab fa-facebook-f text-gray-900 text-xl relative z-20 transition-all duration-500 group-hover:text-white group-hover:[transform:rotateY(360deg)]"></i>
                                        <div class="absolute top-full left-0 w-full h-full bg-neutral-900 transition-all duration-500 z-10 group-hover:top-0"></div>
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="group relative flex justify-center items-center w-12 h-12 bg-white rounded-full overflow-hidden border-2 border-white z-10 transition-transform hover:-translate-y-1">
                                        <i class="fab fa-whatsapp text-gray-900 text-xl relative z-20 transition-all duration-500 group-hover:text-white group-hover:[transform:rotateY(360deg)]"></i>
                                        <div class="absolute top-full left-0 w-full h-full bg-neutral-900 transition-all duration-500 z-10 group-hover:top-0"></div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="text-left">
                            <h3 class="font-bold text-lg mb-4">Quick Links</h3>
                            <ul class="space-y-2">
                                <li><a href="{{ route('welcome') }}#home" class="text-gray-400 hover:text-white transition-colors duration-200">Home</a></li>
                                <li><a href="{{ route('welcome') }}#games" class="text-gray-400 hover:text-white transition-colors duration-200">Games</a></li>
                                <li><a href="{{ route('welcome') }}#features" class="text-gray-400 hover:text-white transition-colors duration-200">Features</a></li>
                                <li><a href="{{ route('welcome') }}#about" class="text-gray-400 hover:text-white transition-colors duration-200">About</a></li>
                            </ul>
                        </div>
                        
                        <div class="text-left">
                            <h3 class="font-bold text-lg mb-4">Support</h3>
                            <ul class="space-y-2">
                                <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">FAQ</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Contact Us</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Terms of Service</a></li>
                                <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Privacy Policy</a></li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-800 pt-8 text-center">
                        <p class="text-gray-400">&copy; {{ date('Y') }} FuseGamestore. All rights reserved.</p>
                    </div>
                </div>
            </footer>
        </div>

        <script>
            function toggleMobileMenu() {
                const sidebar = document.getElementById('mobile-sidebar');
                if (sidebar.classList.contains('translate-x-full')) {
                    sidebar.classList.remove('invisible');
                    setTimeout(() => sidebar.classList.remove('translate-x-full'), 10);
                } else {
                    sidebar.classList.add('translate-x-full');
                    setTimeout(() => sidebar.classList.add('invisible'), 200);
                }
            }

            function updateSummary(name, price) {
                const formatted = new Intl.NumberFormat('id-ID').format(price);
                
                // Update all summary elements (mobile & desktop)
                document.querySelectorAll('.summary-nom-name').forEach(el => el.innerText = name);
                document.querySelectorAll('.summary-price').forEach(el => el.innerText = 'Rp ' + formatted);
                document.querySelectorAll('.summary-total').forEach(el => el.innerText = 'Rp ' + formatted);
                
                // Visual feedback scroll to next step on mobile
                if(window.innerWidth < 1024) {
                    // Optional: scroll to next step if needed
                }
            }
        </script>
    </body>
</html>
