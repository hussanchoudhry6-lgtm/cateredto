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
            $table->engine = 'InnoDB';

			$table->increments('id');
            $table->string('title');
            $table->string('slug');
            $table->text('description');
            $table->string('main_image')->nullable();
            $table->boolean('all_properties');
            $table->string('coupon', 15);
            $table->enum('type', ['percent', 'fixed'])->default('percent');
            $table->integer('amount');
            $table->date('book_from')->nullable();
            $table->date('book_thru')->nullable();
            $table->date('arrival_from')->nullable();
            $table->date('arrival_thru')->nullable();
            $table->integer('min_nights');
            $table->integer('max_nights');
			$table->timestamps();

            $table->index('book_from');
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
