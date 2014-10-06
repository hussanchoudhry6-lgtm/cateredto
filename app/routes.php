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

Route::get('', function()
{
    $startup = StartupInfo::vague()->first();
    $startup->weather = Weather::vague()->first();
    $startup->home_feed_offset = rand(0, Property::count() - 5);

    $analytics = '';
    $id = Config::get('app.google_analytics.id');
    if (!empty($id)) {
        $analytics = <<<EOF
        (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
        (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
        m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
        })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

        ga('create', '$id', 'auto');
EOF;
    }

    Blade::setContentTags('[[', ']]', false);
    Blade::setContentTags('[[[', ']]]', true);
    return View::make('index')
            ->with('startupInfo', $startup)
            ->with('analytics', $analytics);
});

Route::group(['prefix' => 'api'], function()
{
    ////
    // Properties
    Route::resource('properties', 'PropertyController', array(
        'only' => array('index', 'show'),
    ));

    Route::get('search/options', 'PropertyController@searchOptions');
    Route::get('villa-images', 'PropertyController@randomImages');


    ////
    // Bookings
    Route::resource('bookings', 'BookingController', array(
        'only' => array('index', 'show', 'store', 'update'),
    ));

    Route::put('bookings/{id}/requote', 'BookingController@requotePromotionCode');
    Route::put('bookings/{id}/finalize', 'BookingController@finalize');


    ////
    // Specials
    Route::resource('specials', 'SpecialController', array(
        'only' => array('index'),
    ));


    ////
    // Favorites
    Route::group(['before' => 'cleanupFavorites'], function()
    {
        Route::resource('favorites', 'FavoriteController', array(
            'only' => array('index', 'store', 'destroy'),
        ));

        Route::post('favorites-url', 'FavoriteController@url');
        Route::post('favorites-send', 'FavoriteController@send');
        Route::get('favorites/{id}', [
            'as' => 'favorites-login',
            'uses' => 'FavoriteController@login',
        ]);
    });

    ////
    // Reviews
    Route::resource('reviews', 'ReviewController', array(
        'only' => array('index', 'show')
    ));


    ////
    // Blog Posts
    Route::resource('posts', 'BlogController', array(
        'only' => array('index', 'show')
    ));

    Route::get('post-first', 'BlogController@firstStickyPost');

    Route::get('categories', 'BlogController@categories');


    ////
    // About pages
    Route::resource('pages', 'PageController', array(
        'only' => array('index', 'show')
    ));


    ////
    // Misc (tnc's, policies)
    Route::get('content/{name}', 'ContentController@show');


    ////
    // Contact / Inquiry
    Route::post('contact', 'ContactController@sendContactEmail');
    Route::post('inquiry', 'ContactController@sendInquiryEmail');
});


////
// Admin
Route::get('login', function()
{
	return View::make('admin.login');
});

Route::get('logout', function()
{
	Auth::logout();
	return Redirect::to('/');
});

Route::post('login', function()
{
	$username = Input::get('username');
	$password = Input::get('password');

	if (Auth::attempt(array('username' => $username, 'password' => $password), true)) {
		return Redirect::intended('/admin/posts');
	}
    else {
        return View::make('admin.login')
                ->with('message', 'Incorrect username or password');
    }
});


////
// Visual Captcha
Route::group(array('prefix' => 'captcha'), function()
{
    Route::get('start/{howmany}', array('as' => 'captcha/start', 'uses'=>'CaptchaController@start'));
    Route::get('audio/{type?}', array('as' => 'captcha/audio', 'uses'=>'CaptchaController@audio'));
    Route::get('image/{index?}', array('as' => 'captcha/image', 'uses'=>'CaptchaController@image'));
});


require(app_path('routes_redirects.php'));
