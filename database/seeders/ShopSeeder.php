<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Shop;
use App\Models\ShopPhoto;
use App\Models\Vendor;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $vendors = Vendor::all();

        $shops = [
            [
                'vendor_index'  => 0,
                'category_name' => 'Vêtements',
                'name'          => 'Boutique Hassan',
                'description'   => 'Djellabas, caftans et vêtements traditionnels marocains pour hommes et femmes.',
                'phone'         => '0661234567',
                'stall_number'  => 'A-12',
            ],
            [
                'vendor_index'  => 1,
                'category_name' => 'Épices & Herbes',
                'name'          => 'Épicerie Fatima',
                'description'   => 'Plus de 50 variétés d\'épices, ras el hanout maison et herbes médicinales.',
                'phone'         => '0662345678',
                'stall_number'  => 'B-05',
            ],
            [
                'vendor_index'  => 2,
                'category_name' => 'Bijoux',
                'name'          => 'Bijoux Alaoui',
                'description'   => 'Bijoux en argent artisanaux, bracelets berbères et parures de mariage.',
                'phone'         => '0663456789',
                'stall_number'  => 'C-08',
            ],
            [
                'vendor_index'  => 3,
                'category_name' => 'Alimentation',
                'name'          => 'Saveurs du Terroir',
                'description'   => 'Huile d\'argan, miel de montagne, olives marinées et conserves artisanales.',
                'phone'         => '0664567890',
                'stall_number'  => 'D-03',
            ],
            [
                'vendor_index'  => 0,
                'category_name' => 'Artisanat',
                'name'          => 'Artisanat Hassan',
                'description'   => 'Babouches en cuir, sacs en raphia et accessoires de mode faits main.',
                'phone'         => '0661234567',
                'stall_number'  => 'A-13',
            ],
        ];

        foreach ($shops as $data) {
            $category = Category::where('name', $data['category_name'])->first();
            $vendor   = $vendors[$data['vendor_index']];

            $shop = Shop::create([
                'vendor_id'    => $vendor->id,
                'category_id'  => $category->id,
                'name'         => $data['name'],
                'description'  => $data['description'],
                'phone'        => $data['phone'],
                'stall_number' => $data['stall_number'],
                'status'       => 'active',
            ]);

            // Placeholder cover photo (uses a public placeholder service)
            ShopPhoto::create([
                'shop_id'  => $shop->id,
                'path'     => 'photos/placeholder-' . $shop->id . '.jpg',
                'is_cover' => true,
            ]);
        }
    }
}
