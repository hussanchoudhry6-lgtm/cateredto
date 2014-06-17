<?php

namespace Designwerk\Common;

use \BaseController;
use \Event;

class ClockworkController extends BaseController
{
    /**
     * This first clockwork events (useful for viewing your database queries)
     * Install the Clockwork chrome extension
     */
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
