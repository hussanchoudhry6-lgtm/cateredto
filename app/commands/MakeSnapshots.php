<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;

class MakeSnapshots extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'snapshots:make';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recreate property snapshots';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {
        $path_phantomjs =  base_path(). "/node_modules/phantomjs/bin/phantomjs";
        $path_js = base_path() . "/makeSnapshots.js";
        
        return exec("{$path_phantomjs} {$path_js}");
    }

    /**
     * When a command should run
     *
     * @param Scheduler $scheduler
     * @return \Indatus\Dispatcher\Scheduling\Schedulable
     */
    public function schedule(Schedulable $scheduler)
    {
        return $scheduler
                ->daysOfTheWeek(0)
                ->hours(0)
                ->minutes(0);
    }

}
