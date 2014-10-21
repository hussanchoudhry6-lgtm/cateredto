<?php

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RenderLastCommitHash extends Command {

	/**
	 * The console command name.
	 *
	 * @var string
	 */
	protected $name = 'lastcommit:render';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Output the last commit hash.';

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
		$str = exec("git log -n 1 | grep commit");
		if (preg_match('/^commit /', $str)) {
			echo preg_replace('/^commit /', '', $str);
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
