<?php

use Designwerk\Common\ResourceController;
use Designwerk\Common\AlertException;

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
			throw new AlertException('No favorites to share.');
		}

		$selection = Input::get('selection');

		$query = Favorite::where('user_id', $user->id);
		if (!empty($selection)) {
			$query->whereIn('id', explode(',', $selection));
		}

		$favorites = $query->get();

		if (empty($favorites)) {
			throw new AlertException('No favorites in selection.');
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

		$input = Input::all();
		$rules = [
			'to' => 'required|email',
			'subject' => 'required',
			'from' => 'required',
		];

		$v = Validator::make($input, $rules);
		$v->setAttributeNames([
			'to' => 'To',
			'subject' => 'Subject',
			'from' => 'From',
		]);

		if ($v->fails()) {
			$messages = $v->messages()->all();
			throw new AlertException(implode("\n", $messages));
		}

		Mail::send(['text' => 'favorites.email'], [
			'url' => $input->url,
			'content' => $input->content,
			'from' => $input->from,
		],
		function($email) use ($input)
		{
			$email->to($input->to)->subject($input->subject)->from('info@cateredto.com', 'Catered To');
		});

		return Response::make('Email sent');
	}

	public function login($id)
	{
		$user = User::where('login_string', $id)
				->first();

		if ($user) {
			Auth::login($user);
			return Redirect::to('/#!/favorites');
		}

		return Redirect::to('/');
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
