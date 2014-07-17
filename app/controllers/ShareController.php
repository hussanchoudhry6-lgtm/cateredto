<?php

class ShareController extends BaseController {

	public function send()
	{
		Mail::send('favorites.email', [], function($message)
		{
			$message->to('chrisijoyah@gmail.com', 'Chris Ijoyah')->subject('Welcome!');
		});

		return Response::json(['message' => 'Favorites sent.']);
	}
} 