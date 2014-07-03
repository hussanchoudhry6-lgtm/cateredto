<?php

use Designwerk\Common\ResourceController;

class PropertyController extends ResourceController
{


    public function __construct(Property $model)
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
        $models = Property::with(array(
                    'picList' => function($query) {
                        $query->select('property_id', 'thumbURL', 'intWidth', 'intHeight')
                                ->groupBy('property_id');
                    }
                ))
                ->select('id', 'strPropId', 'strName', 'dblBeds', 'dblBaths', 'intOccu')
                ->orderBy('strName')
                ->get();

        return Response::json($models);
    }

    public function show($id)
    {
        $model = Property::where('strPropId', $id)
                ->with(
                    'picList',
                    'propertyAmenities',
                    'nonAvailDates',
                    'seasonRates',
                    'minNightsInfo',
                    'turnDayInfo',
                    'reviews'
                )->firstOrFail();

        return Response::json($model);
    }


}
