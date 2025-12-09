<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Room 101',
                'max_capacity' => 4,
                'description' => 'Spacious room with 4 beds, air conditioning, and study desks.',
                'is_active' => true,
            ],
            [
                'name' => 'Room 102',
                'max_capacity' => 4,
                'description' => 'Ground floor room with easy access to common areas.',
                'is_active' => true,
            ],
            [
                'name' => 'Room 201',
                'max_capacity' => 2,
                'description' => 'Quiet room on the second floor, perfect for studying.',
                'is_active' => true,
            ],
            [
                'name' => 'Room 202',
                'max_capacity' => 2,
                'description' => 'Cozy room with private bathroom facilities.',
                'is_active' => true,
            ],
            [
                'name' => 'Room 301',
                'max_capacity' => 6,
                'description' => 'Large room suitable for groups, with balcony access.',
                'is_active' => true,
            ],
            [
                'name' => 'Room 302',
                'max_capacity' => 3,
                'description' => 'Mid-sized room with good natural lighting.',
                'is_active' => true,
            ],
            [
                'name' => 'Room A-Block',
                'max_capacity' => 5,
                'description' => 'Newly renovated room in A-Block building.',
                'is_active' => true,
            ],
            [
                'name' => 'Room B-Block',
                'max_capacity' => 4,
                'description' => 'Standard room in B-Block with modern amenities.',
                'is_active' => false, // Inactive room for testing
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}