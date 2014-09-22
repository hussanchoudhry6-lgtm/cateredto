<?php

/**
 * This class is seeded from the Home Away API, the name of the class matters!
 */
class ChangeLog extends Eloquent
{
    protected $table = 'changelog';
    protected $fillable = array('strPropId', 'dtChangedOn', 'strChangeLog');
}
