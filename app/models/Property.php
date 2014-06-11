<?php

class Property extends Eloquent
{
    protected $table = 'properties';
    protected $guarded = array('id', 'links');
    protected $appends = array('links');


    public function getLinksAttribute()
    {
        return array(
            'show' => URL::route('properties.show', array('strId' => $this->attributes['strId'])),
        );
    }
}
