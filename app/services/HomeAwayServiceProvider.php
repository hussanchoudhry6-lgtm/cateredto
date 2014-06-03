<?php

use Illuminate\Support\ServiceProvider;

class HomeAwayServiceProvider extends ServiceProvider
{
    public function register()
    {
        App::bindShared('homeaway.api', function() {
            return App::make('HomeAwayAPI');
        });
    }
}
