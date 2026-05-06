<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Product;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'name' => 'Mobile Legends',
                'slug' => 'mobile-legends',
                'description' => 'Top up Diamond Mobile Legends: Bang Bang termurah dan tercepat hanya di Ralzz Game.',
                'image' => 'images/games/mobile-legends.png',
                'category' => 'mobile',
                'is_popular' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'products' => [
                    ['name' => '86 Diamonds', 'price' => 19000, 'original_price' => 22000, 'sku' => 'ML-86'],
                    ['name' => '172 Diamonds', 'price' => 38000, 'original_price' => 44000, 'sku' => 'ML-172'],
                    ['name' => '257 Diamonds', 'price' => 57000, 'original_price' => 66000, 'sku' => 'ML-257'],
                    ['name' => '344 Diamonds', 'price' => 76000, 'original_price' => 88000, 'sku' => 'ML-344'],
                    ['name' => '514 Diamonds', 'price' => 114000, 'original_price' => 132000, 'sku' => 'ML-514'],
                    ['name' => '706 Diamonds', 'price' => 152000, 'original_price' => 176000, 'sku' => 'ML-706'],
                    ['name' => '1082 Diamonds', 'price' => 228000, 'original_price' => 264000, 'sku' => 'ML-1082'],
                    ['name' => '2195 Diamonds', 'price' => 456000, 'original_price' => 528000, 'sku' => 'ML-2195'],
                    ['name' => 'Weekly Diamond Pass', 'price' => 28000, 'original_price' => null, 'sku' => 'ML-WDP'],
                    ['name' => 'Starlight Member', 'price' => 149000, 'original_price' => null, 'sku' => 'ML-SM'],
                ]
            ],
            [
                'name' => 'Free Fire',
                'slug' => 'free-fire',
                'description' => 'Top up Diamond Free Fire termurah. Proses cepat, aman, dan terpercaya.',
                'image' => 'images/games/free-fire.png',
                'category' => 'mobile',
                'is_popular' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'products' => [
                    ['name' => '100 Diamonds', 'price' => 15000, 'original_price' => 18000, 'sku' => 'FF-100'],
                    ['name' => '310 Diamonds', 'price' => 46000, 'original_price' => 55000, 'sku' => 'FF-310'],
                    ['name' => '520 Diamonds', 'price' => 76000, 'original_price' => 92000, 'sku' => 'FF-520'],
                    ['name' => '1060 Diamonds', 'price' => 152000, 'original_price' => 184000, 'sku' => 'FF-1060'],
                    ['name' => '2180 Diamonds', 'price' => 304000, 'original_price' => 368000, 'sku' => 'FF-2180'],
                    ['name' => '5600 Diamonds', 'price' => 760000, 'original_price' => 920000, 'sku' => 'FF-5600'],
                    ['name' => 'Membership Mingguan', 'price' => 28000, 'original_price' => null, 'sku' => 'FF-MW'],
                    ['name' => 'Membership Bulanan', 'price' => 120000, 'original_price' => null, 'sku' => 'FF-MB'],
                ]
            ],
            [
                'name' => 'PUBG Mobile',
                'slug' => 'pubg-mobile',
                'description' => 'Top up UC PUBG Mobile termurah dan terpercaya. Proses instan via Ralzz Game.',
                'image' => 'images/games/pubg-mobile.png',
                'category' => 'mobile',
                'is_popular' => true,
                'is_featured' => false,
                'sort_order' => 3,
                'products' => [
                    ['name' => '60 UC', 'price' => 15000, 'original_price' => 19000, 'sku' => 'PUBG-60'],
                    ['name' => '325 UC', 'price' => 79000, 'original_price' => 99000, 'sku' => 'PUBG-325'],
                    ['name' => '660 UC', 'price' => 159000, 'original_price' => 199000, 'sku' => 'PUBG-660'],
                    ['name' => '1800 UC', 'price' => 399000, 'original_price' => 499000, 'sku' => 'PUBG-1800'],
                    ['name' => '3850 UC', 'price' => 799000, 'original_price' => 999000, 'sku' => 'PUBG-3850'],
                    ['name' => '8100 UC', 'price' => 1599000, 'original_price' => 1999000, 'sku' => 'PUBG-8100'],
                ]
            ],
            [
                'name' => 'Genshin Impact',
                'slug' => 'genshin-impact',
                'description' => 'Top up Genesis Crystal & Blessing Genshin Impact tercepat di Ralzz Game.',
                'image' => 'images/games/genshin-impact.png',
                'category' => 'mobile',
                'is_popular' => true,
                'is_featured' => false,
                'sort_order' => 4,
                'products' => [
                    ['name' => '60 Genesis Crystals', 'price' => 16000, 'original_price' => 20000, 'sku' => 'GI-60'],
                    ['name' => '300+30 Genesis Crystals', 'price' => 79000, 'original_price' => 99000, 'sku' => 'GI-330'],
                    ['name' => '980+110 Genesis Crystals', 'price' => 249000, 'original_price' => 299000, 'sku' => 'GI-1090'],
                    ['name' => '1980+260 Genesis Crystals', 'price' => 479000, 'original_price' => 599000, 'sku' => 'GI-2240'],
                    ['name' => '3280+600 Genesis Crystals', 'price' => 799000, 'original_price' => 999000, 'sku' => 'GI-3880'],
                    ['name' => '6480+1600 Genesis Crystals', 'price' => 1599000, 'original_price' => 1999000, 'sku' => 'GI-8080'],
                    ['name' => 'Blessing of Welkin Moon', 'price' => 79000, 'original_price' => null, 'sku' => 'GI-BWM'],
                    ['name' => 'Gnostic Hymn', 'price' => 159000, 'original_price' => null, 'sku' => 'GI-GH'],
                ]
            ],
            [
                'name' => 'Honor of Kings',
                'slug' => 'honor-of-kings',
                'description' => 'Top up Token Honor of Kings (HoK) termurah hanya di Ralzz Game.',
                'image' => 'images/games/honor-of-kings.png',
                'category' => 'mobile',
                'is_popular' => false,
                'is_featured' => true,
                'sort_order' => 5,
                'products' => [
                    ['name' => '85 Tokens', 'price' => 19000, 'original_price' => 23000, 'sku' => 'HOK-85'],
                    ['name' => '213 Tokens', 'price' => 47000, 'original_price' => 57000, 'sku' => 'HOK-213'],
                    ['name' => '427 Tokens', 'price' => 95000, 'original_price' => 115000, 'sku' => 'HOK-427'],
                    ['name' => '855 Tokens', 'price' => 190000, 'original_price' => 230000, 'sku' => 'HOK-855'],
                    ['name' => '1711 Tokens', 'price' => 380000, 'original_price' => 460000, 'sku' => 'HOK-1711'],
                    ['name' => '2566 Tokens', 'price' => 570000, 'original_price' => 690000, 'sku' => 'HOK-2566'],
                ]
            ],
            [
                'name' => 'Valorant',
                'slug' => 'valorant',
                'description' => 'Top up Valorant Points (VP) termurah dan tercepat di Ralzz Game.',
                'image' => 'images/games/valorant.png',
                'category' => 'pc',
                'is_popular' => true,
                'is_featured' => false,
                'sort_order' => 6,
                'products' => [
                    ['name' => '125 VP', 'price' => 15000, 'original_price' => 19000, 'sku' => 'VAL-125'],
                    ['name' => '420 VP', 'price' => 49000, 'original_price' => 59000, 'sku' => 'VAL-420'],
                    ['name' => '700 VP', 'price' => 79000, 'original_price' => 99000, 'sku' => 'VAL-700'],
                    ['name' => '1375 VP', 'price' => 149000, 'original_price' => 189000, 'sku' => 'VAL-1375'],
                    ['name' => '2400 VP', 'price' => 249000, 'original_price' => 299000, 'sku' => 'VAL-2400'],
                    ['name' => '4000 VP', 'price' => 399000, 'original_price' => 499000, 'sku' => 'VAL-4000'],
                    ['name' => '8150 VP', 'price' => 799000, 'original_price' => 999000, 'sku' => 'VAL-8150'],
                ]
            ],
            [
                'name' => 'Call of Duty Mobile',
                'slug' => 'call-of-duty-mobile',
                'description' => 'Top up CP Call of Duty Mobile termurah dan aman di Ralzz Game.',
                'image' => 'images/games/call-of-duty-mobile.png',
                'category' => 'mobile',
                'is_popular' => false,
                'is_featured' => false,
                'sort_order' => 7,
                'products' => [
                    ['name' => '80 CP', 'price' => 16000, 'original_price' => 20000, 'sku' => 'CODM-80'],
                    ['name' => '400 CP', 'price' => 79000, 'original_price' => 99000, 'sku' => 'CODM-400'],
                    ['name' => '800 CP', 'price' => 159000, 'original_price' => 199000, 'sku' => 'CODM-800'],
                    ['name' => '2000 CP', 'price' => 399000, 'original_price' => 499000, 'sku' => 'CODM-2000'],
                    ['name' => '4000 CP', 'price' => 799000, 'original_price' => 999000, 'sku' => 'CODM-4000'],
                    ['name' => '8000 CP', 'price' => 1599000, 'original_price' => 1999000, 'sku' => 'CODM-8000'],
                ]
            ],
            [
                'name' => 'Garena Undawn',
                'slug' => 'garena-undawn',
                'description' => 'Top up Lumen Garena Undawn termurah dan terpercaya di Ralzz Game.',
                'image' => 'images/games/garena-undawn.png',
                'category' => 'mobile',
                'is_popular' => false,
                'is_featured' => false,
                'sort_order' => 8,
                'products' => [
                    ['name' => '60 Lumen', 'price' => 15000, 'original_price' => 19000, 'sku' => 'GU-60'],
                    ['name' => '300 Lumen', 'price' => 75000, 'original_price' => 95000, 'sku' => 'GU-300'],
                    ['name' => '600 Lumen', 'price' => 150000, 'original_price' => 190000, 'sku' => 'GU-600'],
                    ['name' => '1800 Lumen', 'price' => 450000, 'original_price' => 570000, 'sku' => 'GU-1800'],
                    ['name' => '3000 Lumen', 'price' => 750000, 'original_price' => 950000, 'sku' => 'GU-3000'],
                ]
            ],
            [
                'name' => 'Tower of Fantasy',
                'slug' => 'tower-of-fantasy',
                'description' => 'Top up Dark Crystal Tower of Fantasy termurah di Ralzz Game.',
                'image' => 'images/games/tower-of-fantasy.png',
                'category' => 'mobile',
                'is_popular' => false,
                'is_featured' => false,
                'sort_order' => 9,
                'products' => [
                    ['name' => '120 Dark Crystals', 'price' => 16000, 'original_price' => 20000, 'sku' => 'TOF-120'],
                    ['name' => '680 Dark Crystals', 'price' => 79000, 'original_price' => 99000, 'sku' => 'TOF-680'],
                    ['name' => '1400 Dark Crystals', 'price' => 159000, 'original_price' => 199000, 'sku' => 'TOF-1400'],
                    ['name' => '3500 Dark Crystals', 'price' => 399000, 'original_price' => 499000, 'sku' => 'TOF-3500'],
                    ['name' => '7000 Dark Crystals', 'price' => 799000, 'original_price' => 999000, 'sku' => 'TOF-7000'],
                ]
            ],
            [
                'name' => 'League of Legends: Wild Rift',
                'slug' => 'lol-wild-rift',
                'description' => 'Top up Wild Cores League of Legends Wild Rift termurah di Ralzz Game.',
                'image' => 'images/games/lol-wild-rift.png',
                'category' => 'mobile',
                'is_popular' => false,
                'is_featured' => false,
                'sort_order' => 10,
                'products' => [
                    ['name' => '65 Wild Cores', 'price' => 15000, 'original_price' => 19000, 'sku' => 'WR-65'],
                    ['name' => '350 Wild Cores', 'price' => 79000, 'original_price' => 99000, 'sku' => 'WR-350'],
                    ['name' => '700 Wild Cores', 'price' => 159000, 'original_price' => 199000, 'sku' => 'WR-700'],
                    ['name' => '1400 Wild Cores', 'price' => 319000, 'original_price' => 399000, 'sku' => 'WR-1400'],
                    ['name' => '2800 Wild Cores', 'price' => 639000, 'original_price' => 799000, 'sku' => 'WR-2800'],
                ]
            ],
            [
                'name' => 'Bang Bang Infinity',
                'slug' => 'bang-bang-infinity',
                'description' => 'Top up Bang Bang Infinity termurah dan terpercaya di Ralzz Game.',
                'image' => 'images/games/bang-bang-infinity.png',
                'category' => 'mobile',
                'is_popular' => false,
                'is_featured' => false,
                'sort_order' => 11,
                'products' => [
                    ['name' => '100 Coins', 'price' => 15000, 'original_price' => 19000, 'sku' => 'BBI-100'],
                    ['name' => '500 Coins', 'price' => 75000, 'original_price' => 95000, 'sku' => 'BBI-500'],
                    ['name' => '1000 Coins', 'price' => 149000, 'original_price' => 189000, 'sku' => 'BBI-1000'],
                    ['name' => '2500 Coins', 'price' => 374000, 'original_price' => 469000, 'sku' => 'BBI-2500'],
                    ['name' => '5000 Coins', 'price' => 749000, 'original_price' => 939000, 'sku' => 'BBI-5000'],
                ]
            ],
            [
                'name' => 'LifeAfter',
                'slug' => 'lifeafter',
                'description' => 'Top up LifeAfter termurah dan aman di Ralzz Game.',
                'image' => 'images/games/lifeafter.png',
                'category' => 'mobile',
                'is_popular' => false,
                'is_featured' => false,
                'sort_order' => 12,
                'products' => [
                    ['name' => '60 Notes', 'price' => 15000, 'original_price' => 19000, 'sku' => 'LA-60'],
                    ['name' => '300 Notes', 'price' => 75000, 'original_price' => 95000, 'sku' => 'LA-300'],
                    ['name' => '600 Notes', 'price' => 150000, 'original_price' => 190000, 'sku' => 'LA-600'],
                    ['name' => '1800 Notes', 'price' => 450000, 'original_price' => 570000, 'sku' => 'LA-1800'],
                    ['name' => '3000 Notes', 'price' => 750000, 'original_price' => 950000, 'sku' => 'LA-3000'],
                ]
            ],
        ];

        foreach ($games as $gameData) {
            $products = $gameData['products'];
            unset($gameData['products']);
            $game = Game::create($gameData);
            foreach ($products as $productData) {
                $game->products()->create($productData);
            }
        }
    }
}