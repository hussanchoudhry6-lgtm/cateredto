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
    return Redirect::to('app');
});

Route::resource('properties', 'PropertyController', array(
    'only' => array('index', 'show'),
));
Route::resource('bookings', 'BookingController', array(
    'only' => array('show', 'store', 'update'),
));
Route::resource('payments', 'PaymentController', array(
    'only' => array('store'),
));

Route::get('test/env', 'TestController@env');
Route::get('test/schema', 'TestController@schema');
Route::get('test/seed', 'TestController@seed');
Route::get('test/{method}', 'TestController@test');
