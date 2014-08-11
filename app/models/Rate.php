<?php

class Rate extends Eloquent
{
    protected $guarded = array('id');
    protected $hidden = array();
    protected $appends = array('description', 'isHoliday');


    public function property()
    {
        return $this->belongsTo('Property', 'strPropId', 'strPropId');
    }

    public function getDescriptionAttribute()
    {
        $type = $this->getAttribute('type');
        $year = $this->getAttribute('year');

        switch (strtolower($type))
        {
            case 'winter':
                return "$type $year (Jan 5th $year to Apr 10th $year)";

            case 'summer':
                return "$type $year (Apr 12th $year to Dec 16th $year)";

            case 'thanksgiving':
                return "$type $year (Nov 22nd $year to Nov 29th $year)";

            case 'christmas/new years':
                return "$type (Dec 17th $year to Jan 4th " . ($year + 1) . ")";

            default:
                return "";
        }
    }

    public function getIsHolidayAttribute()
    {
        return in_array($this->attributes['type'], ['Thanksgiving', 'Christmas/New Years']);
    }
}
