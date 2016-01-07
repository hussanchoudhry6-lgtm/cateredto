<?php


class UserSeeder extends Seeder {

	public function run()
	{
		DB::table('users')->delete();
		User::create([
			'username' => 'cateredto',
			'password' => Hash::make('password')
		]);
;	}
} 