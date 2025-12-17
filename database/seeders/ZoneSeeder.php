<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $zones = [
            ['zone_number' => 1, 'name' => 'Zone 1'],
            ['zone_number' => 2, 'name' => 'Zone 2'],
            ['zone_number' => 3, 'name' => 'Zone 3'],
            ['zone_number' => 4, 'name' => 'Zone 4'],
            ['zone_number' => 5, 'name' => 'Zone 5'],
            ['zone_number' => 6, 'name' => 'Zone 6'],
        ];

        foreach ($zones as $zone) {
            Zone::create($zone);
        }
    }
}
