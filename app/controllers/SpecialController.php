<?php

use Designwerk\Common\ResourceController;

class SpecialController extends ResourceController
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
        $models = SpecialsInfo::with(array(
                    'property' => function($query) {
                        $query->vague();
                    }
                ))
                ->orderBy('dtExpDate', 'desc')
                ->get();

        return Response::json($models);
    }


}
