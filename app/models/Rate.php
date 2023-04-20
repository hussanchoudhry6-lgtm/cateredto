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
            return $year == date("Y") ? "Apr 15th ". ($year) ." to Dec 16th ". ($year) : "Apr 14th ".($year)." to Dec 16th ".($year) ;

            case 'winter':
            return $year == date("Y") ? "Jan 4th ".($year)." to Apr 14th ".($year) : "Jan 7th ".($year)." to Apr 13th ".($year) ;

            case 'thanksgiving':
            return "Nov 18th " . ($year) . " to Nov 24th " . ($year);

            case 'christmas/new years':
            return "Dec 17th $year to Jan 6th " . ($year + 1);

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
