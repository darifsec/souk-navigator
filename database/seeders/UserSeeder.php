<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────────────────
        User::create([
            'name'     => 'Admin Souk',
            'email'    => 'admin@souk.ma',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── Vendors ────────────────────────────────────────────────────────────
        $vendorUsers = [
            ['name' => 'Hassan Benali',   'email' => 'hassan@souk.ma',   'phone' => '0661234567', 'bio' => 'Vendeur de vêtements depuis 15 ans.'],
            ['name' => 'Fatima Zahra',    'email' => 'fatima@souk.ma',    'phone' => '0662345678', 'bio' => 'Spécialiste en épices et herbes aromatiques.'],
            ['name' => 'Youssef Alaoui',  'email' => 'youssef@souk.ma',  'phone' => '0663456789', 'bio' => 'Artisan bijoutier de père en fils.'],
            ['name' => 'Khadija Moussaoui', 'email' => 'khadija@souk.ma', 'phone' => '0664567890', 'bio' => 'Produits alimentaires frais du terroir.'],
        ];

        foreach ($vendorUsers as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password'),
                'role'     => 'vendor',
            ]);

            Vendor::create([
                'user_id' => $user->id,
                'phone'   => $data['phone'],
                'bio'     => $data['bio'],
            ]);
        }

        // ── Visitors ───────────────────────────────────────────────────────────
        $visitors = [
            ['name' => 'Mohamed Tazi',   'email' => 'mohamed@example.com'],
            ['name' => 'Amina Berrada',  'email' => 'amina@example.com'],
            ['name' => 'Karim Lachgar',  'email' => 'karim@example.com'],
        ];

        foreach ($visitors as $data) {
            User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password'),
                'role'     => 'visitor',
            ]);
        }
    }
}
