<?php

class Property extends UniqueRefModel
{
    protected $table = 'properties';
    protected $guarded = array('id', 'links');
    protected $hidden = array('dblLongitude', 'dblLatitude');
    protected $appends = array('coords');
    protected $uniqueKey = array('strPropId');


    public function getLinksAttribute()
    {
        return array(
            'show' => URL::route('properties.show', array('strId' => $this->attributes['strPropId'])),
        );
    }

    public function getCoordsAttribute()
    {
        return array(
            'latitude'  => $this->attributes['dblLatitude'],
            'longitude' => $this->attributes['dblLongitude'],
        );
    }

    // public function getDblBedsAttribute()
    // {
    //     return floatval($this->attributes['dblBeds']);
    // }

    // public function getDblBathsAttribute()
    // {
    //     return floatval($this->attributes['dblBaths']);
    // }

    public function picList()
    {
        return $this->hasMany('PictureInfo');
    }

    public function pictures()
    {
        return $this->picList()->where('strImageName', 'not like', 'P|Floorplan');
    }

    public function floorplan()
    {
        return $this->hasOne('PictureInfo')->where('strImageName', 'like', 'P|Floorplan');
    }

    public function seasonRates()
    {
        return $this->hasMany('SeasonRates');
    }

    public function seasonAddons()
    {
        return $this->hasMany('SeasonAddons');
    }

    public function nonAvailDates()
    {
        return $this->hasMany('NonAvailDates');
    }

    public function minNightsInfo()
    {
        return $this->hasMany('MinNightsInfo');
    }

    public function propertyAmenities()
    {
        return $this->hasMany('PropertyAmenity');
    }

    public function turnDayInfo()
    {
        return $this->hasMany('TurnDay');
    }

    public function reviews()
    {
        return $this->hasMany('PropertyReview');
    }

    public function specials()
    {
        return $this->hasMany('SpecialsInfo', 'strPropId', 'strPropId');
    }

    public function specialsCount()
    {
        return $this->hasOne('SpecialsInfo', 'strPropId', 'strPropId')
                ->selectRaw('strPropId, count(*) as count')
                ->groupBy('strPropId');
    }

    public function getHasSpecialAttribute()
    {
        return $this->countSpecialsRelation->count > 0;
    }
}
