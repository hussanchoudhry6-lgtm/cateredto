<?php

class StandardAmenitySeeder extends Seeder
{
    public function run()
    {
        DB::table('standard_amenities')->truncate();

        $models = [
            [
                'name' => 'Internet access',
            ],
            [
                'name' => 'Cable television',
            ],
            [
                'name' => 'Gas grill',
            ],
            [
                'name' => 'Bed linen and bath towels',
            ],
            [
                'name' => 'Beach towels',
            ],
            [
                'name' => 'Beach chairs',
            ],
            [
                'name' => 'Beach coolers',
            ],
            [
                'name' => 'Beach bags',
            ],
            [
                'name' => 'Safes for valuables',
            ],
            [
                'name' => 'Hairdryers',
            ],
        ];

        foreach ($models as $data) {
            $m = new StandardAmenity($data);
            $m->save();
        }
    }
}
