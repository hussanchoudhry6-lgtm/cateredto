<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class StandardAmenity extends UniqueRefModel
{
    protected $table = 'standard_amenities';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('strName');


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
