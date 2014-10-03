<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSideImagesToPagesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('pages', function(Blueprint $table)
		{
            $table->engine = 'InnoDB';

			$table->string('side_image_one')->nullable();
            $table->string('side_image_one_alt')->nullable();

            $table->string('side_image_two')->nullable();
            $table->string('side_image_two_alt')->nullable();

            $table->string('side_image_three')->nullable();
            $table->string('side_image_three_alt')->nullable();
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('pages', function(Blueprint $table)
		{
             $table->dropColumn('side_image_one');
             $table->dropColumn('side_image_one_alt');

             $table->dropColumn('side_image_two');
             $table->dropColumn('side_image_two_alt');

             $table->dropColumn('side_image_three');
             $table->dropColumn('side_image_three_alt');
		});
	}

}
