<?php

class Favorite extends Eloquent {

	protected $guarded = ['id'];
	protected $hidden = ['user_id'];


	public function properties()
	{
		return $this->belongsTo('Property', 'strPropId', 'strPropId');
	}

	public function user()
	{
		return $this->belongsTo('User');
	}
}
