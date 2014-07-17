<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSeasonRatesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('season_rates', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->string('strChargeBasis');
			$table->date('dtBeginDate');
			$table->date('dtEndDate');
			$table->float('dblRate');
			$table->timestamps();

			$table->index(array('property_id', 'dtBeginDate'));
			$table->unique(array('property_id', 'strChargeBasis', 'dtBeginDate', 'dtEndDate'), 'ref');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('season_rates');
	}

}
