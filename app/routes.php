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
    return 'choose somewhere';
});

Route::resource('properties', 'PropertyController');
Route::get('properties/{strId}/availability', array(
    'as' => 'properties.availability',
    'uses' => 'PropertyController@availability',
));

Route::get('test/env', 'TestController@env');
Route::get('test/{method}', 'TestController@test');
