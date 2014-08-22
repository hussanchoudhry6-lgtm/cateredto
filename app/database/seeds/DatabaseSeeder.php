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

		// $this->call('CircuitBreakerSeeder');
		$this->call('PropertySeeder');
		$this->call('ImageFileSeeder');
		$this->call('SpecialSeeder');
		$this->call('UserSeeder');
		$this->call('BlogSeeder');

		sleep(1);

		$this->call('CategorySeeder');
		$this->call('ReviewSeeder');
		$this->call('RateSeeder');
		$this->call('PageSeeder');
		$this->call('ContentSeeder');
	}

}
