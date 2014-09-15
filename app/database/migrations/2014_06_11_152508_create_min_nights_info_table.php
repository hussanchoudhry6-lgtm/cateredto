<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMinNightsInfoTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('min_nights_info', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->date("dtBeginDate");
			$table->date("dtEndDate");
			$table->integer("intMinNights");
			$table->integer("intStayIncrement");
			$table->timestamps();

			$table->index(array('property_id', 'dtBeginDate'));
			$table->unique(array('property_id', 'dtBeginDate', 'dtEndDate'), 'uniq_ref');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('min_nights_info');
	}

}
