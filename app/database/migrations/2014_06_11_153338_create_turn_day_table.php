<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTurnDayTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('turn_days', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->date("dtBeginDate");
			$table->date("dtEndDate");
			$table->integer("intTurnDay");
			$table->timestamps();

			$table->index(array('property_id', 'dtBeginDate'));
			$table->unique(array('property_id', 'dtBeginDate', 'dtEndDate'), 'ref');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('turn_days');
	}

}
