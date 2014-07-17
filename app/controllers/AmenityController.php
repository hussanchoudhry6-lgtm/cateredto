<?php

use Designwerk\Common\ResourceController;

class AmenityController extends ResourceController
{


    public function __construct(PropertyAmenity $model)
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
        $models = PropertyAmenity::select('strName')->distinct()->get();

        return Response::json($models);
    }


}
