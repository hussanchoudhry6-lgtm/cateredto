<?php

class PageSeeder extends Seeder
{
    public function run()
    {
        DB::table('pages')->truncate();

        $models = [
            [
                'name' => 'About St. John',
                'content' => file_get_contents(app_path('database/data/about_st_john.html')),
            ],
            [
                'name' => 'Reservation Policy',
                'content' => file_get_contents(app_path('database/data/reservation_policy.html')),
            ],
            [
                'name' => 'Villa Amenities',
                'content' => file_get_contents(app_path('database/data/villa_amenities.html')),
            ],
        ];

        foreach ($models as $data) {
            $m = new Page($data);
            $m->save();
        }
    }
}
