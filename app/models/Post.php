<?php

use Illuminate\Database\Eloquent\SoftDeletingTrait;

class Post extends Fbf\LaravelBlog\Post
{
    protected $appends = ['links', 'navigation'];


    // use SoftDeletingTrait;


    public static function boot()
    {
        parent::boot();

        self::saving(function($post)
        {
            if (!empty($post->attributes['main_image'])) {
                $arr = getimagesize($post->imageFilePath());
                $post->main_image_orientation = $arr[0] > $arr[1] ? 'landscape' : 'portrait';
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

    public function getMetaAttribute()
    {
        $images = [];
        $images[] = [
            'url' => $this->imageUrl('original'),
        ];

        $images[] = Config::get('seo.logo');

        return [
            'title' => $this->title,
            'description' => metaTruncate($this->summary, 160),
            'keywords' => metaTruncate($this->meta_keywords, 160),
            'ogUrl' => url("/#!/blog/{$this->slug}"),
            'ogImages' => $images,
        ];
    }

    public function getLinksAttribute()
    {
        return [
            'thumb' => $this->main_image_orientation ? $this->imageUrl($this->main_image_orientation) : null,
            'image' => $this->imageUrl('original'),
        ];
    }

	public function getNavigationAttribute()
	{
		return [
			'next' => $this->getNextSlug($this->id),
			'previous' => $this->getPreviousSlug($this->id)
		];
	}

	public function getNextSlug($currentPostId)
	{
		$post = static::live()
                ->where('id', '>', $currentPostId)
                ->orderBy('id', 'asc')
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
                ->orderBy('id', 'desc')
                ->first();

		if ($post) {
			return $post->slug;
		}

		return false;
	}

    public function makeImageGallery()
    {
        $pattern = '/(<p>)?[\s\n]*<img[^>]+src="(?<src>[^"]+)"[^>]*>[\s\n]*(<\/p>)?[\s\n]*$/';
        $sources = [];
        $content = $this->content;

        $match = preg_match($pattern, $content, $matches, PREG_OFFSET_CAPTURE);
        while ($match) {
            $sources[] = $matches['src'][0];
            $pos = $matches[0][1];
            $content = substr($content, 0, $pos);
            $match = preg_match($pattern, $content, $matches, PREG_OFFSET_CAPTURE);
        }

        return compact('content', 'sources');
    }

    public function categories()
    {
        return $this->belongsToMany('Category');
    }

    public function imageFilepath()
    {
        if (empty($this->main_image)) {
            return null;
        }

        return public_path() . Config::get('laravel-blog::images.main_image.original.dir') . $this->main_image;
    }

    public function imageUrl($type)
    {
        if (empty($this->main_image)) {
            return null;
        }

        return asset("uploads/packages/fbf/laravel-blog/main_image/$type/" . $this->main_image);
    }

    public function addAppends(array $arr)
    {
        $this->appends = array_merge($this->appends, $arr);
    }

}
