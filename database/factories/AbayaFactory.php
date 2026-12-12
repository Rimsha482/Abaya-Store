<?php

namespace Database\Factories;

use App\Models\Abaya;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Abaya>
 */
class AbayaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    $title = fake()->randomElement([
        'Royal Black Nida Abaya', 
        'Emirati Butterfly Abaya', 
        'Beige Pleated Open Abaya', 
        'Velvet Winter Kaftan Abaya'
    ]) . ' ' . fake()->numberBetween(100, 999);

    return [
        'category_id' => \App\Models\Category::factory(),
        'title' => $title,
        'slug' => \Illuminate\Support\Str::slug($title),
        'description' => 'Premium quality modest abaya with matching hijab.',
        'price' => fake()->numberBetween(3500, 12000),
        'fabric' => fake()->randomElement(['Korean Nida', 'Zoom Fabric', 'Ceylon', 'Chiffon']),
        'sizes' => '52, 54, 56, 58',
        'color' => fake()->randomElement(['Black', 'Beige', 'Navy Blue', 'Maroon']),
        'stock' => fake()->numberBetween(5, 30),
    ];
}
}
