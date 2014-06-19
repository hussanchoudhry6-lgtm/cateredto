<?php

class CreditCard extends Eloquent
{
    public static $rules = array(
        'strToken' => '',
    );

    protected $guarded = array('id', 'strToken');
    protected $hidden = array('strToken');
}
