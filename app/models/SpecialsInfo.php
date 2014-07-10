<?php

class SpecialsInfo extends Eloquent
{
    protected $table = 'specials';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property', 'strPropId', 'strPropId');
    }

    public function setStrPropNameAttribute() { }
    public function setStrCityAttribute() { }
    public function setStrAreaAttribute() { }
    public function setStrTypeAttribute() { }
    public function setHasSpecialAttribute() { }
    public function setIntBedsAttribute() { }
    public function setIntBathsAttribute() { }
    public function setIntOccuAttribute() { }
    public function setObjPicInfoAttribute() { }
}
