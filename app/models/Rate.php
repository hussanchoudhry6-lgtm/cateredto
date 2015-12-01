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
            return "Apr 16th ". ($year + 1) ." to Dec 17th ". ($year + 1);

            case 'winter':
            return "Jan 4th ".($year)." to Apr 15th ".($year);

            case 'thanksgiving':
            return "Nov 22nd $year to Nov 29th $year";

            case 'christmas/new years':
            return "Dec 17th $year to Jan 4th " . ($year + 1);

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
