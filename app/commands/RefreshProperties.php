<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;
use Symfony\Component\Console\Input\InputArgument;

class RefreshProperties extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'properties:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Refresh all or a single property.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {
        $updater = new ChangeLogUpdater();

        $strPropId = $this->argument('strPropId');
        if ($strPropId) {
            $updater->refreshProperty($strPropId);
		} else {
            $updater->refreshAllProperties();
        }


        $downloader = App::make('ImageDownloader');
        $downloader->ensureMainDir();
        $downloader->processPictures();
    }

    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        return array(
            array('strPropId', InputArgument::OPTIONAL, 'The 3 letter property ID.'),
        );
    }

    /**
     * When a command should run
     *
     * @param Scheduler $scheduler
     * @return \Indatus\Dispatcher\Scheduling\Schedulable
     */
    public function schedule(Schedulable $scheduler)
    {
        return $scheduler->hours('0,12')->minutes(03);
    }

}
