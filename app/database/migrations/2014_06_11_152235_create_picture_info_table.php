<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePictureInfoTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('pictures', function(Blueprint $table)
		{
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->integer('picture_num');
			$table->string('strImageName')->nullable();
			$table->string('strURL');
			$table->string('thumbURL')->nullable();
			$table->string('largeURL')->nullable();
			$table->integer('intWidth');
			$table->integer('intHeight');
			$table->boolean('blnHasLargeImage');
			$table->string('strImageHash');
			$table->timestamps();
			$table->softDeletes();

			$table->index(array('property_id', 'strImageName'));
			$table->unique(array('property_id', 'strURL'));
			$table->index('strImageName');
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('pictures');
	}

}
