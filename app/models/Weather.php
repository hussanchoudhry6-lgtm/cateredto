<?php

class Weather extends Eloquent
{
    protected $table = 'weather';


    public function scopeVague($query)
    {
        $query->select('temperature', 'text');
    }
}
