<?php

class PropertyAmenity extends Eloquent
{
    protected $table = 'amenities';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
