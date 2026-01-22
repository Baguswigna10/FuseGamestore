<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - FuseGamestore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-black text-white">
    <!-- Fullscreen Background -->
    <div class="fixed inset-0 z-0">
        <!-- EDIT BAGIAN INI UNTUK GANTI LIVE WALLPAPER -->
        <!-- Simpan file video anda di: public/videos/live-wallpaper.mp4 -->
        <video autoplay muted loop playsinline class="w-full h-full object-cover blur-[3px]">
            <source src="{{ asset('videos/live-wallpaper.mp4') }}" type="video/mp4">
            <!-- Fallback jika video gagal load, akan pakai gambar ini -->
            <img src="{{ asset('images/auth-bg.png') }}" class="w-full h-full object-cover blur-[3px]">
        </video>
        <!-- Overlay Gelap -->
            <!-- Dark Overlay & Gradient -->
            <!-- Atas: Gelap transparan (40%) -->
            <!-- Tengah: Semakin gelap -->
            <!-- Bawah: Hitam pekat (100%) untuk menyatu dengan section berikutnya -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/80 to-black"></div>
            
            <!-- Tambahan grain/texture jika perlu (opsional) -->
            <div class="absolute inset-0 bg-black/20 mix-blend-overlay"></div>
    </div>

    <!-- Main container fixed height, no body scroll -->
    <div class="relative z-10 h-screen flex w-full overflow-hidden">
        <!-- Left Panel - Content Only (Fixed) -->
        <div class="hidden lg:flex lg:w-1/2 flex-col justify-center px-12 text-white h-screen">
            <div class="w-full">
                <div class="mb-6">
                    <img src="{{ asset('images/logo.png') }}" class="w-12 h-12 object-contain" alt="Logo">
                </div>
                <h2 class="text-4xl font-bold mb-4">Get Started with Us</h2>
                <p class="text-gray-300 text-lg">Bergabunglah sekarang dan nikmati kemudahan top-up game.</p>
            </div>

            <div class="space-y-4 mt-8">
                <!-- Step 1 -->
                <div id="step-1" class="step-item flex items-center space-x-4 p-4 rounded-xl border backdrop-blur-sm transition-all duration-500 ease-in-out bg-white/15 border-white/30 opacity-100 translate-x-2">
                    <div class="step-circle w-8 h-8 rounded-full flex items-center justify-center font-bold transition-all duration-500 bg-white text-black">1</div>
                    <span class="font-medium">Buat akun Anda</span>
                </div>

                <!-- Step 2 -->
                <div id="step-2" class="step-item flex items-center space-x-4 p-4 rounded-xl border backdrop-blur-sm transition-all duration-500 ease-in-out bg-white/5 border-white/5 opacity-40 translate-x-0">
                    <div class="step-circle w-8 h-8 rounded-full flex items-center justify-center font-bold transition-all duration-500 bg-white/20 text-white">2</div>
                    <span class="font-medium">Verifikasi Email</span>
                </div>

                <!-- Step 3 -->
                <div id="step-3" class="step-item flex items-center space-x-4 p-4 rounded-xl border backdrop-blur-sm transition-all duration-500 ease-in-out bg-white/5 border-white/5 opacity-40 translate-x-0">
                    <div class="step-circle w-8 h-8 rounded-full flex items-center justify-center font-bold transition-all duration-500 bg-white/20 text-white">3</div>
                    <span class="font-medium">Siap Bertransaksi</span>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const steps = [1, 2, 3];
                let activeIndex = 0;

                setInterval(() => {
                    // Move to next step
                    activeIndex = (activeIndex + 1) % steps.length;
                    const activeStep = steps[activeIndex];

                    steps.forEach(step => {
                        const el = document.getElementById(`step-${step}`);
                        const circle = el.querySelector('.step-circle');
                        
                        if (step === activeStep) {
                            // Make Active
                            el.classList.remove('bg-white/5', 'border-white/5', 'opacity-40', 'translate-x-0');
                            el.classList.add('bg-white/15', 'border-white/30', 'opacity-100', 'translate-x-2');
                            
                            circle.classList.remove('bg-white/20', 'text-white');
                            circle.classList.add('bg-white', 'text-black');
                        } else {
                            // Make Inactive
                            el.classList.remove('bg-white/15', 'border-white/30', 'opacity-100', 'translate-x-2');
                            el.classList.add('bg-white/5', 'border-white/5', 'opacity-40', 'translate-x-0');
                            
                            circle.classList.remove('bg-white', 'text-black');
                            circle.classList.add('bg-white/20', 'text-white');
                        }
                    });
                }, 2500); // Ganti setiap 2.5 detik
            });
        </script>

        <!-- Right Panel - Register Form (Scrollable) -->
        <div class="w-full lg:w-1/2 h-full overflow-y-auto bg-black/90 backdrop-blur-md border-l border-neutral-800">
            <div class="min-h-full w-full flex items-center justify-center px-8 lg:px-16">
                <div class="w-full max-w-md py-10">
                    <!-- Back Button -->
                    <a href="{{ request()->query('from' ) == 'login' ? route('login') : route('welcome') }}" id="backButton" class="inline-flex items-center text-sm font-medium text-gray-400 hover:text-white transition-all duration-150 mb-8 group bg-white/5 backdrop-blur-md border border-white/10 rounded-full px-4 py-2.5 hover:bg-white/10 hover:border-white/30">
                        <svg class="w-5 h-5 -translate-x-0 group-hover:-translate-x-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        <span class="max-w-0 overflow-hidden whitespace-nowrap group-hover:max-w-xs group-hover:ml-3 transition-all duration-200 ease-out">Kembali</span>
                    </a>

                    <div class="text-center mb-10">
                        <h2 class="text-3xl font-bold text-white mb-2">Sign Up Account</h2>
                        <p class="text-gray-400">Masukkan data diri Anda untuk membuat akun</p>
                    </div>

                    <!-- Social Login -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                <button class="flex items-center justify-center py-3 px-4 bg-neutral-900 border border-neutral-800 rounded-lg text-white hover:bg-neutral-800 transition-colors">
                    <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12.545,10.239v3.821h5.445c-0.712,2.315-2.647,3.972-5.445,3.972c-3.332,0-6.033-2.701-6.033-6.032s2.701-6.032,6.033-6.032c1.498,0,2.866,0.549,3.921,1.453l2.814-2.814C17.503,2.988,15.139,2,12.545,2C7.021,2,2.543,6.477,2.543,12s4.478,10,10.002,10c8.396,0,10.249-7.85,9.426-11.748L12.545,10.239z"/>
                    </svg>
                    Google
                </button>
                <button class="flex items-center justify-center py-3 px-4 bg-neutral-900 border border-neutral-800 rounded-lg text-white hover:bg-neutral-800 transition-colors">
                    <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                    </svg>
                    Github
                </button>
            </div>

            <div class="relative mb-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-neutral-800"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-black text-gray-500 rounded">Or continue with</span>
                </div>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full px-4 py-3 bg-neutral-900 border border-neutral-800 rounded-lg text-gray-300 placeholder-gray-600 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors" placeholder="eg. John Doe">
                    @error('name')
                        <span class="text-red-500 text-sm mt-1 mb-1 block">{{ $message }}</span>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-3 bg-neutral-900 border border-neutral-800 rounded-lg text-gray-300 placeholder-gray-600 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors" placeholder="eg. john@example.com">
                    @error('email')
                        <span class="text-red-500 text-sm mt-1 mb-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Password</label>
                    <div class="relative">
                        <input type="password" id="reg-password" name="password" required class="w-full px-4 py-3 bg-neutral-900 border border-neutral-800 rounded-lg text-gray-300 placeholder-gray-600 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors pr-10" placeholder="Create a password">
                        <button type="button" onclick="toggleRegPassword('reg-password', 'eye-icon-pass')" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-white focus:outline-none">
                            <svg id="eye-icon-pass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-red-500 text-sm mt-1 mb-1 block">{{ $message }}</span>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Must be at least 8 characters</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Confirm Password</label>
                    <div class="relative">
                        <input type="password" id="reg-password-confirm" name="password_confirmation" required class="w-full px-4 py-3 bg-neutral-900 border border-neutral-800 rounded-lg text-gray-300 placeholder-gray-600 focus:outline-none focus:border-white focus:ring-1 focus:ring-white transition-colors pr-10" placeholder="Confirm your password">
                        <button type="button" onclick="toggleRegPassword('reg-password-confirm', 'eye-icon-confirm')" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 hover:text-white focus:outline-none">
                            <svg id="eye-icon-confirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <script>
                    function toggleRegPassword(inputId, iconId) {
                        const input = document.getElementById(inputId);
                        const icon = document.getElementById(iconId);
                        
                        if (input.type === 'password') {
                            input.type = 'text';
                            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
                        } else {
                            input.type = 'password';
                            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
                        }
                    }
                </script>

                <button type="submit" class="w-full py-3.5 bg-white text-black rounded-lg font-bold text-lg hover:bg-gray-200 transition-all">
                    Sign Up
                </button>

                <p class="text-center text-gray-400">
                    Already have an account? 
                    <a href="{{ route('login') }}?from=register" class="text-white font-semibold hover:underline">Log in</a>
                </p>
            </form>
        </div>
            </div>
        </div>
    </div>

<style>
    @keyframes pulse-slow {
        0%, 100% { transform: scale(1.1); }
        50% { transform: scale(1.15); }
    }
    .animate-pulse-slow {
        animation: pulse-slow 10s ease-in-out infinite;
    }
</style>
    </div>
</body>
</html>
