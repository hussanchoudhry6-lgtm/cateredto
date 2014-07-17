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
                        $query->select('id', 'strPropId', 'strName', 'dblBeds', 'dblBaths', 'intOccu')
                                ->with(array(
                                'picList' => function($query) {
                                    $query->select('property_id', 'thumbURL', 'intWidth', 'intHeight')
                                            ->groupBy('property_id');
                                }));
                    }
                ))
                ->orderBy('dtExpDate', 'desc')
                ->get();

        return Response::json($models);
    }


}
