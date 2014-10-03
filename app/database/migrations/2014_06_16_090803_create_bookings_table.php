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
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->string('strProperty', 3);
			$table->string('strCheckIn', 20);

			$table->integer('intNights')->unsigned();
			$table->integer('intAdults')->unsigned();
			$table->integer('intChildren')->unsigned();

			$table->string('strAddress1', 30)->nullable();
			$table->string('strAddress2', 30)->nullable();
			$table->string('strCity', 30)->nullable();
			$table->string('strProvince', 30)->nullable();
			$table->string('strState', 2)->nullable();
			$table->string('strCountry', 2)->nullable();
			$table->string('strEmail')->nullable();
			$table->string('strFName', 30)->nullable();
			$table->string('strLName', 30)->nullable();
			$table->string('strHPhone', 50)->nullable();
			$table->string('strWPhone', 50)->nullable();
			$table->string('strZIP', 30)->nullable();
			$table->boolean('blnAcceptCSA')->default(true);
			$table->timestamps();

			$table->string('strPromotionCode', 20)->nullable();

			$table->decimal('dblTotalGoods', 10, 2)->nullable();
			$table->decimal('dblTotalTax', 10, 2)->nullable();
			$table->decimal('dblTotalCost', 10, 2)->nullable();
			$table->boolean('blnHasCSA')->nullable();
			$table->decimal('dblCSAAmount', 10, 2)->nullable();
			$table->decimal('dblDues', 10, 2)->nullable();

			$table->string('booking_ref', 30)->nullable();

            $table->string('cardType', 5)->nullable();
            $table->integer('lastFour')->unsigned();

			$table->index(array('strProperty', 'strCheckin'));
			$table->index('strCheckin');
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
