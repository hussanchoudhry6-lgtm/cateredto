<?php

use Designwerk\Common\ResourceController;

class FavoriteController extends ResourceController
{
	public function __construct(Favorite $model)
	{
		parent::__construct($model);
	}

	public function index()
	{
		return Favorite::mine()
			->with('property')
			->get();
	}

	public function store()
	{
		$user = Auth::user();
		if (!$user) {
			$user = new User();
			$user->save();
			Auth::login($user);
		}

		$property = Property::find(Input::get('property_id'));
		if (!$property) {
			return Response::make('Invalid property id.', 400);
		}

		$favorite = Favorite::where('user_id', $user->id)
				->where('property_id', $property->id)
				->first();

		if ($favorite) {
			return $favorite;
		}

		$favorite = new Favorite();
		$favorite->user_id = $user->id;
		$favorite->property_id = $property->id;
		$favorite->save();

		return $favorite;
	}

	public function destroy($id)
	{
		$user = Auth::user();
		if (!$user) {
			return;
		}

		$favorite = Favorite::where('id', $id)
				->where('user_id', $user->id)
				->firstOrFail();

		return $this->ok();
	}

	public function url()
	{
		$user = Auth::user();
		if (!$user) {
			return Response::make('No favorites to share.', 409);
		}

		$selection = Input::get('selection');
		if (empty($selection)) {
			if (empty($user->login_string)) {
				$user->login_string = $this->randomString(8);
				$user->save();
			}

			return $this->favoritesLogin($user);
		}

		$favorites = Favorite::whereIn('id', $selection)
				->where('user_id', $user->id)
				->get();

		if (empty($favorites)) {
			return Response::make('No favorites in selection.', 409);
		}

		$newUser = new User();
		$newUser->login_string = $this->randomString(8);
		$newUser->save();

		foreach ($favorites as $fav) {
			$newFav = new Favorite();
			$newFav->user_id = $newUser->id;
			$newFav->property_id = $fav->property_id;
			$newFav->save();
		}

		return $this->favoritesLogin($newUser);
	}

	protected function favoritesLogin($user)
	{
		return route('favorites-login', ['id' => $user->login_string]);
	}

	public function send()
	{
		$url = Input::get('url');

		$to = explode(',', Input::get('to'));
		$message = Input::get('message');
		$subject = Input::get('subject');
		$from = Input::get('from');

		foreach ($to as $emailAddress) {
			Mail::send('favorites.email', [
				'url' => $url,
				'message' => $message,
				'from' => $from,
			],
			function($email) use ($emailAddress, $subject)
			{
				$email->to($emailAddress)->subject($subject);
			});
		}

		return Response::make('Email sent');
	}

	public function login()
	{
		$user = User::where('login_string', Input::get('u'));
		if ($user) {
			Auth::login($user);
			return Redirect::url('/#!/favorites');
		}
	}

	protected function randomString($length)
	{
		$chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
		$nChars = strlen($chars);

    	$str = '';
		for ($i = 0; $i < $length; $i++) {
			$str .= $chars[rand(0, $nChars - 1)];
		}

		return $str;
	}

}
