<?php

class SpecialsInfo extends UniqueRefModel
{
    protected $table = 'specials';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $uniqueKey = array('intSplId');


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
