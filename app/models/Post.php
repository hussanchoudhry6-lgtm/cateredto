<?php

use Illuminate\Database\Eloquent\SoftDeletingTrait;

class Post extends Fbf\LaravelBlog\Post
{
    protected $appends = ['links', 'navigation'];


    use SoftDeletingTrait;


    public static function boot()
    {
        parent::boot();

        self::saving(function($post)
        {
            if (!empty($page->attributes['main_image'])) {
                $arr = getimagesize($post->imageFilePath());
                $post->attributes['main_image_orientation'] = $arr->width > $arr->height ? 'landscape' : 'portrait';
            }
        });
    }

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
            'thumb' => $this->imageUrl($this->attributes['main_image_orientation']),
            'image' => $this->imageUrl('original'),
        ];
    }

	public function getNavigationAttribute()
	{
		return [
			'next' => $this->getNextSlug($this->attributes['id']),
			'previous' => $this->getPreviousSlug($this->attributes['id'])
		];
	}

	public function getNextSlug($currentPostId)
	{
		$post = static::live()
                ->where('id', '>', $currentPostId)
                ->first();

		if ($post) {
			return $post->slug;
		}

		return false;
	}

	public function getPreviousSlug($currentPostId)
	{
        $post = static::live()
                ->where('id', '<', $currentPostId)
                ->first();

		if ($post) {
			return $post->slug;
		}

		return false;
	}

    public function categories()
    {
        return $this->belongsToMany('Category');
    }

    public function images()
    {
        return $this->belongsToMany('CmsImage');
    }

    public function imageFilepath()
    {
        if (empty($this->attributes['main_image'])) {
            return null;
        }

        return public_path() . Config::get('laravel-blog::images.main_image.original.dir');
    }

    public function imageUrl($type)
    {
        if (empty($this->attributes['main_image'])) {
            return null;
        }

        return asset("uploads/packages/fbf/laravel-blog/main_image/$type/" . $this->attributes['main_image']);
    }

}
