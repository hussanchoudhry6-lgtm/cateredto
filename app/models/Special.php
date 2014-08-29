<?php

class Special extends UniqueRefModel
{
    protected $table = 'specials';
    protected $guarded = array('id');
    protected $hidden = array();

	public function property()
	{
		return $this->belongsToMany('Property');
	}

}
