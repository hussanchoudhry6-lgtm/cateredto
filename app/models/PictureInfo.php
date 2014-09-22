<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class PictureInfo extends UniqueRefModel
{
    protected $table = 'pictures';
    protected $guarded = array('id', 'classes');
    protected $hidden = array();
    protected $appends = array();
    protected $uniqueKey = array('property_id', 'strURL');


    public static function boot()
    {
        parent::boot();

        self::saving(function($model)
        {
            $match = preg_match('/\/(\d+).jpg$/', $model->strURL, $matches);
            if ($match) {
                $model->attributes['picture_num'] = $matches[1];
            }

            if ($match == 1) {
                $model->attributes['first_pic'] = true;
            }
        });
    }

    public function scopeStandard($query)
    {
        $query->select('property_id', 'thumbURL', 'largeURL');
    }

    public function scopeFloorplan($query, $bool)
    {
        $like = $bool ? 'like' : 'not like';
        $query->where('strImageName', $like, '%Floorplan%');
    }

    public function scopeRandom($query, $number)
    {
        $query->standard()
                ->floorplan(false)
                ->orderByRaw('rand()')
                ->limit($number)
                ->with([
                    'property' => function($query)
                    {
                        $query->vague();
                    }
                ]);
    }

    public function property()
    {
        return $this->belongsTo('Property');
    }
}
