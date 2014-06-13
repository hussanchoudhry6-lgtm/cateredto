<?php

class PropertySeeder extends Seeder
{
    public function run()
    {
        DB::table('properties')->truncate();
        DB::table('amenities')->truncate();
        DB::table('min_nights_info')->truncate();
        DB::table('non_avail_dates')->truncate();
        DB::table('pictures')->truncate();
        DB::table('property_attributes')->truncate();
        DB::table('season_rates')->truncate();
        DB::table('turn_days')->truncate();

        $traverser = App::make('HATraverser');
        echo "Downloading properties from HomeAway API.\n";
        $traverser->seed();
    }
}
