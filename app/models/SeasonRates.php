<?php

class SeasonRates extends Eloquent
{
    protected $table = 'season_rates';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
