<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAmenitiesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('amenities', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->string("strName");
			$table->string("strValue");
			$table->string("strCategoryName");
			$table->boolean("blnIsHomeAwayType");
			$table->boolean("blnIsStayUSAType");
			$table->timestamps();

			$table->index(array('property_id', 'strName'));
			$table->unique(array('property_id', 'strName'), 'ref');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('amenities');
	}

}
