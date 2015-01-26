<?php

use Indatus\Dispatcher\Scheduling\ScheduledCommand;
use Indatus\Dispatcher\Scheduling\Schedulable;
use Indatus\Dispatcher\Drivers\Cron\Scheduler;

class RefreshWeather extends ScheduledCommand {

    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'weather:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function fire()
    {
        $json = file_get_contents(Config::get('app.weather.url'));
        if (!$json) {
            echo 'Failed to fetch weather data.' . PHP_EOL;
            return;
        }

        $data = json_decode($json, true);
        if (!$data) {
            echo 'Failed to decode weather data.' . PHP_EOL;
            return;
        }

        $weather = Weather::first();
        if (!$weather) {
            $weather = new Weather();
        }

        if (!isset($data['currently']['temperature'])) {
            echo 'Weather data does not contain [currently -> temperature].' . PHP_EOL;
            return;
        }

        $weather->temperature = $data['currently']['temperature'];
        $weather->text = $data['currently']['summary'];

        $weather->save();
    }

    /**
     * When a command should run
     *
     * @param Scheduler $scheduler
     * @return \Indatus\Dispatcher\Scheduling\Schedulable
     */
    public function schedule(Schedulable $scheduler)
    {
        return $scheduler->minutes(0);
    }

}
