<?php

use Designwerk\Common\ResourceController;

class PageController extends ResourceController
{


    public function __construct(Page $model)
    {
        parent::__construct($model);
    }

    /**
     * Show all info for one page
     */
    public function show($id)
    {
        $model = Page::where('slug', $id)
                ->firstOrFail();

        return Response::json($model);
    }
}
