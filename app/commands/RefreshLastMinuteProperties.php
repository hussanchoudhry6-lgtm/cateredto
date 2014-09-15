<?php

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class RefreshLastMinuteSpecial extends Command {

	/**
	 * The console command name.
	 *
	 * @var string
	 */
	protected $name = 'lastmin:refresh';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Find properties with no booking in the next 30 days and associate them with the Last Minute special.';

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

		$special = Special::where('coupon', Config::get('cms.specials.last_minute'))->first();
		if (!$special) {
			echo 'No special with coupon [' . Config::get('cms.specials.last_minute') . '].' . PHP_EOL;
			return;
		}

		// Update valid dates
		$today = date('Y-m-d');
		$nextMonth = new Datetime();
		$nextMonth->add(new DateInterval('P30D'));
		$tomorrow = new Datetime();
		$tomorrow->add(new DateInterval('P1D'));
		$special->book_from = $today;
		$special->book_thru = $tomorrow;
		$special->arrival_from = $today;
		$special->arrival_thru = $nextMonth->format('Y-m-d');
		$special->save();

		// Refresh applicable properties
		$list = Property::whereHas('nonAvailDates', function($query)
		{
			$oneMonth = new DateTime();
			$oneMonth->add(new DateInterval('P30D'));
			$query->where('dtToDate', '>=', date('Y-m-d'))
					->where('dtFromDate', '<=', $oneMonth->format('Y-m-d'));

		}, '=', 0)->get();

		$special->properties()->sync($list);
	}

	/**
	 * Get the console command arguments.
	 *
	 * @return array
	 */
	protected function getArguments()
	{
		return [];
	}

	/**
	 * Get the console command options.
	 *
	 * @return array
	 */
	protected function getOptions()
	{
		return [];
	}

}
