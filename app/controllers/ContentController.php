<?php

use Designwerk\Common\ClockworkController;

class ContentController extends ClockworkController
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }


    public function show($id)
    {
        $content = Content::where('name', $id)->firstOrFail();

        return Response::make($content->value, 200);
    }
}
