<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class PropertySpecial extends Eloquent
{
    protected $table = 'property_special';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }

    public function special()
    {
        return $this->belongsTo('Property');
    }
}
