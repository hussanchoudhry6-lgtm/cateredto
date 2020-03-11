<?php

use Illuminate\Support\Facades\Facade;

class EscapiaFacade extends Facade
{
    public static function getFacadeAccessor()
    {
        return 'escapia.api';
    }
}
