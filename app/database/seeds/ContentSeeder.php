<?php

class ContentSeeder extends Seeder
{
    public function run()
    {
        DB::table('contents')->truncate();

        $models = [
            [
                'name' => 'Terms and Conditions',
                'value' => file_get_contents(app_path('database/data/terms_and_conds.html')),
            ],
            [
                'name' => 'Rates Info',
                'value' => file_get_contents(app_path('database/data/rates_info.html')),
            ],
        ];

        foreach ($models as $data) {
            $m = new Content($data);
            $m->save();
        }
    }
}
