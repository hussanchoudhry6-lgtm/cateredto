<?php

use Designwerk\Common\ResourceController;

class PageController extends ResourceController
{
    public function __construct(Page $model)
    {
        parent::__construct($model);
    }

    /**
     * Display a simple listing of the resources
     *
     * @return Response
     */
    public function index()
    {
        $models = Page::vague()->get();

        return $models;
    }

    /**
     * Show all info for one page
     */
    public function show($id)
    {
        $model = Page::where('slug', $id)
                ->firstOrFail();

        $model->setAppends(['links']);

        return Response::json($model);
    }
}
