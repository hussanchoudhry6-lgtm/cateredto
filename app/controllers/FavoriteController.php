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
		$favorites = Favorite::find(Session::get('session_id'));
		if ($favorites) {
			return $favorites->properties()->with('pictures')->get();
		}
	}

	public function store()
	{
		// Get the current user or make a new one
		$user = Auth::user();
		if (!$user) {
			$user = new User();
			$user->save();
			Auth::login($user);
		}

		// Check the property exists
		$strPropId = Input::get('strPropId');
		$property = Property::where('strPropId', $strPropId)->first();
		if (!$property) {
			return Response::make('Invalid strPropId', 400);
		}

		// Check if the favorite already exists
		$favorite = Favorite::where('user_id', $user->id)
				->where('strPropId', $strPropId)
				->first();

		// Return it if exists
		if ($favorite) {
			return $favorite;
		}

		// Create new
		return $this->createEntity(array(
			'user_id' => $user->id,
			'strPropId' => $strPropId,
		));
	}

	public function show($id)
	{
		$user = Auth::user();
		if (!$user) {
			throw new ModelNotFoundException();
		}

		$favorite = Favorite::where('strPropId', $id)
				->where('user_id', $user->id)
				->first();

		if (!$favorite) {
			throw new ModelNotFoundException();
		}
	}
}
