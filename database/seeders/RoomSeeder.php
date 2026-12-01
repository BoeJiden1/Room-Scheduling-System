<?php

namespace Database\Seeders;

use App\Enums\RoomType;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Production-safe: Uses updateOrCreate to prevent duplicates.
     */
    public function run(): void
    {
        $ccictBuilding = Building::where('code', 'CCICT')->first();

        if (!$ccictBuilding) {
            $this->command->warn('CCICT building not found. Skipping room seeding.');
            return;
        }

        $rooms = [
            // 1st Floor
            [
                'name' => 'IT101',
                'description' => 'Classroom 1',
                'capacity' => 40,
                'type' => RoomType::CLASSROOM,
                'floor' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'IT102',
                'description' => 'Classroom 2',
                'capacity' => 40,
                'type' => RoomType::CLASSROOM,
                'floor' => 1,
                'resource_tags' => ['projector', 'whiteboard', 'air_conditioning'],
                'is_active' => true,
            ],
            // 2nd Floor
            [
                'name' => 'IT201',
                'description' => 'Classroom 3',
                'capacity' => 50,
                'type' => RoomType::CLASSROOM,
                'floor' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'IT202',
                'description' => 'Classroom 4',
                'capacity' => 50,
                'type' => RoomType::CLASSROOM,
                'floor' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'IT203',
                'description' => 'Classroom 5',
                'capacity' => 35,
                'type' => RoomType::CLASSROOM,
                'floor' => 2,
                'is_active' => true,
            ],
            // 3rd Floor
            [
                'name' => 'IT301',
                'description' => 'Classroom 6',
                'capacity' => 45,
                'type' => RoomType::CLASSROOM,
                'floor' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'IT302',
                'description' => 'Classroom 7',
                'capacity' => 40,
                'type' => RoomType::CLASSROOM,
                'floor' => 3,
                'is_active' => true,
            ],
            // 4th Floor
            [
                'name' => 'IT401',
                'description' => 'Classroom 8',
                'capacity' => 40,
                'type' => RoomType::CLASSROOM,
                'floor' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'IT402',
                'description' => 'Classroom 9',
                'capacity' => 50,
                'type' => RoomType::CLASSROOM,
                'floor' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'IT403',
                'description' => 'Classroom 10',
                'capacity' => 25,
                'type' => RoomType::CLASSROOM,
                'floor' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                [
                    'building_id' => $ccictBuilding->id,
                    'name' => $room['name'],
                ],
                [
                    'building_id' => $ccictBuilding->id,
                    ...$room,
                ]
            );
        }

        $this->command->info('Rooms seeded: ' . count($rooms));
    }
}
