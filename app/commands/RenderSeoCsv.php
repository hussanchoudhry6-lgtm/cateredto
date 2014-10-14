<?php

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RenderSeoCsv extends Command {

	/**
	 * The console command name.
	 *
	 * @var string
	 */
	protected $name = 'seocsv:render';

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
		$files = File::allFiles(public_path('snapshots'));
		echo '"' . implode('","', ['Route', 'Title', 'Description', 'Keywords']) . '"' . PHP_EOL;

		foreach ($files as $file) {
			$content = $file->getContents();

			$row = [
				'route' => $file->getRelativePath(),
			];

			$find = [
			    'title' => '/<title[^>]*>([^<]*)<\/title>/',
			    'description' => '/<meta name="description".* content="([^"]*)">/',
			    'keywords' => '/<meta name="keywords".* content="([^"]*)">/',
			];

			foreach ($find as $key => $patt) {
				preg_match($patt, $content, $matches);
				$row[$key] = $matches[1];
			}

			echo '"' . implode('","', $row) . '"' . PHP_EOL;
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
