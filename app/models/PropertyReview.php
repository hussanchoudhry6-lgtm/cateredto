<?php

class PropertyReview extends Eloquent
{
    protected $table = 'reviews';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
