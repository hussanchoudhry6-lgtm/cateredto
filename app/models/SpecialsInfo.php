<?php

class SpecialsInfo extends Eloquent
{
    protected $table = 'specials';
    protected $guarded = array('id');
    protected $hidden = array();


    public function property()
    {
        return $this->belongsTo('Property');
    }
}
