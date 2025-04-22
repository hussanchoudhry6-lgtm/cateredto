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
        $onClearDayID = 61;
        $type = $this->getAttribute('type');
        $year = $this->getAttribute('year');

        switch (strtolower($type))
        {
            case 'summer':
                $specialCase = false;
                $specialCasePanache = false;
                $specialCaseNew = false;
                if (isset($this->property->id) && $this->property->id == $onClearDayID) {
                    $specialCase = true;
                }
                if (isset($this->property->id) && $this->property->id == 45) {
                    $specialCasePanache = true;
                }

                if (isset($this->property->id) && ($this->property->id == 69 || $this->property->id == 68 || $this->property->id == 70 || $this->property->id == 67)) {
                    $specialCaseNew = true;
                }

                if($specialCase) {
                    return $year == date("Y") ? "Apr 21st ". ($year) ." to Dec 15th ". ($year) : "Apr 14th ".($year)." to Dec 16th ".($year) ;
                } else if($specialCaseNew) {
                    return $year == date("Y") ? "Apr 15th ". ($year) ." to Dec 16th ". ($year) : "May 16th ".($year)." to Dec 16th ".($year) ;
                } else if($specialCasePanache) {
                    return $year == date("Y") ? "May 1st ". ($year) ." to Nov 20th ". ($year) : "May 1st ".($year)." to Nov 20th ".($year) ;
                } else {
                    return $year == date("Y") ? "May 3rd ". ($year) ." to Dec 16th ". ($year) : "May 3rd ".($year)." to Dec 16th ".($year) ;
                }
            case 'winter':
                $specialCase = false;
                $specialCaseNew = false;
                $specialCasePanache = false;
                if (isset($this->property->id) && $this->property->id == $onClearDayID) {
                    $specialCase = true;
                }
                if (isset($this->property->id) && $this->property->id == 45) {
                    $specialCasePanache = true;
                }
                if (isset($this->property->id) && ($this->property->id == 69 || $this->property->id == 68 || $this->property->id == 70 || $this->property->id == 67)) {
                    $specialCaseNew = true;
                }
                if($specialCase) {
                    return $year == date("Y") ? "Jan 16th ".($year)." to Apr 20th ".($year) : "Jan 6th ".($year)." to Apr 20th ".($year) ;
                } else if($specialCaseNew) {
                    return $year == date("Y") ? "Jan 4th ". ($year) ." to Apr 14th ". ($year) : "Jan 4th ".($year)." to May 15th ".($year) ;
                } else if($specialCasePanache) {
                    return $year == date("Y") ? "Nov 21st ". ($year) ." to Apr 30th ". ($year + 1) : "Nov 21st ".($year)." to Apr 30th ".($year + 1) ;
                } else {
                    return $year == date("Y") ? "Jan 5th ".($year)." to May 2nd ".($year) : "Jan 5th ".($year)." to May 2nd ".($year) ;
                }
            case 'thanksgiving':
                // $specialCaseNew = false;
                // if (isset($this->property->id) && ($this->property->id == 69 || $this->property->id == 68 || $this->property->id == 70 || $this->property->id == 67)) {
                //     $specialCaseNew = true;
                // }
                // if($specialCaseNew) {
                //     return "Nov 23rd " . ($year + 1) . " to Nov 30th " . ($year + 1);
                // } else {
                //     return "Nov 23rd " . ($year) . " to Nov 30th " . ($year);
                // }
                return "Nov 22th " . ($year) . " to Nov 29th " . ($year);
            case 'christmas/new years':
                $specialCaseNew = false;
                $specialCasePanache = false;
                if (isset($this->property->id) && ($this->property->id == 69 || $this->property->id == 68 || $this->property->id == 70 || $this->property->id == 67)) {
                    $specialCaseNew = true;
                }
                if (isset($this->property->id) && $this->property->id == 45) {
                    $specialCasePanache = true;
                }
                if($specialCaseNew) {
                    return "Dec 17th $year to Jan 3rd " . ($year + 1);
                } else if($specialCasePanache) {
                    return "Dec 18th $year to Jan 6th " . ($year + 1);
                } else {
                    return "Dec 17th $year to Jan 4th " . ($year + 1);
                }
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
