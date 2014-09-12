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
        $query->live()
                ->select('id', 'title', 'slug', 'description', 'coupon', 'main_image', 'all_properties', 'type', 'amount')
                ->orderBy('book_thru', 'desc')
                ->with('propertySpecials');
    }

    public function scopeDetailed($query)
    {
        $query->live()
                ->with('propertySpecials');
    }

    public function scopeLive($query)
    {
        $query->whereNested(function($query)
        {
            $query->whereNull('book_from')
                    ->orWhere('book_from', '<=', date('Y-m-d'));
        })
        ->whereNested(function($query)
        {
            $query->whereNull('book_thru')
                    ->orWhere('book_thru', '>=', date('Y-m-d'));
        });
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

        if ($this->all_properties) {
            $property = Property::with('firstPic')
                    ->orderByRaw('rand()')
                    ->first();

            return $property->first_pic->thumbURL;
        }

        return null;
    }

    public function properties()
    {
        return $this->belongsToMany('Property')
                ->vague();
    }

    public function propertySpecials()
    {
        return $this->hasMany('PropertySpecial')
                ->select('property_id', 'special_id');
    }

    public function propertiesCount()
    {
        return $this->hasMany('PropertySpecial')
                ->groupBy('special_id')
                ->select('special_id', DB::raw('count(*) as count'));
    }

}
