<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Alimentation',
            'Vêtements',
            'Électronique',
            'Artisanat',
            'Épices & Herbes',
            'Maison & Déco',
            'Jouets',
            'Bijoux',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        }
    }
}
