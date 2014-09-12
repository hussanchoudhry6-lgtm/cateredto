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

        $this->import(app_path('database/data/rates_winter.csv'), 2015, 'Winter');
        $this->import(app_path('database/data/rates_summer.csv'), 2015, 'Summer');
        $this->import(app_path('database/data/rates_holidays.csv'), 2015, 'Holidays');

        DB::table('rates')->where('rate_2', 0)->update(['rate_2' => null]);
        DB::table('rates')->where('rate_4', 0)->update(['rate_4' => null]);
        DB::table('rates')->where('rate_6', 0)->update(['rate_6' => null]);
        DB::table('rates')->where('rate_8', 0)->update(['rate_8' => null]);
        DB::table('rates')->where('rate_10', 0)->update(['rate_10' => null]);
        DB::table('rates')->where('rate_12', 0)->update(['rate_12' => null]);
    }

    protected function import($filepath, $year, $type)
    {
        $fh = fopen($filepath, 'r');
        $headers = fgetcsv($fh);

        $models = [];
        while($row = fgetcsv($fh)) {
            if (!isset($this->villas[$row[0]])) {
                echo "Unknown villa [{$row[0]}].\n";
                continue;
            }

            if ($type == 'Holidays') {
                $this->holidaysRow($models, $row, $year);
            } else {
                $this->seasonRow($models, $row, $year, $type);
            }
        }

        fclose($fh);


        foreach ($models as $data) {
            $m = new Rate($data);
            $m->save();
        }
    }

    protected function seasonRow(&$models, $row, $year, $type)
    {
        $models[] = [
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
    }

    protected function holidaysRow(&$models, $row, $year)
    {
        $models[] = [
            'strPropId' => $this->villas[$row[0]],
            'year' => $year,
            'type' => 'Thanksgiving',
            'rate_2' => $this->int($row[1]),
        ];

        $models[] = [
            'strPropId' => $this->villas[$row[0]],
            'year' => $year,
            'type' => 'Christmas/New Years',
            'rate_2' => $this->int($row[2]),
        ];

        if (!empty($row[3])) {
            $models[] = [
                'strPropId' => $this->villas[$row[0]],
                'year' => $year,
                'type' => 'Presidents Day',
                'rate_2' => $this->int($row[3]),
            ];
        }
    }

    protected function int($int)
    {
        return preg_replace('/[^\d]/', '', $int);
    }
}
