<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class PropertyAmenity extends UniqueRefModel
{
    protected $table = 'amenities';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('property_id', 'strName');


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
