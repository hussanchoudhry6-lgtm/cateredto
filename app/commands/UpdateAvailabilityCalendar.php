<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;
use Carbon\Carbon;

class UpdateAvailabilityCalendar extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'availability:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates the availability calendars to 13 months in the future.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {
        $future = Carbon::now()->addMonths(13);
        $info = StartupInfo::first();
        $info->dMaxStartDate = $future->format('Y-m-d');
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
