<?php


class UserSeeder extends Seeder {

	public function run()
	{
		DB::table('users')->delete();
		User::create([
			'strFName' => 'Chris',
			'strLName' => 'Ijoyah',
			'strEmail' => 'chrisijoyah@gmail.com'
		]);

		User::create([
			'strFName' => 'Julian',
			'strLName' => 'Craske',
			'strEmail' => 'jcraske@designwerk.co.uk'
		]);
;	}
} 