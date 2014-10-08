<?php

class Page extends Eloquent
{
    protected $guarded = array('id');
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

    public static function boot()
    {
        parent::boot();

        self::creating(function($page)
        {
            $page->attributes['slug'] = $page->getSlugAttribute();
        });
    }

    public function scopeVague($query)
    {
        $query->select('name', 'slug', 'show_header', 'show_footer');
    }

    public function getMetaAttribute()
    {
        $images = [];
        $fields = ['side_image_one', 'side_image_two', 'side_image_three'];
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $images[] = [
                    'url' => asset(Config::get('cms.pages.imagedir') . $this->$field),
                ];
            }
        }

        $images[] = Config::get('seo.logo');

        return [
            'title' => $this->name,
            'description' => metaTruncate(strip_tags($this->content), 160),
            'keywords' => metaTruncate(strip_tags($this->content), 160),
            'ogUrl' => url("/#!/about/{$this->slug}"),
            'ogImages' => $images,
        ];
    }

    public function getLinksAttribute()
    {
        $images = [];

        $fields = ['side_image_one', 'side_image_two', 'side_image_three'];
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $images[] = [
                    'url' => asset(Config::get('cms.pages.imagedir') . $this->$field),
                    'alt' => $this->side_image_one_alt,
                ];
            }
        }

        return [
            'images' => $images,
        ];
    }
}
