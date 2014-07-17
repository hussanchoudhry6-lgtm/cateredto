<?php


class FavoriteSeeder extends Seeder {

	public function run()
	{
		DB::table('favorites')->delete();

		$user_1 = str_random(16);
		$user_2 = str_random(16);

		$count=1;
		for($i=1;$i <= 10;$i++){
			Favorite::create(['id' => $user_1, 'property_id' => $count++ ]);
			Favorite::create(['id' => $user_2, 'property_id' => $count++ ]);
		}

	}
} 