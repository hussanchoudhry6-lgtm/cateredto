<?php

class SeasonRates extends UniqueRefModel
{
    protected $table = 'season_rates';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('property_id', 'strChargeBasis', 'dtBeginDate', 'dtEndDate');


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
