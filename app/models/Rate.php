<?php

class Rate extends Eloquent
{
    protected $guarded = array('id');
    protected $hidden = array();
    protected $appends = array('dates', 'isHoliday');


    public function property()
    {
        return $this->belongsTo('Property');
    }

    public function getDatesAttribute()
    {
        $type = $this->getAttribute('type');
        $year = $this->getAttribute('year');

        switch (strtolower($type))
        {
            case 'summer':
            return "Apr 16th ". ($year) ." to Dec 17th ". ($year);

            case 'winter':
            return "Jan 4th ".($year)." to Apr 15th ".($year);

            case 'thanksgiving':
            return "Nov 20th " . ($year + 1) . " to Nov 26th " . ($year + 1);

            case 'christmas/new years':
            return "Dec 17th $year to Jan 3rd " . ($year + 1);

            case 'presidents day':
            return "Feb 14th $year to Feb 21st $year";

            default:
                return "";
        }
    }

    public function getIsHolidayAttribute()
    {
        return in_array($this->type, ['Thanksgiving', 'Christmas/New Years', 'Presidents Day']);
    }
}
