<?php

class Category extends Eloquent
{
    protected $table = 'categories';

    public static $rules = array(

    );

    protected $guarded = array('id');
    protected $appends = array('slug');
    protected $hidden = array();


    public function getSlugAttribute()
    {
        if (!empty($this->attributes['slug'])) {
            return $this->attributes['slug'];
        }

        $sanitized = isset($this->attributes['name']) ? $this->attributes['name'] : '';
        $sanitized = preg_replace('/[^\w\s\-]/', '', $sanitized);
        $sanitized = preg_replace('/[\s\-]+/', '-', $sanitized);
        $sanitized = strtolower($sanitized);

        return $sanitized;
    }

    public function posts()
    {
        return $this->belongsToMany('Post');
    }
}
