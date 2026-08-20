<?php

namespace Database\Seeders;

use App\Models\Amenity;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = [
            [
                'name' => 'Football Ground',
                'description' => 'Full-size grass sports field for football and cricket.',
                'availability' => true,
            ],
            [
                'name' => 'Game Area & Indoor Sports',
                'description' => 'Table tennis, pool tables, and foosball area.',
                'availability' => true,
            ],
            [
                'name' => 'Swimming Pool',
                'description' => 'Outdoor Olympic swimming pool available for residents.',
                'availability' => true,
            ],
            [
                'name' => 'Tennis Court',
                'description' => 'Outdoor floodlit synthetic tennis court.',
                'availability' => true,
            ],
            [
                'name' => 'Clubhouse',
                'description' => 'Main community clubhouse for events and gatherings.',
                'availability' => true,
            ],
            [
                'name' => 'Party Hall',
                'description' => 'Air-conditioned banquet hall for celebrations and meetings.',
                'availability' => true,
            ],
            [
                'name' => 'Gym & Fitness Center',
                'description' => 'Fully equipped gym and cardio training facility.',
                'availability' => true,
            ],
        ];

        foreach ($amenities as $amenity) {
            Amenity::firstOrCreate(
                ['name' => $amenity['name']],
                $amenity
            );
        }
    }
}
