<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $building = Building::firstOrCreate(
            ['code' => 'BLD-A'],
            ['name' => 'Building A', 'address' => '123 Main Street', 'total_floors' => 3, 'is_active' => true]
        );

        $types = RoomType::all()->keyBy('name');

        $rooms = [
            ['room_number' => '101', 'floor' => 1, 'room_type_id' => $types['Standard Single']->id, 'price_per_month' => 150, 'status' => 'available'],
            ['room_number' => '102', 'floor' => 1, 'room_type_id' => $types['Standard Single']->id, 'price_per_month' => 150, 'status' => 'occupied'],
            ['room_number' => '103', 'floor' => 1, 'room_type_id' => $types['Standard Double']->id, 'price_per_month' => 250, 'status' => 'available'],
            ['room_number' => '104', 'floor' => 1, 'room_type_id' => $types['Studio']->id, 'price_per_month' => 200, 'status' => 'available'],
            ['room_number' => '201', 'floor' => 2, 'room_type_id' => $types['Standard Single']->id, 'price_per_month' => 160, 'status' => 'occupied'],
            ['room_number' => '202', 'floor' => 2, 'room_type_id' => $types['Standard Double']->id, 'price_per_month' => 260, 'status' => 'available'],
            ['room_number' => '203', 'floor' => 2, 'room_type_id' => $types['Deluxe Suite']->id, 'price_per_month' => 450, 'status' => 'available'],
            ['room_number' => '204', 'floor' => 2, 'room_type_id' => $types['Studio']->id, 'price_per_month' => 210, 'status' => 'maintenance'],
            ['room_number' => '301', 'floor' => 3, 'room_type_id' => $types['Deluxe Suite']->id, 'price_per_month' => 480, 'status' => 'available'],
            ['room_number' => '302', 'floor' => 3, 'room_type_id' => $types['Standard Double']->id, 'price_per_month' => 260, 'status' => 'occupied'],
        ];

        foreach ($rooms as $room) {
            Room::create(array_merge($room, ['building_id' => $building->id]));
        }
    }
}
