<?php

use Illuminate\Support\Facades\Facade;

class HomeAwayFacade extends Facade
{
    public static function getFacadeAccessor()
    {
        return 'homeaway.api';
    }
}
