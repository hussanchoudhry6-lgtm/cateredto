<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePropertiesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('properties', function(Blueprint $table)
		{
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->string('strPropId', 3);
			$table->string('strName', 100);
			$table->string('slug', 100);

			$table->string('strAddress1');
			$table->string('strAddress2');
			$table->string('strCity', 50);
			$table->string('strState', 50);
			$table->string('strLocation');
			$table->string('strCountry', 100);
			$table->string('strZip', 20);
			$table->string('strPhone', 40);
			$table->text('strDesc');

			$table->decimal('dblBeds', 3, 1);
			$table->decimal('dblBaths', 3, 1);

			$table->string('strTurnDay', 30);
			$table->string('strUnitType', 30);
			$table->string('strComplex', 30);
			$table->string('strArea', 50);
			$table->string('strType', 50);

			$table->integer('intOccu');

			$table->double('dblRate');
			$table->string('strPropertyHeadLine', 100);
			$table->string('strMapRef', 50);
			$table->double('dblLongitude')->nullable();
			$table->double('dblLatitude')->nullable();
			$table->integer('intDefaultMapZoomLevel')->nullable();
			$table->double('dblAvgRating')->nullable();
			$table->text('strDescPlainText');
			$table->timestamps();


			$table->unique('strPropId');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('properties');
	}

}
