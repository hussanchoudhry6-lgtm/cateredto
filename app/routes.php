<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the Closure to execute when that URI is requested.
|
*/

Route::get('/', function()
{
    return file_get_contents(public_path('index.html'));
});

Route::resource('properties', 'PropertyController', array(
    'only' => array('index', 'show'),
));

Route::resource('bookings', 'BookingController', array(
    'only' => array('show', 'store', 'update'),
));

Route::put('bookings/{id}/requote', 'BookingController@requotePromotionCode');

Route::resource('specials', 'SpecialController', array(
    'only' => array('index'),
));

Route::resource('favorites', 'FavoriteController', array(
    'only' => array('index', 'show', 'store', 'delete'),
));

// Route::resource('users', 'UserController', array(
// 	'only' => array('index')
// ));

Route::resource('reviews', 'ReviewController', array(
    'only' => array('index', 'show')
));

Route::resource('posts', 'BlogController', array(
    'only' => array('index', 'show')
));

Route::get('/categories', 'BlogController@categories');

Route::resource('pages', 'PageController', array(
    'only' => array('index', 'show')
));

Route::get('login', function(){
	return View::make('admin.login');
});

Route::get('logout', function(){
	Auth::logout();
	return Redirect::to('/');
});

Route::post('login', function(){

	$username = Input::get('username');
	$password = Input::get('password');

	if (Auth::attempt(array('username' => $username, 'password' => $password), true))
	{
		return Redirect::intended('/admin/posts');
	}
});


Route::get('content/{name}', 'ContentController@show');
Route::get('search/options', 'PropertyController@searchOptions');

Route::post('favorite-status', 'FavoriteController@status');

Route::post('share', 'ShareController@send');

// Route::get('test/env', 'TestController@env');
// Route::get('test/schema', 'TestController@schema');
// Route::get('test/seed', 'TestController@seed');
Route::get('test/{method}', 'TestController@test');
