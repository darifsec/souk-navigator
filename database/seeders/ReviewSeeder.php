<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $visitors = User::where('role', 'visitor')->get();
        $shops    = Shop::all();

        $comments = [
            5 => [
                'Excellent vendeur, produits de très bonne qualité !',
                'Je recommande vivement cette boutique.',
                'Service impeccable, prix honnêtes.',
            ],
            4 => [
                'Très bien, je reviendrai.',
                'Bons produits, bon accueil.',
            ],
            3 => [
                'Correct, sans plus.',
                'Produits moyens mais prix raisonnables.',
            ],
        ];

        foreach ($shops as $shop) {
            foreach ($visitors as $visitor) {
                $rating = array_rand([5 => 5, 4 => 4, 3 => 3]);
                $commentList = $comments[$rating];

                Review::create([
                    'user_id' => $visitor->id,
                    'shop_id' => $shop->id,
                    'rating'  => $rating,
                    'comment' => $commentList[array_rand($commentList)],
                ]);
            }
        }
    }
}
