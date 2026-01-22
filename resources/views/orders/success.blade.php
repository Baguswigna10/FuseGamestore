<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - FuseGamestore</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-black text-white min-h-screen flex items-center justify-center p-8 sm:p-10 lg:p-12">
    <div class="max-w-2xl w-full">
        <!-- Success Icon -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-green-500/20 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold mb-2">Pesanan Berhasil!</h1>
            <p class="text-gray-400">Terima kasih telah melakukan pemesanan di FuseGamestore</p>
        </div>

        <!-- Order Details -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl border border-gray-700 p-8 mb-6">
            <div class="flex items-center justify-between mb-6 pb-6 border-b border-gray-700">
                <div>
                    <div class="text-gray-400 text-sm">No. Pesanan</div>
                    <div class="text-2xl font-bold">{{ $order->order_number }}</div>
                </div>
                <div class="px-4 py-2 bg-yellow-500/20 text-yellow-500 rounded-lg font-semibold">
                    {{ ucfirst($order->status) }}
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-{{ $order->game->gradient_from }} to-{{ $order->game->gradient_to }} rounded-xl flex items-center justify-center text-xl font-bold">
                        {{ strtoupper(substr($order->game->slug, 0, 2)) }}
                    </div>
                    <div class="flex-1">
                        <div class="font-bold text-lg">{{ $order->game->name }}</div>
                        <div class="text-gray-400">{{ $order->gameItem->name }}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-xl">Rp {{ number_format($order->amount, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-700 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">User ID Game</span>
                        <span class="font-semibold">{{ $order->game_user_id }}</span>
                    </div>
                    @if($order->game_server)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Server</span>
                        <span class="font-semibold">{{ $order->game_server }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Email</span>
                        <span class="font-semibold">{{ $order->customer_email }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-400">Metode Pembayaran</span>
                        <span class="font-semibold uppercase">{{ $order->payment_method }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl border border-gray-700 p-8 mb-6">
            <h3 class="font-bold text-lg mb-4">Langkah Selanjutnya</h3>
            <ol class="space-y-3 text-gray-300">
                <li class="flex items-start">
                    <span class="w-6 h-6 bg-white text-black rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 mt-0.5 mr-3">1</span>
                    <span>Silakan lakukan pembayaran sesuai dengan metode yang dipilih</span>
                </li>
                <li class="flex items-start">
                    <span class="w-6 h-6 bg-white text-black rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 mt-0.5 mr-3">2</span>
                    <span>Setelah pembayaran dikonfirmasi, item akan otomatis masuk ke akun game Anda</span>
                </li>
                <li class="flex items-start">
                    <span class="w-6 h-6 bg-white text-black rounded-full flex items-center justify-center font-bold text-sm flex-shrink-0 mt-0.5 mr-3">3</span>
                    <span>Cek email Anda untuk detail pesanan dan bukti pembayaran</span>
                </li>
            </ol>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-4">
            <a href="{{ route('welcome') }}" class="flex-1 py-4 bg-white text-black rounded-lg font-bold text-center hover:bg-gray-200 transition-all">
                Kembali ke Beranda
            </a>
            <button onclick="window.print()" class="flex-1 py-4 bg-gray-800 border border-gray-600 rounded-lg font-bold hover:bg-gray-700 transition-all">
                Print Invoice
            </button>
        </div>
    </div>
</body>
</html>
