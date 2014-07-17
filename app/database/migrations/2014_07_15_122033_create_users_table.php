<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('users', function(Blueprint $table){
			$table->increments('id');
			$table->string('strAddress1', 30)->nullable();
			$table->string('strAddress2', 30)->nullable();
			$table->string('strCity', 30)->nullable();
			$table->string('strProvince', 30)->nullable();
			$table->string('strState', 2)->nullable();
			$table->string('strCountry', 2)->nullable();
			$table->string('strEmail')->nullable();
			$table->string('password')->nullable();
			$table->string('strFName', 30)->nullable();
			$table->string('strLName', 30)->nullable();
			$table->string('strHPhone', 50)->nullable();
			$table->string('strWPhone', 50)->nullable();
			$table->string('strZIP', 30)->nullable();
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
		Schema::drop('users');
	}

}
