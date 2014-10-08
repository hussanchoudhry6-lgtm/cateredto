<?php

class PageSeeder extends Seeder
{
    public function run()
    {
        DB::table('pages')->truncate();

        $models = [
            [
                'name' => 'About St. John',
                'show_header' => true,
                'content' => file_get_contents(app_path('database/data/about_st_john.html')),
            ],
            [
                'name' => 'Reservation Policy',
                'show_header' => true,
                'content' => file_get_contents(app_path('database/data/reservation_policy.html')),
            ],
            [
                'name' => 'Cookie Policy',
                'show_footer' => true,
                'content' => file_get_contents(app_path('database/data/cookie_policy.html')),
            ],
        ];

        foreach ($models as $data) {
            $m = new Page($data);
            $m->save();
        }
    }
}
