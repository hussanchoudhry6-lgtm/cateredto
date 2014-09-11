<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class Payment extends Eloquent
{
    protected $guarded = array('id');
    protected $hidden = array();


    public function booking()
    {
        $this->belongsTo('Booking');
    }
}
