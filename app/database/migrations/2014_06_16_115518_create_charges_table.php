<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChargesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('charges', function(Blueprint $table)
		{
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->integer('booking_id')->unsigned();
			$table->text('strDesc');
			$table->decimal('dblAmount', 10, 2);
			$table->decimal('dblTax', 10, 2);
			$table->enum('enumType', array('SecurityDeposit', 'Rent', 'Other'));
			$table->timestamps();

			$table->index(array('booking_id', 'enumType'));
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('charges');
	}

}
