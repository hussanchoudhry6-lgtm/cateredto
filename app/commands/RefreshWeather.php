<?php

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RefreshWeather extends Command {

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
			exit('Failed to fetch weather data.');
		}

		$data = json_decode($json, true);
		if (!$data) {
			exit('Failed to decode weather data.');
		}

		$weather = Weather::first();
		if (!$weather) {
			$weather = new Weather();
		}

		if (!isset($data['main']['temp'])) {
			exit('Weather data does not contain [main -> temp].');
		}

		$weather->temperature = ($data['main']['temp'] - 273.15) * 1.8 + 32;
		$weather->save();
	}

	/**
	 * Get the console command arguments.
	 *
	 * @return array
	 */
	protected function getArguments()
	{
		return array(

		);
	}

	/**
	 * Get the console command options.
	 *
	 * @return array
	 */
	protected function getOptions()
	{
		return array(

		);
	}

}
