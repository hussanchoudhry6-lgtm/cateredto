<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSpecialsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('specials', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('strPropId', 3);
			$table->integer('intSplId');
			$table->string('strPropName');
			$table->string('strCity');
			$table->string('strArea');
			$table->string('strType');
			$table->text('strDesc');
			$table->boolean('hasSpecial');
			$table->datetime('dtExpDate');
			$table->integer('intBeds');
			$table->integer('intBaths');
			$table->integer('intOccu');
			$table->timestamps();

			$table->index('strPropId', 'dtExpDate');
			$table->index('dtExpDate');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('specials');
	}

}
