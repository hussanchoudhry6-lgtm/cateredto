<?php

class CmsImage extends Eloquent {

    protected $appends = ['links'];


    public function getLinksAttribute()
    {
        return [
            'thumb' => empty($this->attributes['main_image']) ? '' : asset('uploads/packages/fbf/laravel-blog/main_image/thumbnail/' . $this->attributes['main_image']),
            'image' => empty($this->attributes['main_image']) ? '' : asset('uploads/packages/fbf/laravel-blog/main_image/original/'  . $this->attributes['main_image']),
        ];
    }

    public function posts()
    {
        return $this->belongsToMany('Post');
    }

}
