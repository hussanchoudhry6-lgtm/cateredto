<?php

class CreditCard extends Eloquent
{
    public static $rules = array(

    );

    protected $guarded = array('id', 'strToken');
    protected $hidden = array('strToken');
}
