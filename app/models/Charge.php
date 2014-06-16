<?php

class Charge extends Eloquent
{
    protected $guarded = array('id');
    protected $hidden = array();


    public function booking()
    {
        $this->belongsTo('Booking');
    }
}
