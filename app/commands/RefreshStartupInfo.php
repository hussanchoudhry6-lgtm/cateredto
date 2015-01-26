<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;

class RefreshStartupInfo extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'startup:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch the latest version of the starup info from HomeAway API.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {
        $data = (array) HA::getStartupInfo();

        $traverser = App::make('HATraverser');
        $info = StartupInfo::first();
        if (!$info) {
            $info = new StartupInfo();
            $info->id = 1;
        }

        $traverser->processData($info, $data);
        $info->save();
    }

    /**
     * When a command should run
     *
     * @param Scheduler $scheduler
     * @return \Indatus\Dispatcher\Scheduling\Schedulable
     */
    public function schedule(Schedulable $scheduler)
    {
        return $scheduler->minutes(02);
    }

}
