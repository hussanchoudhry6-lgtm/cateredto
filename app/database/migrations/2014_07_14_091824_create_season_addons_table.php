<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSeasonAddonsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('season_addons', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('property_id')->unsigned();
			$table->string('strAddonName', 100);
			$table->boolean('blnIncludeInRent');
			$table->smallInteger('intMinNights');
			$table->smallInteger('intMaxNights');
			$table->date('dtBookDateFrom');
			$table->date('dtBookDateTo');
			$table->enum('strAmountType', array('$', '%'));
			$table->string('strRateAdjCategory', 100);

			$table->string('strChargeBasis');
			$table->date('dtBeginDate');
			$table->date('dtEndDate');
			$table->float('dblRate');

			$table->timestamps();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('season_addons');
	}

}
