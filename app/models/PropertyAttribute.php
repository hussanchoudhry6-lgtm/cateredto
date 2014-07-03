<?php

class PropertyAttribute extends Eloquent
{
    protected $table = 'attributes';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
