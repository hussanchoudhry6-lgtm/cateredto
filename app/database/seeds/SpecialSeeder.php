<?php

class SpecialSeeder extends Seeder
{
    public function run()
    {
        DB::table('reviews')->truncate();

        $specials = HA::getPropertySpecials();

        $traverser = App::make('HATraverser');
        echo "Downloading specials from HomeAway API.\n";

        $traverser->processObjects($specials);
    }
}
