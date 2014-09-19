<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class StartupInfo extends UniqueRefModel
{
    protected $table = 'startup_info';
    protected $fillable = array('id', 'strName', 'dMinStartDate', 'dMaxStartDate', 'intMinStay', 'intMaxstay', 'intMaxBeds');
    protected $hidden = array();
    protected $uniqueKey = array('id');


    public function scopeVague($query)
    {
        $query->select('strName', 'dMinStartDate', 'dMaxStartDate');
    }
}
