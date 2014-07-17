<?php

class PictureInfo extends UniqueRefModel
{
    protected $table = 'pictures';
    protected $guarded = array('id', 'classes');
    protected $hidden = array();
    protected $appends = array('classes');
    protected $uniqueKey = array('property_id', 'strURL');


    public function property()
    {
        return $this->belongsTo('Property');
    }


    public function getClassesAttribute()
    {
        return array(
            // for 190 x 130px frames, we do this so we know whether to use height: 100% indead of width: 100%
            'wide' => $this->attributes['intWidth'] > 1.46153846153846 * $this->attributes['intHeight'],
        );
    }
}
