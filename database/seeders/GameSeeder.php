<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameItem;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $games = [
            [
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'description' => 'Top-up Diamonds Mobile Legends dengan cepat dan aman',
                'category' => 'mobile',
                'gradient_from' => 'purple-600',
                'gradient_to' => 'blue-600',
                'items' => [
                    ['name' => '50 Diamonds', 'amount' => 50, 'price' => 15000],
                    ['name' => '100 Diamonds', 'amount' => 100, 'price' => 28000],
                    ['name' => '250 Diamonds', 'amount' => 250, 'price' => 70000],
                    ['name' => '500 Diamonds', 'amount' => 500, 'price' => 140000],
                    ['name' => '1000 Diamonds', 'amount' => 1000, 'price' => 280000],
                ],
            ],
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'description' => 'Top-up Diamonds Free Fire instant delivery',
                'category' => 'mobile',
                'gradient_from' => 'orange-600',
                'gradient_to' => 'red-600',
                'items' => [
                    ['name' => '50 Diamonds', 'amount' => 50, 'price' => 7000],
                    ['name' => '100 Diamonds', 'amount' => 100, 'price' => 14000],
                    ['name' => '210 Diamonds', 'amount' => 210, 'price' => 28000],
                    ['name' => '500 Diamonds', 'amount' => 500, 'price' => 70000],
                    ['name' => '1000 Diamonds', 'amount' => 1000, 'price' => 140000],
                ],
            ],
            [
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'description' => 'Top-up UC PUBG Mobile termurah dan terpercaya',
                'category' => 'mobile',
                'gradient_from' => 'yellow-600',
                'gradient_to' => 'orange-600',
                'items' => [
                    ['name' => '60 UC', 'amount' => 60, 'price' => 15000],
                    ['name' => '325 UC', 'amount' => 325, 'price' => 75000],
                    ['name' => '660 UC', 'amount' => 660, 'price' => 150000],
                    ['name' => '1800 UC', 'amount' => 1800, 'price' => 400000],
                ],
            ],
            [
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'description' => 'Top-up Genesis Crystal Genshin Impact',
                'category' => 'pc',
                'gradient_from' => 'pink-600',
                'gradient_to' => 'purple-600',
                'items' => [
                    ['name' => '60 Genesis Crystal', 'amount' => 60, 'price' => 16000],
                    ['name' => '300 Genesis Crystal', 'amount' => 300, 'price' => 79000],
                    ['name' => '980 Genesis Crystal', 'amount' => 980, 'price' => 249000],
                    ['name' => '1980 Genesis Crystal', 'amount' => 1980, 'price' => 489000],
                    ['name' => '3280 Genesis Crystal', 'amount' => 3280, 'price' => 799000],
                ],
            ],
            [
                'name' => 'Honkai Star Rail',
                'slug' => 'honkai-star-rail',
                'description' => 'Top-up Oneiric Shard Honkai Star Rail',
                'category' => 'pc',
                'gradient_from' => 'blue-600',
                'gradient_to' => 'cyan-600',
                'items' => [
                    ['name' => '60 Oneiric', 'amount' => 60, 'price' => 16000],
                    ['name' => '300 Oneiric', 'amount' => 300, 'price' => 79000],
                    ['name' => '980 Oneiric', 'amount' => 980, 'price' => 249000],
                    ['name' => '1980 Oneiric', 'amount' => 1980, 'price' => 489000],
                ],
            ],
            [
                'name' => 'Valorant',
                'slug' => 'valorant',
                'description' => 'Top-up VP Valorant untuk skin dan battle pass',
                'category' => 'pc',
                'gradient_from' => 'red-600',
                'gradient_to' => 'pink-600',
                'items' => [
                    ['name' => '125 VP', 'amount' => 125, 'price' => 15000],
                    ['name' => '420 VP', 'amount' => 420, 'price' => 50000],
                    ['name' => '700 VP', 'amount' => 700, 'price' => 85000],
                    ['name' => '1375 VP', 'amount' => 1375, 'price' => 160000],
                    ['name' => '2400 VP', 'amount' => 2400, 'price' => 280000],
                ],
            ],
            [
                'name' => 'Steam Wallet',
                'slug' => 'steam-wallet',
                'description' => 'Steam Wallet Code Indonesia',
                'category' => 'voucher',
                'gradient_from' => 'gray-700',
                'gradient_to' => 'gray-600',
                'items' => [
                    ['name' => 'IDR 12.000', 'amount' => 12000, 'price' => 13000],
                    ['name' => 'IDR 45.000', 'amount' => 45000, 'price' => 48000],
                    ['name' => 'IDR 60.000', 'amount' => 60000, 'price' => 63000],
                    ['name' => 'IDR 90.000', 'amount' => 90000, 'price' => 95000],
                    ['name' => 'IDR 120.000', 'amount' => 120000, 'price' => 125000],
                    ['name' => 'IDR 250.000', 'amount' => 250000, 'price' => 260000],
                ],
            ],
            [
                'name' => 'Google Play',
                'slug' => 'google-play',
                'description' => 'Google Play Gift Card Indonesia',
                'category' => 'voucher',
                'gradient_from' => 'green-600',
                'gradient_to' => 'teal-600',
                'items' => [
                    ['name' => 'IDR 10.000', 'amount' => 10000, 'price' => 11000],
                    ['name' => 'IDR 20.000', 'amount' => 20000, 'price' => 22000],
                    ['name' => 'IDR 50.000', 'amount' => 50000, 'price' => 53000],
                    ['name' => 'IDR 100.000', 'amount' => 100000, 'price' => 105000],
                    ['name' => 'IDR 150.000', 'amount' => 150000, 'price' => 157000],
                    ['name' => 'IDR 300.000', 'amount' => 300000, 'price' => 312000],
                ],
            ],
        ];

        foreach ($games as $gameData) {
            $items = $gameData['items'];
            unset($gameData['items']);

            $game = Game::create($gameData);

            foreach ($items as $item) {
                $game->items()->create($item);
            }
        }
    }
}
