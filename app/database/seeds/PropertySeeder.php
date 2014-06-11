<?php

class PropertySeeder extends Seeder
{
    public function run()
    {
        $response = HA::getPropertyIndexes();
        $indexes = $response->clsPropIndex;

        array_splice($indexes, 0, 1);
        $villas = HA::describeProperties($indexes);
    }
}
