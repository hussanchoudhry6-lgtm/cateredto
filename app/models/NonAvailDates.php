<?php

class NonAvailDates extends Eloquent
{
    protected $table = 'non_avail_dates';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
