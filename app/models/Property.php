<?php

class Property extends UniqueRefModel
{
    protected $table = 'properties';
    protected $guarded = array('id', 'links');
    protected $hidden = array();
    protected $appends = array('links');
    protected $uniqueKey = array('strPropId');


    public function getLinksAttribute()
    {
        return array(
            'show' => URL::route('properties.show', array('strId' => $this->attributes['strPropId'])),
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
