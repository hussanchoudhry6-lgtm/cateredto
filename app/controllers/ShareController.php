<?php

class ShareController extends BaseController {

	public function send()
	{
		$emails = Input::get('email');

		$favorite_id = Input::get('favorite_id');

		foreach($emails as $email){
			Mail::send('favorites.email', ['favorite_id' => $favorite_id], function ($message) use ($email)
			{
				$message->to($email)->subject('Catered To Favorites');
			});
		}

		return Response::json(['message' => 'Favorites sent.']);
	}
} 