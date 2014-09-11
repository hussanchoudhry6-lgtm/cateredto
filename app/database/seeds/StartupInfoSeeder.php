<?php

class StartupInfoSeeder extends Seeder
{
    public function run()
    {
        DB::table('startup_info')->truncate();

        echo "Fetching startup info from HomeAway API.\n";
        $data = (array) HA::getStartupInfo();

        $traverser = App::make('HATraverser');
        $info = new StartupInfo();
        $info->id = 1;

        $traverser->processData($info, $data);
        $info->save();
    }
}
