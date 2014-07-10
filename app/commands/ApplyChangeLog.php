<?php

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class ApplyChangeLog extends Command {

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
		$changes = HA::getChangeLog(array(
			'intMinutes' => 60,
		));

		foreach ($changes as $change) {

		}
	}

	/**
	 * Get the console command arguments.
	 *
	 * @return array
	 */
	protected function getArguments()
	{
		return array(
			array('example', InputArgument::REQUIRED, 'An example argument.'),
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
			array('example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null),
		);
	}

}
