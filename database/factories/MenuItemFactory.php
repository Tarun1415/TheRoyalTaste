<?php

namespace Database\Factories;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 99, 699),
            'category' => fake()->randomElement(['Starters', 'Mains', 'Biryani & Rice', 'Breads', 'Beverages', 'Desserts']),
            'image_url' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=800&q=80',
            'is_veg' => fake()->boolean(60),
            'is_available' => true,
        ];
    }
}
