<?php

class DatabaseSeeder extends Seeder {

	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run()
	{
		// Eloquent::unguard();

		Artisan::call('weather:refresh');
		Artisan::call('startup:refresh');

		$this->call('UserSeeder');
		$this->call('PageSeeder');
		$this->call('ContentSeeder');
		$this->call('CategorySeeder');
        $this->call('BlogSeeder');
        $this->call('StandardAmenitySeeder');

		$this->call('PropertySeeder');
		$this->call('ImageFileSeeder');

		sleep(1);

		$this->call('ReviewSeeder');
		$this->call('RateSeeder');
		$this->call('SpecialSeeder');
		$this->call('CustomAmenitySeeder');

	}

}
