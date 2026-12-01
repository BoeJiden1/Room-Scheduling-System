<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Production-safe: Uses updateOrCreate to prevent duplicates.
     */
    public function run(): void
    {
        $buildings = [
            [
                'name' => 'CCICT Building',
                'code' => 'CCICT',
                'description' => 'College of Computing, Information and Communications Technology',
                'floors' => 4,
            ],
        ];

        foreach ($buildings as $building) {
            Building::updateOrCreate(
                ['code' => $building['code']],
                $building
            );
        }

        $this->command->info('Buildings seeded: ' . count($buildings));
    }
}
