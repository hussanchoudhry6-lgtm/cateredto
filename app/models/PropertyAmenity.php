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

    protected static $amenitiesMap = array(
        'Private Pool' => 'Pool',
        'Spa/Jacuzzi' => 'Spa',
        'Air Conditioning' => 'Full Air Conditioning',
        'Screened Porch' => 'A/C Bedrooms',
        'Suitable for Children' => 'Suitable for Children',
        'Outside Shower' => 'Outside Shower',
    );


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
