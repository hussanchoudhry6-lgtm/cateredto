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

		$this->call('StartupInfoSeeder');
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
		$this->call('CustomAmentitySeeder');

		Artisan::call('weather:refresh');
	}

}
