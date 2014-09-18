<?php

class CustomAmenitySeeder extends Seeder
{
    public function run()
    {
        DB::table('custom_amenities')->truncate();

        $fh = fopen(app_path('database/data/custom_amenities.txt'), 'r');

        $this->parseVilla($fh);
    }

    protected function parseVilla($fh)
    {
        do {
            if (feof($fh)) {
                return;
            }
            $line = preg_replace('/:$/', '', trim(fgets($fh)));
        }
        while (empty($line));

        $villa = Property::where('strName', 'like', "$line%")->first();
        if (!$villa) {
            echo "Unknown villa [$line]" . PHP_EOL;
            return;
        }

        $this->parseAmenities($fh, $villa);
        $this->parseVilla($fh);
    }

    protected function parseAmenities($fh, $villa)
    {
        do {
            if (feof($fh)) {
                return;
            }
            $line = preg_replace('/:$/', '', trim(fgets($fh)));
        }
        while (empty($line));

        while (!feof($fh) && !empty($line)) {
            echo "$villa->strPropId - $line" . PHP_EOL;
            $amenity = new CustomAmenity();
            $amenity->description = $line;
            $villa->customAmenities()->save($amenity);

            $line = trim(fgets($fh));
        }
    }
}

