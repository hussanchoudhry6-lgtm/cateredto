<?php

class FavoriteController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$favorites = new Favorite();

		if(!Session::get('session_id')){
			Session::put('session_id', str_random(16));
		}

		return $favorites->getFavorites(Session::get('session_id'));
	}

	public function store()
	{

		if(!Session::get('session_id')){
			Session::put('session_id', str_random(16));
		}

		$favorite = new Favorite();
		$property = Property::find(Input::get('property_id'));

		if($property && $favorite->isSaved(Input::get('property_id'))){
			return Response::json(['message' => 'Property already saved.']);
		}

		if($property){
			$favorite->id = Session::get('session_id');
			$favorite->property_id = Input::get('property_id');
			$favorite->save();
		}

		return $favorite;
	}

	public function show($id)
	{
		$favorite = new Favorite();

		return $favorite->getFavorites($id);
	}

	public function destroy($id)
	{
		$favorite = Favorite::find($id);
		if($favorite){
			$favorite->delete();
			return Response::json(['message' => 'Favorite deleted.']);
		}
	}
}
