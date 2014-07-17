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
        $query = Property::with(array(
                    'pictures' => function($query) {
                        $query->select('property_id', 'thumbURL', 'intWidth', 'intHeight')
                                ->orderBy('id', 'desc')
                                ->groupBy('property_id');
                    },
                    'specialsCount' => function($query) {

                    }
                ))
                ->select('id', 'strPropId', 'strName', 'dblBeds', 'dblBaths', 'intOccu')
                ->orderBy('strName');

        $this->filter($query, Input::all());
        $models = $query->get();

        return Response::json($models);
    }

    public function show($id)
    {
        $model = Property::where('strPropId', $id)
                ->with(
                    'pictures',
                    'floorplan',
                    'propertyAmenities',
                    'nonAvailDates',
                    'seasonRates',
                    'minNightsInfo',
                    'turnDayInfo',
                    'reviews',
                    'specials'
                )->firstOrFail();

        return Response::json($model);
    }

    protected function filter($query, $input)
    {
        if (isset($input['beds']) && is_numeric($input['beds'])) {
            $query->where('dblBeds', '>=', intval($input['beds']));
        }

        if (isset($input['baths']) && is_numeric($input['baths'])) {
            $query->where('dblBaths', '>=', intval($input['baths']));
        }

        $occupiers = 0;
        $occupiers += isset($input['adults']) ? intval($input['adults']) : 0;
        $occupiers += isset($input['children']) ? intval($input['children']) : 0;
        if ($occupiers > 0) {
            $query->where('intOccu', '>=', $occupiers);
        }

        if (!empty($input['amenities'])) {
            $amenities = explode(',', $input['amenities']);

            foreach ($amenities as $am) {
                $query->whereHas('propertyAmenities', function($query) use ($am) {
                    $query->where('strName', $am);
                });
            }
        }
    }

}
