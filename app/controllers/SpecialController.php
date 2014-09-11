<?php

use Designwerk\Common\ResourceController;

class SpecialController extends ResourceController
{


    public function __construct(Special $model)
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
        $models = Special::vague()
                ->orderBy('book_thru', 'asc')
                ->with('properties')
                ->get();

        return Response::json($models);
    }


}
