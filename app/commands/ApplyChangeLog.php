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
		$response = HA::getChangeLog(array(
			'intMinutes' => 720,
		));

		if (!isset($response->anyType)) {
			$this->log("No changes");
			return;
		}

		$changes = $response->anyType;
		if (!is_array($changes)) {
			$changes = array($changes);
		}

		$this->log('Changes: ' . print_r($changes, true));
		foreach ($changes as $c) {

			$c->enc_value->strChangeLog = strtoupper($c->enc_value->strChangeLog);
			switch ($c->enc_value->strChangeLog) {

				case 'PROPERTY':
				case 'AVAILABILITY':
				case 'PRICING':
					if ($c->enc_value->strPropId == 'ALL PROPERTIES') {
						//$this->refreshAllProperties();
					} else {
						$this->refreshProperty($c->enc_value->strPropId);
					}
					break;

				case 'REVIEW':
					break;

				default:
					break;
			}
			break;
		}

		$this->call('db:seed', array('--class' => 'ImageFileSeeder'));
		// $this->log('Query Log: ' . print_r(DB::getQueryLog(), true));
	}

	protected function log($msg)
	{
		File::append(storage_path('logs/changelog.log'), $msg . PHP_EOL);
	}

	protected function refreshProperty($strPropId)
	{
		$response = HA::getPropertyDesc(array(
            'strPropId' => $strPropId,
            'blnSendNonAvail' => true,
        ));

		$this->updateProperty($response->clsProperty);
	}

	protected function updateProperty(stdClass $data)
	{
		$this->log('Property: ' . $data->strPropId);
		$prop = Property::where('strPropId', $data->strPropId)->first();
		if ($prop == null) {
			return;
		}

		$traverser = App::make('HATraverser');
		$traverser->setLog(function($msg) {
			$this->log($msg);
		});
		$traverser->processData($prop, $data);
		$prop->save();

		$traverser->updateRelations($prop, $data);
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
