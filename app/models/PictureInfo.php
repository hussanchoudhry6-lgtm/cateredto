<?php

class PictureInfo extends Eloquent
{
    protected $table = 'pictures';
    protected $guarded = array('id', 'classes');
    protected $hidden = array();
    protected $appends = array('classes');


    public function property()
    {
        return $this->belongsTo('Property');
    }


    public function getClassesAttribute()
    {
        return array(
            'wide' => $this->attributes['intWidth'] > 1.46153846153846 * $this->attributes['intHeight'],
        );
    }
}
