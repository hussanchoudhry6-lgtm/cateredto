<?php

class SpecialSeeder extends Seeder
{
    public function run()
    {
        DB::table('specials')->truncate();
        DB::table('property_special')->truncate();


        $s = new Special([
            'title' => 'Last Minute Deals',
            'description' => 'Last minute deal. Book to arrive within the next month for 10% off!',
            'main_image' => '',
            'all_properties' => 0,
            'coupon' => 'LastMinute',
            'type' => 'percent',
            'amount' => 20,
            'book_from' => NULL,
            'book_thru' => NULL,
            'arrival_from' => NULL,
            'arrival_thru' => NULL,
            'min_nights' => 5,
            'max_nights' => 89,
        ]);

        $s->save();
        Artisan::call('lastmin:refresh');
    }
}
