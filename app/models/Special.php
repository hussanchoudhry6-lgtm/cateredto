<?php

use Illuminate\Support\MessageBag;

class Special extends UniqueRefModel
{
    protected $table = 'specials';
    protected $guarded = array('id');
    protected $hidden = array();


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

    public function scopeBasicFields($query)
    {
        $query->select('id', 'title', 'slug', 'description', 'coupon', 'main_image', 'all_properties', 'type', 'amount', 'arrival_from', 'arrival_thru', 'hide_arrival_dates');
    }

    public function scopeVague($query)
    {
        $query->live()
                ->basicFields()
                ->orderBy('book_thru', 'asc')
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

    public function getMetaAttribute()
    {
        $images = [];
        $images[] = [
            'url' => asset($this->getThumbUrl()),
            'type' => 'image/jpeg',
        ];

        $images[] = Config::get('seo.logo');

        return [
            'title' => $this->title,
            'description' => metaTruncate($this->description, 160),
            'keywords' => metaTruncate($this->description, 160),
            'ogUrl' => url("/#!/specials/{$this->slug}"),
            'ogImages' => $images,
        ];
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

            return $villa->first_pic ? $villa->first_pic->thumbURL : null;
        }

        if ($this->all_properties) {
            $property = Property::with('firstPic')
                    ->orderByRaw('rand()')
                    ->first();

            return $property->first_pic->thumbURL;
        }

        return null;
    }

    public function invalidReason($propertyId, Datetime $bookDate, Datetime $arrivalDate, $intNights)
    {
        if (!$this->validateProperty($propertyId)) {
            return 'This villa is not included in the promotion.';
        }

        $from = new Datetime($this->book_from);
        $thru = new Datetime($this->book_thru);
        if (!$this->validateDate($bookDate, $from, $thru)) {
            return "Date of booking is not between [{$from->format('m/d/Y')}] and [{$thru->format('m/d/Y')}].";
        }

        $from = new Datetime($this->arrival_from);
        $thru = new Datetime($this->arrival_thru);
        if (!$this->validateDate($arrivalDate, $from, $thru)) {
            return "Date of arrival is not between [{$from->format('m/d/Y')}] and [{$thru->format('m/d/Y')}].";
        }

        if ($intNights < $this->min_nights) {
            return "Number of nights [$intNights] is less than the minimum [{$this->min_nights}].";
        }

        if ($intNights > $this->max_nights) {
            return "Number of nights [$intNights] is greater than the maximum [{$this->max_nights}].";
        }
    }

    protected function validateProperty($propertyId)
    {
        return $this->all_properties || $this->findAssociatedPropertyById($propertyId);
    }

    protected function validateDate(Datetime $date, Datetime $from, Datetime $thru)
    {
        return $date >= $from && $date <= $thru;
    }

    protected function findAssociatedPropertyById($propertyId)
    {
        foreach ($this->properties as $prop) {
            if ($prop->id == $propertyId) {
                return $prop;
            }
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
                ->select('property_id', 'special_id')
                ->orderBy('order');
    }

    public function propertiesCount()
    {
        return $this->hasMany('PropertySpecial')
                ->groupBy('special_id')
                ->select('special_id', DB::raw('count(*) as count'));
    }

}
