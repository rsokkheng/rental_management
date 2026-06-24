<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Standard Single',
                'description' => 'A comfortable single room with basic amenities.',
                'base_price' => 150.00,
                'capacity' => 1,
                'amenities' => ['wifi', 'air_conditioning', 'private_bathroom'],
            ],
            [
                'name' => 'Standard Double',
                'description' => 'A spacious double room suitable for couples.',
                'base_price' => 250.00,
                'capacity' => 2,
                'amenities' => ['wifi', 'air_conditioning', 'private_bathroom', 'tv'],
            ],
            [
                'name' => 'Deluxe Suite',
                'description' => 'A premium suite with all amenities and extra space.',
                'base_price' => 450.00,
                'capacity' => 2,
                'amenities' => ['wifi', 'air_conditioning', 'private_bathroom', 'tv', 'kitchen', 'balcony'],
            ],
            [
                'name' => 'Studio',
                'description' => 'An open-plan studio with combined living and sleeping area.',
                'base_price' => 200.00,
                'capacity' => 1,
                'amenities' => ['wifi', 'air_conditioning', 'private_bathroom', 'kitchenette'],
            ],
        ];

        foreach ($types as $type) {
            RoomType::create($type);
        }
    }
}
