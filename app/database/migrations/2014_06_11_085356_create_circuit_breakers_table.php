<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCircuitBreakersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('circuit_breakers', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('service');
			$table->string('exception');
			$table->string('code')->nullable();
			$table->string('message')->nullable();
			$table->integer('count')->default(0);
			$table->integer('max');
			$table->integer('decrement_delay');
			$table->integer('reset_delay');
			$table->timestamp('incremented_at')->nullable();
			$table->timestamp('decremented_at')->nullable();
			$table->timestamp('reset_at')->nullable();

			$table->index(array('service'));
		});
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('circuit_breakers');
	}

}
