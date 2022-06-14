<?php

/*
|--------------------------------------------------------------------------
| Application & Route Filters
|--------------------------------------------------------------------------
|
| Below you will find the "before" and "after" events for the application
| which may be used to do any work before or after a request into your
| application. Here you may also register your custom route filters.
|
*/

// App::before(function($request)
// {
// 	if( ! Request::secure())
//     {
//         return Redirect::secure(Request::path());
//     }
// });


App::after(function($request, $response)
{
	//
});

/*
|--------------------------------------------------------------------------
| Authentication Filters
|--------------------------------------------------------------------------
|
| The following filters are used to verify that the user of the current
| session is logged into this application. The "basic" filter easily
| integrates HTTP Basic authentication for quick, simple checking.
|
*/

Route::filter('cleanupFavorites', function()
{
    // A 1 in 100 chance to delete favorites older than 3 months
	$rand = rand(1, 100);
    if ($rand == 1) {
        $lastMonth = new DateTime();
        $lastMonth->sub(new DateInterval('P3M'));
        $lastMonth = $lastMonth->format('Y-m-d H:i:s');

        DB::table('users')
                ->where('id', '!=', 3118)
                ->where('created_at', '<', $lastMonth)
                ->delete();

        DB::table('favorites')
                ->where('created_at', '<', $lastMonth)
                ->delete();
    }
});

/*
|--------------------------------------------------------------------------
| Guest Filter
|--------------------------------------------------------------------------
|
| The "guest" filter is the counterpart of the authentication filters as
| it simply checks that the current user is not logged in. A redirect
| response will be issued if they are, which you may freely change.
|
*/

Route::filter('guest', function()
{
	if (Auth::check()) return Redirect::to('/');
});

/*
|--------------------------------------------------------------------------
| CSRF Protection Filter
|--------------------------------------------------------------------------
|
| The CSRF filter is responsible for protecting your application against
| cross-site request forgery attacks. If this special token in a user
| session does not match the one given in this request, we'll bail.
|
*/

Route::filter('csrf', function()
{
	if (Session::token() != Input::get('_token'))
	{
		throw new Illuminate\Session\TokenMismatchException;
	}
});
