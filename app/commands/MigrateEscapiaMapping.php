<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;
use Symfony\Component\Console\Input\InputOption;

class MigrateEscapiaMapping extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'escapia:mapping';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process mapping doc.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {
        //clear the property specific
        CustomAmenity::truncate();
        NonAvailDates::truncate();
        PropertyReview::truncate();
        PictureInfo::truncate();

        $file = fopen('./app/commands/ctmapping.csv', 'r');
        while (($line = fgetcsv($file)) !== FALSE) {
            $escapiaId = $line[0];
            $homeawayId = $line[1];

            if($property = Property::where('strPropId', '=', $homeawayId)->first()) {
                $property->strEscapiaId = '2525-' . $escapiaId;
                $property->save();
            }
        }
        fclose($file);
    }

    /**
     * When a command should run
     *
     * @param Scheduler $scheduler
     * @return \Indatus\Dispatcher\Scheduling\Schedulable
     */
    public function schedule(Schedulable $scheduler)
    {
    }

}
