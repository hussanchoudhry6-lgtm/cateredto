<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCategoryPostTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('category_post', function(Blueprint $table)
		{
    		$table->engine = 'InnoDB';

			$table->increments('id');
			$table->integer('category_id')->unsigned();
			$table->integer('name');
			$table->integer('post_id')->unsigned();
			// $table->timestamps();

			$table->unique(array('category_id', 'post_id'));
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('category_post');
	}

}
