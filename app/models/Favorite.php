<?php

class Favorite extends Eloquent
{
	protected $fillable = ['id', 'property_id'];


	public function isSaved($property_id, $session_id)
	{
		return $this->where('property_id', $property_id)
					->where('id', $session_id)
					->count();
	}

	public function properties()
	{
		return $this->belongsToMany('Property', 'favorites', 'id', 'property_id');
	}
}
