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
        return Special::vague()->get();
    }

    public function show($id)
    {
        return Special::detailed()
                ->where('slug', $id)
                ->firstOrFail();
    }

}
