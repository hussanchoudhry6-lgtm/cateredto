<?php

class PropertySeeder extends Seeder
{
    public function run()
    {
        $indexes = HA::getPropertyIndexes();
        $villas = HA::describeProperties($indexes->clsPropIndex);
    }
}
