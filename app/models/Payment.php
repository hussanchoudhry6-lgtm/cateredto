<?php

class Payment extends Eloquent
{
    protected $guarded = array('id');
    protected $hidden = array();


    public function booking()
    {
        $this->belongsTo('Booking');
    }
}
