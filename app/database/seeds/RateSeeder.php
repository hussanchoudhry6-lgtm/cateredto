<?php

class RateSeeder extends Seeder
{
    protected $villas = [];


    public function __construct()
    {
        $this->villas = Property::select('strName', 'strPropId')
                ->get()
                ->lists('strPropId', 'strName');
    }

    public function run()
    {
        DB::table('rates')->truncate();

        $this->importSeason(app_path('database/data/rates_winter.csv'), 2014, 'Winter');
        $this->importSeason(app_path('database/data/rates_summer.csv'), 2014, 'Summer');

        DB::table('rates')->where('rate_2', 0)->update(['rate_2' => null]);
        DB::table('rates')->where('rate_4', 0)->update(['rate_4' => null]);
        DB::table('rates')->where('rate_6', 0)->update(['rate_6' => null]);
        DB::table('rates')->where('rate_8', 0)->update(['rate_8' => null]);
        DB::table('rates')->where('rate_10', 0)->update(['rate_10' => null]);
        DB::table('rates')->where('rate_12', 0)->update(['rate_12' => null]);
    }

    protected function importSeason($filepath, $year, $type)
    {
        $fh = fopen($filepath, 'r');
        $headers = fgetcsv($fh);

        $models = [];
        while($row = fgetcsv($fh)) {
            if (!isset($this->villas[$row[0]])) {
                echo "Unknown villa [{$row[0]}].\n";
                continue;
            }

            $data = [
                'strPropId' => $this->villas[$row[0]],
                'year' => $year,
                'type' => $type,
                'rate_2' => $this->int($row[1]),
                'rate_4' => $this->int($row[2]),
                'rate_6' => $this->int($row[3]),
                'rate_8' => $this->int($row[4]),
                'rate_10' => $this->int($row[5]),
                'rate_12' => $this->int($row[6]),
            ];

            $models[] = $data;
        }

        fclose($fh);
        DB::table('rates')->insert($models);
    }

    protected function int($int)
    {
        return preg_replace('/[^\d]/', '', $int);
    }
}
