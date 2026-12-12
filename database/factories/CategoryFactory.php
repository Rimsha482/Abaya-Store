<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Casual Abayas',
            'Party Wear Abayas',
            'Emirati Open Abayas',
            'Dubai Style Abayas',
            'Kaftan Abayas',
            'Bridal & Luxury Abayas',
            'Winter Velvet Abayas',
            'Hijabs & Scarves',
            'Daily Wear Nida',
            'Butterfly Abayas',
            'Pleated Abayas',
            'Kids Abayas',
            'Prayer Sets',
            'Burqas & Niqabs',
            'Modest Maxis'
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}