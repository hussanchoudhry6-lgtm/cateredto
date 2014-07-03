<?php

class PropertyReview extends Eloquent
{
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
