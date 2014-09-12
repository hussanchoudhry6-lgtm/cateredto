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
        $models = Special::vague()->get();
        $this->setAppends($models, ['links']);

        return $models;
    }

    public function show($id)
    {
        return Special::detailed()
                ->where('slug', $id)
                ->firstOrFail();
    }

}
