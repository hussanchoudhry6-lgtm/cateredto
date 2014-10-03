<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRatesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('rates', function(Blueprint $table)
		{
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->string('property_id', 3);
			$table->mediumInteger('year');
			$table->enum('type', array('Winter', 'Summer', 'Christmas/New Years', 'Thanksgiving', 'Presidents Day'));
			$table->integer('rate_2')->nullable();
			$table->integer('rate_4')->nullable();
			$table->integer('rate_6')->nullable();
			$table->integer('rate_8')->nullable();
			$table->integer('rate_10')->nullable();
			$table->integer('rate_12')->nullable();
			$table->timestamps();

			$table->index(array('property_id', 'year', 'type'));
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('rates');
	}

}
