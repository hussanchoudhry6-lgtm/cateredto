<?php

class UserController extends \BaseController {

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index()
	{
		if(Session::get('session_id')){
			return Response::json(['session_id' => Session::get('session_id')]);
		}
	}
}
