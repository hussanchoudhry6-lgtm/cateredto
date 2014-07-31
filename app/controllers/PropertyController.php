<?php

use Designwerk\Common\ResourceController;
use Designwerk\Common\AlertException;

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
                        $query->select('property_id', 'thumbURL')
                                ->orderBy('id', 'desc')
                                ->groupBy('property_id');
                    },
                    'specialsCount' => function($query) {

                    }
                ))
                ->select('id', 'strPropId', 'strName', 'dblBeds', 'dblBaths', 'intOccu', 'dblLongitude', 'dblLatitude');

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

        $hasCheckin  = $this->isDate($input['checkin']);
        $hasCheckout = $this->isDate($input['checkout']);
        if ($hasCheckin || $hasCheckout) {

            if (!$hasCheckin || !$hasCheckout) {
                throw new AlertException('You must choose both arrival and departure dates to filter by availability.');
            }

            if ($input['checkin'] >= $input['checkout']) {
                throw new AlertException('Departure date must be after arrival date.');
            }

            $this->filterByAvailableDates($query, $input['checkin'], $input['checkout']);
        }

        if (isset($input['sort']) && preg_match('/^\w+( (asc|desc))?$/', $input['sort'])) {
            $parts = explode(' ', $input['sort']);
            if (!isset($parts[1])) {
                $parts[1] = 'asc';
            }
            $query->orderBy($parts[0], $parts[1]);
        }
        else {
            $query->orderBy('strName');
        }
    }

    protected function isDate(& $val)
    {
        return isset($val) && preg_match('/^\d\d\d\d\-\d\d\-\d\d$/', $val);
    }

    protected function filterByAvailableDates($query, $checkin, $checkout)
    {
        $query->has('nonAvailDates', '=', 0, 'and', function($query) use ($checkin, $checkout)
        {
            $query->whereNested(function($query) use ($checkin, $checkout)
            {
                $query->whereNested(function($query) use ($checkin, $checkout)
                {
                    $query->where('dtFromDate', '>=', $checkin)
                            ->where('dtFromDate', '<', $checkout);
                });

                $query->whereNested(function($query) use ($checkin, $checkout)
                {
                    $query->where('dtToDate', '>', $checkin)
                            ->where('dtToDate', '<=', $checkout);
                }, 'or');

                $query->whereNested(function($query) use ($checkin, $checkout)
                {
                    $query->where('dtFromDate', '<=', $checkin)
                            ->where('dtToDate', '>=', $checkout);
                }, 'or');
            });
        });
    }

}
