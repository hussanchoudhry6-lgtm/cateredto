<?php

class PictureInfo extends Eloquent
{
    protected $table = 'pictures';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
