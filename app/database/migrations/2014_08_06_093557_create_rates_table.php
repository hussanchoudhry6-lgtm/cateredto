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
			$table->increments('id');
			$table->integer('property_id')->unsigned();
			$table->enum('type', array('season', 'holiday'));
			$table->string('description');
			$table->date('start_date');
			$table->integer('flat_rate')->nullable();
			$table->integer('two_person')->nullable();
			$table->integer('four_person')->nullable();
			$table->integer('six_person')->nullable();
			$table->integer('eight_person')->nullable();
			$table->timestamps();

			$table->index(array('property_id', 'start_date'));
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
