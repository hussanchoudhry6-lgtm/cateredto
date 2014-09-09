<?php

class StartupInfoSeeder extends Seeder
{
    public function run()
    {
        DB::table('startup_info')->truncate();

        echo "Fetching startup info from HomeAway API.\n";
        $data = (array) HA::getStartupInfo();

        $info = new StartupInfo($data);
        $info->id = 1;
        $info->save();
    }
}
