<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNonAvailDatesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('non_avail_dates', function(Blueprint $table)
		{
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->date("dtFromDate");
			$table->date("dtToDate");
			$table->string("strStayType", 1);
			$table->integer("intQuoteNum");
			$table->timestamps();

			$table->index(array('property_id', 'dtFromDate'));
			$table->unique(array('property_id', 'dtFromDate', 'dtToDate'));
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('non_avail_dates');
	}

}
