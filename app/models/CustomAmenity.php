<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class CustomAmenity extends Eloquent
{
    protected $table = 'custom_amenities';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
