<?php

class Favorite extends Eloquent
{
	protected $fillable = ['id', 'property_id'];


	public function scopeMine($query)
	{
		$user = Auth::user();
		if ($user) {
			$query->where('user_id', $user->id);
		}
		else {
			$query->whereRaw('1=2');
		}
	}

	public function property()
	{
		return $this->belongsTo('Property')
				->vague();
	}
}
