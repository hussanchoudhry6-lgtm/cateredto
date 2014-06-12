<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePropertyAttributeTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('property_attributes', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('property_id')->unsigned()->default(0);
			$table->string('strAttributeName', 50);
			$table->string('strAttributeValue', 50);
			$table->timestamps();

			$table->index(array('property_id', 'strAttributeName'));
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('property_attributes');
	}

}
