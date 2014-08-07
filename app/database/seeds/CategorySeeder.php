<?php

class CategorySeeder extends Seeder {

    public function run()
    {
        $date = date('Y-m-d H:i:s');

        $models = [
            [
                'name' => 'Travel',
            ],
            [
                'name' => 'St. John',
            ],
            [
                'name' => 'Island Life',
            ],
            [
                'name' => 'Hiking',
            ],
            [
                'name' => 'Food & Drink',
            ],
            [
                'name' => 'Family',
            ],
            [
                'name' => 'Culture',
            ],
            [
                'name' => 'Activities',
            ],
        ];

        foreach ($models as &$m) {
            $m['created_at'] = $date;
            $m['updated_at'] = $date;
        }

        DB::table('categories')->insert($models);
;   }
}
