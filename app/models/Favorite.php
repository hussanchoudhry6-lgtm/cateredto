<?php

class Favorite extends Eloquent {

	protected $fillable = ['id', 'property_id'];

	public function isSaved($property_id, $session_id)
	{
		return $this->where('property_id', $property_id)
					->where('id', $session_id)
					->count();
	}

	public function getFavorites($id)
	{
		return DB::table('properties')
			->join('favorites', 'properties.id', '=', 'favorites.property_id')
			->join('pictures', 'favorites.property_id', '=', 'pictures.property_id')
			->where('favorites.id', $id)
			->groupBy('favorites.property_id')
			->select(
				'favorites.id as favorite_id',
				'properties.strPropId',
				'properties.dblBeds',
				'properties.dblBaths',
				'properties.strName',
				'pictures.thumbURL'
			)
			->get();
	}
} 