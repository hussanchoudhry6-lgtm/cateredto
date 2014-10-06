<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class PropertyReview extends UniqueRefModel
{
    protected $table = 'reviews';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('property_id', 'intReviewID');


    /**
     * Show two random reviews that have been approved for the homepage
     */
    public function scopeHome($query)
    {
        $query->useful()
                ->where('show_on_homepage', 1)
                ->orderBy(DB::raw('rand()'))
                ->limit(2);
    }

    public function scopeForProperty($query)
    {
        $query->useful()
                ->where('show_on_property', 1)
                ->orderBy(DB::raw('rand()'))
                ->limit(5);
    }

    public function scopeUseful($query)
    {
        $query->select('id', 'property_id', 'strPropId', 'strReview', 'strTitle', 'dblRating', 'strDisplayName');
    }

    public function property()
    {
        return $this->belongsTo('Property');
    }
}
