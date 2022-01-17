<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class Property extends UniqueRefModel
{
    protected $table = 'properties';
    protected $fillable = array(
        'strPropId',
        'strName',
        'slug',
        'strAddress1',
        'strAddress2',
        'strCity',
        'strState',
        'strLocation',
        'strCountry',
        'strZip',
        'strPhone',
        'strDesc',
        'dblBeds',
        'dblBaths',
        'strTurnDay',
        'strUnitType',
        'strComplex',
        'strArea',
        'strType',
        'intOccu',
        'dblRate',
        'strPropertyHeadLine',
        'strMapRef',
        'dblLongitude',
        'dblLatitude',
        'intDefaultMapZoomLevel',
        'dblAvgRating',
        'strDescPlainText',
    );
    protected $hidden = array('dblLongitude', 'dblLatitude', 'rates', 'hiddenSpecials', 'propertySpecials');
    protected $appends = array('coords', 'lowestRate', 'dblBeds', 'dblBaths');
    protected $uniqueKey = array('strPropId');


    public function getSlugAttribute()
    {
        if (!empty($this->attributes['slug'])) {
            return $this->attributes['slug'];
        }

        $sanitized = isset($this->attributes['strName']) ? $this->attributes['strName'] : '';
        $sanitized = preg_replace('/[^\w\s\-]/', '', $sanitized);
        $sanitized = preg_replace('/[\s\-]+/', '-', $sanitized);
        $sanitized = strtolower($sanitized);

        return $sanitized;
    }

    public static function boot()
    {
        parent::boot();

        self::creating(function($page)
        {
            $page->attributes['slug'] = $page->getSlugAttribute();
        });
    }

    /**
     * Index info, return as little data as possible please!
     */
    public function scopeVague($query)
    {
        $query->select('properties.id', 'strPropId', 'strName', 'slug', 'dblBeds', 'dblBaths', 'intOccu', 'dblLongitude', 'dblLatitude', 'strDesc')
                ->with('firstPic', 'rates', 'specialsCount');
    }

    /**
     * All information about a property
     */
    public function scopeDetailed($query)
    {
        $query->with(
            'pictures',
            'floorplan',
            'propertyAmenities',
            'customAmenities',
            'nonAvailDates',
            'pricing',
            'specials',
            'favorite'
        )->with(array(
            'reviews' => function($query) {
                $query->forProperty();
            }
        ));
    }

    /**
     * Filter the query by availability
     */
    public function scopeAvailable($query, $checkin, $checkout)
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

    public function getMetaAttribute()
    {
        $images = [];
        for ($i = 0; $i < 3; $i++) {
            if (isset($this->picList[$i])) {
                $images[] = [
                    'url' => asset($this->picList[$i]->largeURL),
                    'type' => 'image/jpeg',
                    'width' => $this->picList[$i]->intWidth,
                    'height' => $this->picList[$i]->intHeight,
                ];
            }
        }

        array_splice($images, 1, 0, [Config::get('seo.logo')]);

        return [
            'title' => $this->strName,
            'description' => metaTruncate($this->strDesc, 160),
            'keywords' => metaTruncate($this->strDesc, 160),
            'ogUrl' => url("/#!/{$this->slug}"),
            'ogImages' => $images,
        ];
    }

    public function getCoordsAttribute()
    {
        if (!isset($this->attributes['dblLatitude']) || !isset($this->attributes['dblLongitude'])) {
            return null;
        }

        return array(
            'latitude'  => $this->attributes['dblLatitude'],
            'longitude' => $this->attributes['dblLongitude'],
        );
    }

    public function getDblBedsAttribute()
    {
        if (!isset($this->attributes['dblBaths'])) {
            return null;
        }

        return floatval($this->attributes['dblBeds']);
    }

    public function getDblBathsAttribute()
    {
        if (!isset($this->attributes['dblBaths'])) {
            return null;
        }

        return floatval($this->attributes['dblBaths']);
    }

    public function picList()
    {
        return $this->hasMany('PictureInfo');
    }

    public function pictures()
    {
        return $this->picList()
                ->standard()
                ->floorplan(false)
                ->orderBy('picture_num');
    }

    public function firstPic()
    {
        return $this->hasOne('PictureInfo')
                ->standard()
                ->floorplan(false)
                ->orderBy('picture_num');
    }

    public function floorplan()
    {
        return $this->hasOne('PictureInfo')
                ->standard()
                ->floorplan(true);
    }

    /**
     * This is hidden in json
     */
    public function rates()
    {
        return $this->hasMany('Rate');
    }

    /**
     * This is visible in json
     */
    public function pricing()
    {
        return $this->rates()
                ->orderBy('year')
                ->orderByRaw("FIELD(`type`, 'Winter' 'Summer', 'Thanskgiving', 'Christmas/New Years')");
    }

    public function getLowestRateAttribute()
    {
        $min = null;
        $check = ['rate_2', 'rate_4', 'rate_6', 'rate_8', 'rate_10', 'rate_12'];
        foreach ($this->rates as $rate) {
            foreach ($check as $field) {
                if (!empty($rate->$field) && ($min == null || $rate->$field < $min)) {
                    $min = $rate->$field;
                }
            }
        }

        return $min;
    }

    public function nonAvailDates()
    {
        return $this->hasMany('NonAvailDates');
    }

    public function attributes()
    {
        return $this->hasMany('Amenity');
    }

    public function propertyAmenities()
    {
        return $this->hasMany('Amenity')
                ->select('property_id', 'strName');
    }

    public function customAmenities()
    {
        return $this->hasMany('CustomAmenity')
                ->select('property_id', 'description', 'order')->orderBy('order');
    }

    public function reviews()
    {
        return $this->hasMany('PropertyReview');
    }

    public function specials()
    {
        return $this->hiddenSpecials()
                ->where('all_properties', false);
    }

    public function hiddenSpecials()
    {
        return $this->belongsToMany('Special');
    }

    public function propertySpecials()
    {
        return $this->hasMany('PropertySpecial');
    }

    public function specialsCount()
    {
        return $this->hasOne('PropertySpecial')
                ->groupBy('property_id')
                ->select('property_id', DB::raw('count(*) as count'));
    }

    public function favorite()
    {
        return $this->hasOne('Favorite')->mine()
                ->select('id', 'property_id');
    }

}
