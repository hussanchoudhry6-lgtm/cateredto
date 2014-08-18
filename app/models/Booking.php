<?php

class Booking extends Eloquent
{
    public static $rules = array(
        'strProperty'   => 'required',
        'intAdults'     => 'required|integer|min:1',
        'intChildren'   => 'integer|min:0',
        'intNights'     => 'required|integer|min:1',
        'strAddress1'   => 'required',
        'strAddress2'   => '',
        'strCheckIn'    => 'required|date_format:m/d/Y',
        'strCity'       => '',
        'strCountry'    => 'required',
        'strEmail'      => 'required|email',
        'strFName'      => 'required',
        'strLName'      => 'required',
        'strHPhone'     => 'required',
        'strProvince'   => '',
        'strState'      => '',
        'strWPhone'     => '',
        'strZIP'        => '',
    );

    public static $basicFields = array(
        'strProperty',
        'strCheckIn',
        'intNights',
        'intAdults',
        'intChildren',
        'strPromotionCode',
    );

    public static $quoteFields = array(
        'dblTotalGoods',
        'dblTotalTax',
        'dblTotalCost',
        'blnHasCSA',
        'dblCSAAmount',
        'dblDues',
        'charges',
        'payments',
    );

    protected $guarded = array('id');
    protected $hidden = array();
    protected $with = array('charges', 'payments', 'property');


    public function charges()
    {
        return $this->hasMany('Charge');
    }

    public function payments()
    {
        return $this->hasMany('Payment');
    }

    public function forgetQuote()
    {
        $this->charges()->delete();
        $this->payments()->delete();
        $this->dblTotalGoods = null;
        $this->dblTotalTax = null;
        $this->dblTotalCost = null;
        $this->blnHasCSA = null;
        $this->dblCSAAmount = null;
        $this->save();
    }

    public function fetchQuote()
    {
        $this->forgetQuote();

        $args = array_only($this->toArray(), self::$basicFields);
        if (empty($args['intChildren'])) {
            $args['intChildren'] = 0;
        }

        $quote = HA::getReservationQuery($args);

        $traverser = App::make('HATraverser');
        $traverser->processData($this, $quote);
        $this->save();
        $traverser->processRelations($this, $quote);
    }

	public function users()
	{
		return $this->belongsToMany('Booking');
	}

    public function property()
    {
        return $this->belongsTo('Property', 'strProperty', 'strPropId')
                ->vague();
    }
}
