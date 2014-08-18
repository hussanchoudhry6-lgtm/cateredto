<?php

class FavoriteController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		$favorites = Favorite::find(Session::get('session_id'));
		if($favorites){
			return $favorites->properties()->with('pictures')->get();
		}
	}

	public function store()
	{
		if(!Session::get('session_id')){
			Session::put('session_id', str_random(16));
			$session_id = Session::get('session_id');
		}else{
			$session_id = Session::get('session_id');
		}

		$favorite = new Favorite();
		$property = Property::find(Input::get('property_id'));

		if($property){
			if($favorite->isSaved($property->id, $session_id)){
				return Response::json(['message' => 'Property already saved.']);
			}else{
				$favorite->id = $session_id;
				$favorite->property_id = $property->id;
				$favorite->save();

				return $favorite;
			}
		}
	}

	public function show($id)
	{
		$favorite = Favorite::find($id);

		return $favorite->properties()->with('pictures')->get();
	}

	public function destroy($id)
	{
		$favorite = Favorite::find($id);
		if($favorite){
			$favorite->delete();
			return Response::json(['message' => 'Favorite deleted.']);
		}
	}

	public function status()
	{
		$favorite_id = Input::get('favorite_id');
		$property_id = Input::get('property_id');
		$favorite = new Favorite();

		if($favorite->isSaved($property_id, $favorite_id)){
			return Response::json(['true']);
		}else{
			return Response::json(['false']);
		}
	}
}
