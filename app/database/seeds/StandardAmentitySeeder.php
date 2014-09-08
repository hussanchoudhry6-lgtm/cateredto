<?php

class StandardAmenitySeeder extends Seeder
{
    public function run()
    {
        DB::table('standard_amenities')->truncate();

        $models = [
            [
                'name' => 'Fully equipped kitchens including microwave',
            ],
            [
                'name' => 'All linens and towels, bathroom amenities',
            ],
            [
                'name' => 'Bedroom safes',
            ],
            [
                'name' => 'Gas barbecue grill',
            ],
            [
                'name' => 'TVs, DVD and VCR with cable or satellite',
            ],
            [
                'name' => 'Stereo, & CD players (most are iPod ready)',
            ],
            [
                'name' => 'Beach Towels',
            ],
            [
                'name' => 'Beach chairs for every Guest',
            ],
            [
                'name' => 'Coolers (large and small)',
            ],
            [
                'name' => 'Beach Bags',
            ],
            [
                'name' => 'Internet Access',
            ],
        ];

        foreach ($models as $data) {
            $m = new StandardAmenity($data);
            $m->save();
        }
    }
}
