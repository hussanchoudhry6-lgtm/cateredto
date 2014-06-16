<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBookingsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('bookings', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('strProperty', 3);
			$table->string('strCheckIn', 20);

			$table->integer('intNights')->unsigned();
			$table->integer('intAdults')->unsigned()->default(0);
			$table->integer('intChildren')->unsigned()->default(0);

			$table->string('strAddress1', 30);
			$table->string('strAddress2', 30);
			$table->string('strCity', 30);
			$table->string('strProvince', 30);
			$table->string('strState', 2);
			$table->string('strCountry', 2);
			$table->string('strEmail');
			$table->string('strFName', 30);
			$table->string('strLName', 30);
			$table->string('strHPhone', 50);
			$table->string('strWPhone', 50);
			$table->string('strZIP', 30);
			$table->timestamps();

			$table->decimal('dblTotalGoods', 10, 2)->nullable();
			$table->decimal('dblTotalTax', 10, 2)->nullable();
			$table->decimal('dblTotalCost', 10, 2)->nullable();
			$table->boolean('blnHasCSA')->nullable();
			$table->decimal('dblCSAAmount', 10, 2)->nullable();
			$table->decimal('dblDues', 10, 2)->nullable();


			$table->index(array('strProperty', 'strCheckin'));
			$table->index('strFName');
			$table->index('strLName');
			$table->index('strHPhone');
			$table->index('strWPhone');
			$table->index('strEmail');
			$table->index('strZIP');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('bookings');
	}

}
