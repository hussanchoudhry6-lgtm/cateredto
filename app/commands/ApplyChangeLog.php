<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;
use Symfony\Component\Console\Input\InputOption;

class ApplyChangeLog extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'changelog:apply';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get the change log from the Home Away API and apply any changes the database.';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {
        $response = HA::getChangeLog(array(
                    'intMinutes' => $this->option('minutes'),
        ));

        if (!isset($response->anyType)) {
            $this->log("No changes");
            return;
        }

        $changes = $response->anyType;
        if (!is_array($changes)) {
            $changes = array($changes);
        }

        $updater = new ChangeLogUpdater();
        $numChanges = 0;

        $this->log('Changes: ' . print_r($changes, true));
        foreach ($changes as $change) {

            $change->enc_value->strChangeLog = strtoupper($change->enc_value->strChangeLog);

            $existing = ChangeLog::where('strPropId', $change->enc_value->strPropId)
                    ->where('dtChangedOn', $change->enc_value->dtChangedOn)
                    ->where('strChangeLog', $change->enc_value->strChangeLog)
                    ->first();

            if ($existing && $existing->completed) {
                continue;
            }

            if (!$existing) {
                $existing = new ChangeLog([
                    'strPropId' => $change->enc_value->strPropId,
                    'dtChangedOn' => $change->enc_value->dtChangedOn,
                    'strChangeLog' => $change->enc_value->strChangeLog,
                ]);
                $existing->save();
            }

            switch ($existing->strChangeLog) {

                case 'PROPERTY':
                case 'AVAILABILITY':
                case 'PRICING':
                    if ($existing->strPropId == 'ALL PROPERTIES') {
                        $updater->refreshAllProperties();
                    } else {
                        $updater->refreshProperty($existing->strPropId);
                    }
                    break;

                case 'REVIEW':
                    if ($existing->strPropId == 'ALL PROPERTIES') {
                        $updater->refreshAllReviews();
                    } else {
                        $updater->refreshReviews($existing->strPropId);
                    }
                    break;

                default:
                    break;
            }

            $existing->completed = true;
            $existing->save();
            $numChanges++;
        }

        if ($numChanges) {
            $downloader = App::make('ImageDownloader');
            $downloader->ensureMainDir();
            $downloader->processPictures();
        }
    }

    protected function log($msg)
    {
        File::append(storage_path('logs/changelog.log'), $msg . PHP_EOL);
    }

    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        return array(
			array('minutes', 'm', InputOption::VALUE_REQUIRED, 'The number of mintues to look back for changes.', 5)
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
        return $scheduler->everyMinutes(1);
    }

}
