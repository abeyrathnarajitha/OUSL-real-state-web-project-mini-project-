<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Property>
 */
class PropertyFactory extends Factory
{
    public function definition(): array
    {
        $locations = [
            'Nupe, Matara',
            'Akuressa Town, Matara',
            'Fort Road, Galle',
            'Pelena, Weligama',
            'Havelock Road, Colombo 05',
            'Peradeniya Road, Kandy',
        ];

        $sampleImages = [
            'images/samples/house-1.svg',
            'images/samples/house-2.svg',
            'images/samples/house-3.svg',
            'images/samples/apartment-1.svg',
            'images/samples/land-1.svg',
            'images/samples/commercial-1.svg',
        ];

        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(5),
            'property_image' => fake()->randomElement($sampleImages),
            'description' => fake()->paragraphs(2, true),
            'location' => fake()->randomElement($locations),
            'price' => fake()->numberBetween(4500000, 65000000),
            'contact_number' => '07' . fake()->numberBetween(0, 8) . '-' . fake()->numerify('#######'),
        ];
    }
}
