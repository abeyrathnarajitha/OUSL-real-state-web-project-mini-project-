<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SamplePropertySeeder extends Seeder
{
    /**
     * Seed development-only demonstration users and 12 Sri Lankan property listings.
     */
    public function run(): void
    {
        // Demo users for local development and viva demonstration
        $nimal = User::firstOrCreate(
            ['email' => 'nimal@demo.myproperty.lk'],
            [
                'name' => 'Nimal Perera',
                'password' => Hash::make('DemoPass@2026'),
            ]
        );

        $sanduni = User::firstOrCreate(
            ['email' => 'sanduni@demo.myproperty.lk'],
            [
                'name' => 'Sanduni Silva',
                'password' => Hash::make('DemoPass@2026'),
            ]
        );

        $kasun = User::firstOrCreate(
            ['email' => 'kasun@demo.myproperty.lk'],
            [
                'name' => 'Kasun Jayawardena',
                'password' => Hash::make('DemoPass@2026'),
            ]
        );

        $listings = [
            [
                'user_id' => $nimal->id,
                'title' => 'Modern 3-Bedroom Family House in Nupe, Matara',
                'property_image' => 'images/samples/house-1.svg',
                'description' => 'Well-maintained single-storey house on 12 perches with 3 spacious bedrooms, 2 bathrooms, tiled living room, fitted pantry, boundary wall, and parking for 2 vehicles. Walking distance to Matara town and schools.',
                'location' => 'Nupe, Matara',
                'price' => 24500000.00,
                'contact_number' => '077-4123890',
            ],
            [
                'user_id' => $nimal->id,
                'title' => '15 Perch Clear-Deed Residential Land in Akuressa',
                'property_image' => 'images/samples/land-1.svg',
                'description' => 'Flat rectangular residential land plot located 800m from Akuressa town. Pipe-borne water, three-phase electricity, and 20ft wide access road available. Ideal for building a family home.',
                'location' => 'Akuressa, Matara',
                'price' => 6750000.00,
                'contact_number' => '077-4123890',
            ],
            [
                'user_id' => $sanduni->id,
                'title' => 'Two-Storey Architect-Designed House near Galle Fort',
                'property_image' => 'images/samples/house-2.svg',
                'description' => 'Spacious 4-bedroom two-storey house with rooftop terrace, solar hot water, modern kitchen, and landscaped garden. Only 10 minutes to Galle Fort and Karapitiya Teaching Hospital.',
                'location' => 'Wakwella Road, Galle',
                'price' => 38000000.00,
                'contact_number' => '071-8854210',
            ],
            [
                'user_id' => $sanduni->id,
                'title' => 'Coastal Garden Villa 400m from Weligama Beach',
                'property_image' => 'images/samples/house-3.svg',
                'description' => 'Charming 3-bedroom villa with tropical garden and veranda, suitable for both residential living and tourist boutique accommodation. Quiet neighborhood with easy access to the Southern Expressway.',
                'location' => 'Pelena, Weligama',
                'price' => 42000000.00,
                'contact_number' => '071-8854210',
            ],
            [
                'user_id' => $kasun->id,
                'title' => '2-Bedroom City View Apartment in Colombo 05',
                'property_image' => 'images/samples/apartment-1.svg',
                'description' => 'Modern 1,150 sq.ft apartment on the 7th floor featuring 2 air-conditioned bedrooms, 2 bathrooms, balcony, backup generator, 24-hour security, swimming pool, and covered parking slot.',
                'location' => 'Havelock Road, Colombo 05',
                'price' => 46500000.00,
                'contact_number' => '076-9032145',
            ],
            [
                'user_id' => $kasun->id,
                'title' => 'Luxury 3-Bedroom Condominium Unit in Kollupitiya',
                'property_image' => 'images/samples/apartment-2.svg',
                'description' => 'High-floor luxury apartment with sea view, fully fitted European pantry, maid quarters, gym access, and rooftop lounge. Close to international schools, banks, and supermarkets.',
                'location' => 'Colombo 03',
                'price' => 78000000.00,
                'contact_number' => '076-9032145',
            ],
            [
                'user_id' => $nimal->id,
                'title' => 'Commercial 2-Storey Building in Matara Town',
                'property_image' => 'images/samples/commercial-1.svg',
                'description' => 'Prime commercial property facing Anagarika Dharmapala Mawatha with 2,800 sq.ft floor area across two levels. Suitable for a bank branch, showroom, pharmacy, or office space.',
                'location' => 'Matara Town',
                'price' => 65000000.00,
                'contact_number' => '077-4123890',
            ],
            [
                'user_id' => $sanduni->id,
                'title' => 'Main Road Commercial Shop Space in Galle',
                'property_image' => 'images/samples/commercial-2.svg',
                'description' => 'Ground-floor commercial space with high foot traffic and glass frontage on Matara Road, Galle. Includes storage room, washroom, and customer parking in front.',
                'location' => 'Matara Road, Galle',
                'price' => 29500000.00,
                'contact_number' => '071-8854210',
            ],
            [
                'user_id' => $kasun->id,
                'title' => '20 Perch Scenic Hilltop Land in Peradeniya, Kandy',
                'property_image' => 'images/samples/land-2.svg',
                'description' => 'Peaceful elevated land with panoramic mountain views located 3 km from University of Peradeniya. Clear freehold deeds, calm residential neighborhood, and cool climate year-round.',
                'location' => 'Peradeniya, Kandy',
                'price' => 14000000.00,
                'contact_number' => '076-9032145',
            ],
            [
                'user_id' => $kasun->id,
                'title' => 'Cozy 3-Bedroom Bungalow in Katugastota, Kandy',
                'property_image' => 'images/samples/house-4.svg',
                'description' => 'Well-kept 3-bedroom bungalow on 14 perches with spacious verandah, timber ceilings, and fruit trees. Convenient access to Kandy city center and leading schools.',
                'location' => 'Katugastota, Kandy',
                'price' => 27500000.00,
                'contact_number' => '076-9032145',
            ],
            [
                'user_id' => $nimal->id,
                'title' => '10 Perch Residential Plot near Rahula College, Matara',
                'property_image' => 'images/samples/land-1.svg',
                'description' => 'Highly sought-after residential plot inside the school zone of Rahula and Sujatha Vidyalaya. Level ground with boundary wall on two sides and clean Sinnakkara deed.',
                'location' => 'Pamburana, Matara',
                'price' => 12500000.00,
                'contact_number' => '077-4123890',
            ],
            [
                'user_id' => $sanduni->id,
                'title' => 'Newly Built 3-Bedroom House in Weligama Town',
                'property_image' => 'images/samples/house-1.svg',
                'description' => 'Brand new modern house with open-plan living and dining area, roller gate, CCTV wiring, and overhead water tank. Ready for immediate occupation.',
                'location' => 'Weligama, Matara',
                'price' => 21000000.00,
                'contact_number' => '071-8854210',
            ],
        ];

        foreach ($listings as $item) {
            Property::firstOrCreate(
                ['title' => $item['title'], 'user_id' => $item['user_id']],
                $item
            );
        }
    }
}
