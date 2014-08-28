<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCmsSpecialsTable extends Migration {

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
            $table->char('coupon', 15);
            $table->rememberToken();
            $table->longText('description');
            $table->enum('type', array('percent','fixed'));
            $table->integer('amount_fixed')->nullable();
            $table->integer('amount_percent')->nullable();
            $table->mediumInteger('book_from');
            $table->mediumInteger('book_thro');
            $table->mediumInteger('arrival_from');
            $table->mediumInteger('arrival_thro');
            $table->integer('min_nights');
            $table->integer('max_nights');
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
		Schema::drop('specials');
	}

}
