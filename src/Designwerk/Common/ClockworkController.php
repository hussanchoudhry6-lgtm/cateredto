<?php

namespace Designwerk\Common;

use \BaseController;

class ClockworkController extends BaseController
{
    public function __construct()
    {
        $this->beforeFilter(function()
        {
            Event::fire('clockwork.controller.start');
        });

        $this->afterFilter(function()
        {
            Event::fire('clockwork.controller.end');
        });
    }
}
