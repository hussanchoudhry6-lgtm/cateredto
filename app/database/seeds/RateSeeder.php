<?php

class RateSeeder extends Seeder
{
    public function run()
    {
        $fh = fopen(app_path('database/data/rates.csv'), 'r');
        $headers = fgetcsv($fh);

        $models = [];
        while($row = fgetcsv($fh)) {
            $models[] = [
                'strPropId' => $row[1],
                'year' => $row[2],
                'type' => $row[3],
                'rate_2' => $row[4],
                'rate_4' => $row[5],
                'rate_6' => $row[6],
                'rate_8' => $row[7],
                'rate_10' => $row[8],
                'rate_12' => $row[9],
                'created_at' => $row[10],
                'updated_at' => $row[11],
            ];
        }
        fclose($fh);

        DB::table('rates')->truncate();
        DB::table('rates')->insert($models);

        DB::table('rates')->where('rate_2', 0)->update(['rate_2' => null]);
        DB::table('rates')->where('rate_4', 0)->update(['rate_4' => null]);
        DB::table('rates')->where('rate_6', 0)->update(['rate_6' => null]);
        DB::table('rates')->where('rate_8', 0)->update(['rate_8' => null]);
        DB::table('rates')->where('rate_10', 0)->update(['rate_10' => null]);
        DB::table('rates')->where('rate_12', 0)->update(['rate_12' => null]);
    }
}
