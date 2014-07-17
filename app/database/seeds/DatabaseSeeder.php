<?php

class DatabaseSeeder extends Seeder {

	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run()
	{
		Eloquent::unguard();

		$this->call('CircuitBreakerSeeder');
		$this->call('PropertySeeder');
		$this->call('ImageFileSeeder');
		$this->call('ReviewSeeder');
		$this->call('SpecialSeeder');
		$this->call('UserSeeder');
		$this->call('FavoriteSeeder');
	}

}
