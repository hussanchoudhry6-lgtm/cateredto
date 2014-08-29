<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class MinNightsInfo extends UniqueRefModel
{
    protected $table = 'min_nights_info';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('property_id', 'dtBeginDate', 'dtEndDate');


    public function property()
    {
        return $this->belongsTo('Property');
    }

    public function setDtBeginDateAttribute($value)
    {
        $date = new DateTime($value);
        $this->attributes['dtBeginDate'] = $date->format('Y-m-d');
    }

    public function setDtEndDateAttribute($value)
    {
        $date = new DateTime($value);
        $this->attributes['dtEndDate'] = $date->format('Y-m-d');
    }
}
