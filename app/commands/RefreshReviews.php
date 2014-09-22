<?php

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RefreshReviews extends Command {

	/**
	 * The console command name.
	 *
	 * @var string
	 */
	protected $name = 'reviews:refresh';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Refresh all or a single properties reviews.';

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
		$updater = new ChangeLogUpdater();

		$strPropId = $this->argument('strPropId');
		if ($strPropId) {
			$updater->refreshReviews($strPropId);
		}
		else {
			$updater->refreshAllReviews();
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
			array('strPropId', InputArgument::OPTIONAL, 'The 3 letter property ID.'),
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
