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


        $s = new Special([
            'title' => 'Advance Holiday Specials',
            'description' => 'Save 10% off Christmas & New Years rates. Available for stays of 7 nights or more from December 20th - January 1st 2015. Must be booked by August 1st 2015.',
            'main_image' => '',
            'all_properties' => 1,
            'coupon' => 'Holiday2016',
            'type' => 'percent',
            'amount' => 10,
            'book_from' => '2014-12-20',
            'book_thru' => '2015-08-01',
            'arrival_from' => '2015-12-20',
            'arrival_thru' => '2016-01-01',
            'min_nights' => 7,
            'max_nights' => 89,
        ]);

        $s->save();
    }
}
