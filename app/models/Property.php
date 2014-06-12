<?php

class Property extends Eloquent
{
    protected $table = 'properties';
    protected $guarded = array('id', 'links');
    protected $hidden = array();
    protected $appends = array('links');


    public function getLinksAttribute()
    {
        return array(
            'show' => URL::route('properties.show', array('strId' => $this->attributes['strPropId'])),
        );
    }

    public function firstPic()
    {
        return $this->hasMany('PictureInfo')->first();
    }

    public function picList()
    {
        return $this->hasMany('PictureInfo');
    }

    public function stayUSAAttributes()
    {
        return $this->hasMany('PropertyAttribute');
    }

    public function seasonRates()
    {
        return $this->hasMany('SeasonRates');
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
}
