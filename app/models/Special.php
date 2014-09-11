<?php

class Special extends UniqueRefModel
{
    protected $table = 'specials';
    protected $guarded = array('id');
    protected $hidden = array();
    protected $appends = ['links'];


    public static function boot()
    {
        parent::boot();

        self::creating(function($model)
        {
            $model->attributes['slug'] = $model->getSlugAttribute();
        });
    }

    public function getSlugAttribute()
    {
        if (!empty($this->attributes['slug'])) {
            return $this->attributes['slug'];
        }

        $sanitized = isset($this->attributes['title']) ? $this->attributes['title'] : '';
        $sanitized = preg_replace('/[^\w\s\-]/', '', $sanitized);
        $sanitized = preg_replace('/[\s\-]+/', '-', $sanitized);
        $sanitized = strtolower($sanitized);

        return $sanitized;
    }

    public function scopeVague($query)
    {
        $query->select('id', 'title', 'slug', 'description', 'coupon', 'main_image', 'all_properties', 'type', 'amount');
    }

    public function getLinksAttribute()
    {
        return [
            'thumb' => $this->getThumbUrl(),
        ];
    }

    public function getThumbUrl()
    {
        if (!empty($this->attributes['main_image'])) {
            return URL::asset(Config::get('cms.specials.thumbdir') . $this->main_image);
        }

        $count = count($this->properties);
        if ($count) {
            $rand = rand(0, $count - 1);
            $villa = $this->properties[$rand];

            return $villa->first_pic->thumbURL;
        }

        return null;
    }

    public function properties()
    {
        return $this->belongsToMany('Property')
                ->vague();
    }

    public function pic()
    {
        return $this->hasManyThrough('PictureInfo', 'Property')
                ->vague();
    }

}
