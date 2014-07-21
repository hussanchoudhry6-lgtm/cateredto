<?php

class ShareController extends BaseController {

	public function send()
	{
		$emails = Input::get('emails');
		$favorite_id = Input::get('favorite_id');
		$share_message = Input::get('message');
		$subject = Input::get('subject');
		$from = Input::get('from');

		foreach($emails as $email){
			Mail::send('favorites.email', ['favorite_id' => $favorite_id, 'share_message' => $share_message, 'from' => $from], function ($message) use ($email, $subject)
			{
				$message->to($email)->subject($subject);
			});
		}

		return Response::json(['message' => 'Favorites sent.']);
	}
} 