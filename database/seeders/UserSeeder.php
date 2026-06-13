<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $sellers = [
            [
                'name'     => 'John Designer',
                'email'    => 'john@marketplace.com',
                'password' => Hash::make('password'),
                'role'     => 'seller',
                'balance'  => 2500000,
            ],
            [
                'name'     => 'Rina Creative',
                'email'    => 'rina@marketplace.com',
                'password' => Hash::make('password'),
                'role'     => 'seller',
                'balance'  => 1800000,
            ],
            [
                'name'     => 'Budi Developer',
                'email'    => 'budi@marketplace.com',
                'password' => Hash::make('password'),
                'role'     => 'seller',
                'balance'  => 3200000,
            ],
        ];

        $buyers = [
            [
                'name'     => 'Siti Buyer',
                'email'    => 'siti@example.com',
                'password' => Hash::make('password'),
                'role'     => 'buyer',
                'balance'  => 500000,
            ],
            [
                'name'     => 'Ahmad Customer',
                'email'    => 'ahmad@example.com',
                'password' => Hash::make('password'),
                'role'     => 'buyer',
                'balance'  => 750000,
            ],
            [
                'name'     => 'Dewi Shopper',
                'email'    => 'dewi@example.com',
                'password' => Hash::make('password'),
                'role'     => 'buyer',
                'balance'  => 300000,
            ],
            [
                'name'     => 'Rafi Pembeli',
                'email'    => 'rafi@example.com',
                'password' => Hash::make('password'),
                'role'     => 'buyer',
                'balance'  => 1200000,
            ],
        ];

        foreach ([...$sellers, ...$buyers] as $user) {
            User::create($user);
        }
    }
}
