<?php

use Illuminate\Database\Eloquent\Collection;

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
                        $query->select('property_id', 'strURL', 'intWidth', 'intHeight')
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
                ->with('picList', 'stayUSAAttributes', 'nonAvailDates')
                ->firstOrFail();

        return Response::json($model);
    }


}
