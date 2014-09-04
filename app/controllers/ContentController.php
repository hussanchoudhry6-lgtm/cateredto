<?php

use Designwerk\Common\ClockworkController;

class ContentController extends ClockworkController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function show($id)
    {
        $content = Content::where('name', $id)->firstOrFail();

        return Response::make($content->value, 200);
    }
}
