<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddShowArrivalDatesToSpecialsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('specials', function(Blueprint $table)
		{
			$table->boolean('hide_arrival_dates');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('specials', function(Blueprint $table)
		{
			$table->dropColumn('hide_arrival_dates');
		});
	}

}
