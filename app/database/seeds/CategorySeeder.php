<?php

class CategorySeeder extends Seeder {

    public function run()
    {
        DB::table('categories')->truncate();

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

        foreach ($models as $data) {
            $m = new Category($data);
            $m->save();
        }

;   }
}
