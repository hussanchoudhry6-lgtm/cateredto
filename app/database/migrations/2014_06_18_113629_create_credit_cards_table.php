<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCreditCardsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('credit_cards', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('booking_id')->unsigned()->nullable();
			$table->string('strToken', 50);
			$table->string('maskedValue', 30);
			$table->string('strName', 50);
			$table->string('strCCType', 10);
			$table->tinyInteger('intExpMonth')->unsigned();
			$table->tinyInteger('intExpYear')->unsigned();
			$table->string('strEmail', 100);
			$table->timestamps();


			$table->index('booking_id');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('credit_cards');
	}

}
