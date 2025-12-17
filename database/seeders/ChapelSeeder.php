<?php

namespace Database\Seeders;

use App\Models\Chapel;
use App\Models\Zone;
use Illuminate\Database\Seeder;

class ChapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get zones
        $zone1 = Zone::where('zone_number', 1)->first();
        $zone2 = Zone::where('zone_number', 2)->first();
        $zone3 = Zone::where('zone_number', 3)->first();
        $zone4 = Zone::where('zone_number', 4)->first();
        $zone5 = Zone::where('zone_number', 5)->first();
        $zone6 = Zone::where('zone_number', 6)->first();

        // Sample chapels for each zone
        $chapels = [
            // Zone 1
            ['name' => 'Sta. Cruz', 'zone_id' => $zone1->id],
            ['name' => 'San Isidro Labrador', 'zone_id' => $zone1->id],
            ['name' => 'San Roque', 'zone_id' => $zone1->id],
            ['name' => 'San Isidro Labrador (MdB)', 'zone_id' => $zone1->id],
            ['name' => 'Sr. Santo Niño', 'zone_id' => $zone1->id],
            ['name' => 'San Vicente Ferrer', 'zone_id' => $zone1->id],

            ['name' => 'Saint Christopher Parish', 'zone_id' => $zone2->id],

            // Zone 3
            ['name' => 'San Vicente Ferrer', 'zone_id' => $zone3->id],
            ['name' => 'San Isidro Labrador', 'zone_id' => $zone3->id],
            ['name' => 'San Isidro Labrador (MJS)', 'zone_id' => $zone3->id],
            ['name' => 'San Lorenzo Ruiz De Manila', 'zone_id' => $zone3->id],
            ['name' => 'IKP', 'zone_id' => $zone3->id],

            // // Zone 3
            // ['name' => '', 'zone_id' => $zone3->id],
            // ['name' => 'St. Paul Parish', 'zone_id' => $zone3->id],

            // Zone 4
            ['name' => 'Birhen Sa Guadalupe', 'zone_id' => $zone4->id],
            ['name' => 'San Roque', 'zone_id' => $zone4->id],
            ['name' => 'IKP', 'zone_id' => $zone4->id],
            ['name' => 'San Roque (Montvrd.)', 'zone_id' => $zone4->id],
            ['name' => 'San Roque (Mabuhay)', 'zone_id' => $zone4->id],
            ['name' => 'San Miguel Arkanghel', 'zone_id' => $zone4->id],

            // Zone 5
            ['name' => 'Birhen sa Fatima', 'zone_id' => $zone5->id],
            ['name' => 'San Antonio de Padua', 'zone_id' => $zone5->id],
            ['name' => 'Birhen sa Milagrosa', 'zone_id' => $zone5->id],
            ['name' => 'Sr. Santo Niño', 'zone_id' => $zone5->id],
            ['name' => 'Our Lady of Assumption', 'zone_id' => $zone5->id],
            ['name' => 'San Lorenzo Ruiz de Manila', 'zone_id' => $zone5->id],
            ['name' => 'Sacred Heart', 'zone_id' => $zone5->id],

            // Zone 6
            ['name' => 'St. Francis of Assisi', 'zone_id' => $zone6->id],
            ['name' => 'St. Anthony Parish', 'zone_id' => $zone6->id],
        ];

        foreach ($chapels as $chapel) {
            Chapel::create($chapel);
        }
    }
}
