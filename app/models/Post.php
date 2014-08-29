<?php

class Post extends Fbf\LaravelBlog\Post {

    protected $appends = ['links', 'navigation'];

    public function scopeHome()
    {
        return static::live()
                ->where('main_image', '>', '')
                ->orderBy('is_sticky', 'desc')
                ->orderBy('published_date', 'desc')
                ->limit(3);
    }

    public function scopeBlog()
    {
        return static::live()
                ->orderBy('is_sticky', 'desc')
                ->orderBy('published_date', 'desc')
                ->limit(3);
    }

    public function scopeDetailed()
    {
        return static::live()
                ->with('categories')
                ->limit(3);
    }

    public function getLinksAttribute()
    {
        return [
            'thumb' => empty($this->attributes['main_image']) ? '' : asset('uploads/packages/fbf/laravel-blog/main_image/thumbnail/' . $this->attributes['main_image']),
            'image' => empty($this->attributes['main_image']) ? '' : asset('uploads/packages/fbf/laravel-blog/main_image/original/'  . $this->attributes['main_image']),
        ];
    }

	public function getNavigationAttribute()
	{
		return [
			'next' => $this->getNextSlug($this->attributes['id']),
			'previous' => $this->getPreviousSlug($this->attributes['id'])
		];
	}

	public function getNextSlug($current_post)
	{
		$next_post = $this->where('id', '>', $current_post)->where('status', 'APPROVED')->first();

		if($next_post){
			return $next_post->slug;
		}else{
			return false;
		}
	}

	public function getPreviousSlug($current_post)
	{
		$previous_post = $this->scopeBlog()
				->where('id', '<', $current_post)
				->first();

		if($previous_post){
			return $previous_post->slug;
		}else{
			return false;
		}
	}

    public function categories()
    {
        return $this->belongsToMany('Category');
    }

    public function images()
    {
        return $this->belongsToMany('CmsImage');
    }

}
