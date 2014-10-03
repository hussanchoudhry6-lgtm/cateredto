<?php

use Designwerk\Common\ResourceController;
use Designwerk\Common\AlertException;

class PropertyController extends ResourceController
{
    /**
     * If set, will re-sort the models after query using this callback
     * @var Closure
     */
    protected $resort = null;


    /**
     *
     */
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
        $query = Property::vague();

        // Apply any search filters to the query
        $this->filter($query, Input::all());

        $models = $query->get();

        // Workaround !!!
        // Can anyone get laravel collection sort to work?
        $arr = $models->toArray();
        if ($this->resort) {
            usort($arr, $this->resort);
        }

        $show = [];
        foreach ($arr as $prop) {
            if (!isset($prop['first_pic']) || !empty($prop['rates'])) {
                continue;
            }

            $show[] = $prop;
        }

        return Response::json($show);
    }

    /**
     * Show all info for one property
     */
    public function show($id)
    {
        $model = Property::detailed()
                ->where('slug', $id)
                ->firstOrFail();

        $model->standard_amenities = StandardAmenity::select('name')->get();

        $model->global_specials = Special::live()
                ->where('all_properties', 1)
                ->basicFields()
                ->get();

        return $model;
    }

    /**
     * Get all options available in search
     */
    public function searchOptions()
    {
        return array(
            'amenities' => Amenity::distinct()->select('strName')->orderBy('strName')->get()->lists('strName'),
            'locations' => Property::distinct()->select('strArea')->orderBy('strArea')->get()->lists('strArea'),
        );
    }

    /**
     * Get a number of random images
     */
    public function randomImages()
    {
        $number = Input::get('n', 3);

        $pics = PictureInfo::random($number)
                ->get();

        return $pics;
    }

    /**
     * Given an associative array of filters, add conditions to the query
     */
    protected function filter($query, $input)
    {
        $this->filterLocation($query, $input);
        $this->filterBedsAndBaths($query, $input);
        $this->filterOccupants($query, $input);
        $this->filterAmenities($query, $input);
        $this->filterAvailability($query, $input);
        $this->filterFavorites($query, $input);
        $this->applySort($query, $input);
    }

    protected function filterLocation($query, $input)
    {
        if (isset($input['location'])) {
            $query->where('strArea', $input['location']);
        }
    }

    protected function filterBedsAndBaths($query, $input)
    {
        if (isset($input['beds']) && is_numeric($input['beds'])) {
            $query->where('dblBeds', '>=', intval($input['beds']));
        }

        if (isset($input['baths']) && is_numeric($input['baths'])) {
            $query->where('dblBaths', '>=', intval($input['baths']));
        }
    }

    protected function filterOccupants($query, $input)
    {
        $occupiers = 0;
        $occupiers += isset($input['adults']) ? intval($input['adults']) : 0;
        $occupiers += isset($input['children']) ? intval($input['children']) : 0;
        if ($occupiers > 0) {
            $query->where('intOccu', '>=', $occupiers);
        }
    }

    protected function filterAmenities($query, $input)
    {
        if (!empty($input['amenities'])) {
            $amenities = explode(',', $input['amenities']);

            foreach ($amenities as $am) {
                $query->whereHas('propertyAmenities', function($query) use ($am) {
                    $query->where('strName', $am);
                });
            }
        }
    }

    protected function filterAvailability($query, $input)
    {
        $hasCheckin  = $this->isDate($input['checkin']);
        $hasCheckout = $this->isDate($input['checkout']);
        if ($hasCheckin || $hasCheckout) {

            if (!$hasCheckin || !$hasCheckout) {
                throw new AlertException('You must choose both arrival and departure dates to filter by availability.');
            }

            if ($input['checkin'] >= $input['checkout']) {
                throw new AlertException('Departure date must be after arrival date.');
            }

            $query->available($input['checkin'], $input['checkout']);
        }
    }

    protected function filterFavorites($query, $input)
    {
        if (!empty($input['favorites'])) {
            $query->has('favorite');
        }
    }

    protected function applySort($query, $input)
    {
        if (isset($input['sort']) && preg_match('/^\w+( (asc|desc))?$/', $input['sort'])) {

            // Split the sort argument into field and direction
            $parts = explode(' ', $input['sort']);
            if (!isset($parts[1])) {
                $parts[1] = 'asc';
            }

            if ($parts[0] == 'lowestRate') {
                // For the lowest rate sort we will sort in PHP not SQL
                $desc = $parts[1] != 'asc';
                $this->resort = function($a, $b) use ($desc)
                {
                    $cmp = $a['lowestRate'] < $b['lowestRate'] ? -1 : 1;
                    return $desc ? -$cmp : $cmp;
                };
            } else {
                // Sort by SQL
                $query->orderBy($parts[0], $parts[1]);
            }
        }
        else {
            // Default sort
            $query->orderBy('strName');
        }
    }

    protected function isDate(& $val)
    {
        return isset($val) && preg_match('/^\d\d\d\d\-\d\d\-\d\d$/', $val);
    }
}
