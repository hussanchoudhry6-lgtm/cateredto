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
			$table->text('strDesc');
			$table->datetime('dtExpDate');
			$table->timestamps();

			$table->index('strPropId', 'dtExpDate');
			$table->index('dtExpDate');
			$table->unique('intSplId', 'ref');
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
