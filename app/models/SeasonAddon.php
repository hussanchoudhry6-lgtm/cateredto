<?php

class SeasonAddons extends UniqueRefModel
{
    protected $table = 'season_addons';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('property_id', 'strAddonName', 'dtBookDateFrom', 'dtBookDateTo');


    public function property()
    {
        return $this->belongsTo('Property');
    }

    public function setDtBookDateFromAttribute($value)
    {
        $date = new DateTime($value);
        $this->attributes['dtBookDateFrom'] = $date->format('Y-m-d');
    }

    public function setDtBookDateToAttribute($value)
    {
        $date = new DateTime($value);
        $this->attributes['dtBookDateTo'] = $date->format('Y-m-d');
    }
}
