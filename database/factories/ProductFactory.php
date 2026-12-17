<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'BY Phone '.fake()->words(3, true);
        $price = fake()->numberBetween(15, 250) * 100000;

        return [
            'category_id' => Category::factory(),
            'name' => ucwords($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->paragraph(2),
            'price' => $price,
            'original_price' => null,
            'stock' => fake()->numberBetween(2, 30),
            'image' => null,
            'specs' => [
                'Chip' => 'Apple Silicon',
                'Garansi' => 'Resmi Indonesia 1 Tahun',
                'Warna' => 'Space Black',
            ],
            'is_active' => true,
        ];
    }
}
