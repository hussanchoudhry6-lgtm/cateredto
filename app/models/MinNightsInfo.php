<?php

class MinNightsInfo extends Eloquent
{
    protected $table = 'min_nights_info';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
