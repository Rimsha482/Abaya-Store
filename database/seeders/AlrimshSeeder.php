<?php

namespace Database\Seeders;

use App\Models\Abaya;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AlrimshSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@alrimsh.com'],
            [
                'name' => 'Alrimsh Admin',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
                'phone' => '+92 300 0000000',
                'city' => 'Multan',
                'address' => 'Shop #14, Ground Floor, Gulgasht Boutique Plaza, Bosan Road, Multan',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@alrimsh.com'],
            [
                'name' => 'Rimsha Razzaq',
                'password' => Hash::make('Customer@123'),
                'role' => 'customer',
                'phone' => '0300-0000000',
                'city' => 'Multan',
                'address' => 'Mujahid Abad, District Multan',
            ]
        );

        Abaya::orderBy('id')->take(4)->get()->each(function (Abaya $abaya, int $idx) {
            if (!$abaya->sale_price) {
                $discountRate = match ($idx) {
                    0 => 0.80, // 20% off
                    1 => 0.75, // 25% off
                    2 => 0.85, // 15% off
                    default => 0.70, // 30% off
                };

                $abaya->update([
                    'sale_price' => round((float) $abaya->price * $discountRate),
                    'is_featured' => true,
                    'badge' => $idx === 0 ? 'Best Seller' : 'Flash Sale',
                ]);
            }
        });
    }
}
