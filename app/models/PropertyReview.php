<?php

class PropertyReview extends UniqueRefModel
{
    protected $table = 'reviews';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('property_id', 'intReviewID');


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
