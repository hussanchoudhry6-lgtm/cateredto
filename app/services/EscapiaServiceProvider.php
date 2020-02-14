<?php

use Illuminate\Support\ServiceProvider;

class EscapiaServiceProvider extends ServiceProvider
{
    public function register()
    {
        App::bindShared('escapia.api', function() {
            return App::make('EscapiaAPI');
        });
    }
}
