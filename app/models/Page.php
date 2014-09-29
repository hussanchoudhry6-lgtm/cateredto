<?php

class Page extends Eloquent
{
    protected $guarded = array('id');
    protected $appends = array('links');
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

    public function getLinksAttribute()
    {
        return [
            [
                'url' => $this->side_image_one,
                'alt' => $this->side_image_one_alt,
            ],
            [
                'url' => $this->side_image_two,
                'alt' => $this->side_image_two_alt,
            ],
            [
                'url' => $this->side_image_three,
                'alt' => $this->side_image_three_alt,
            ],

        ];
    }
}
