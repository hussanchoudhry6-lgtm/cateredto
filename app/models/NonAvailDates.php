<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class NonAvailDates extends UniqueRefModel
{
    protected $table = 'non_avail_dates';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('property_id', 'dtFromDate', 'dtToDate');


    public function property()
    {
        return $this->belongsTo('Property');
    }

    public function setDtFromDateAttribute($value)
    {
        $date = new DateTime($value);
        $this->attributes['dtFromDate'] = $date->format('Y-m-d');
    }

    public function setDtToDateAttribute($value)
    {
        $date = new DateTime($value);
        $this->attributes['dtToDate'] = $date->format('Y-m-d');
    }
}
