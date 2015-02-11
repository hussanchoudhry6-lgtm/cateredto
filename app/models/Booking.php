<?php

use Designwerk\Common\ValidationException;
use Illuminate\Support\MessageBag;

class Booking extends Eloquent
{
    public static $rules = array(
        'strProperty'   => 'required',
        'strCheckIn'    => 'required|date_format:m/d/Y',
        'intNights'     => 'required|integer|min:1',
        'intAdults'     => 'required|integer|min:1',
        'intChildren'   => 'integer|min:0',
        'strPromotionCode' => '',

        'strFName'      => 'required|max:30',
        'strLName'      => 'required|max:30',
        'strAddress1'   => 'required|max:30',
        'strAddress2'   => 'max:60',
        'strCity'       => 'required|max:30',
        'strState'      => 'size:2',
        'strZIP'        => 'required|max:10',
        'strProvince'   => '',
        'strCountry'    => 'required|size:2',
        'strEmail'      => 'required|email|max:100',
        'strHPhone'     => 'required',
        'strWPhone'     => '',
    );

    public static $basicFields = array(
        'strProperty',
        'strCheckIn',
        'intNights',
        'intAdults',
        'intChildren',
        'strPromotionCode',
    );

    public static $detailsFields = array(
        'strFName',
        'strLName',
        'strAddress1',
        'strAddress2',
        'strCity',
        'strState',
        'strZIP',
        'strProvince',
        'strCountry',
        'strEmail',
        'strHPhone',
        'strWPhone',
    );

    public static $cardRules = array(
        'strCCType' => 'required|in:VISA,MC,DISC,AMEX',
        'strCardNo' => 'required',
        'strName' => 'required',
        'intExpMonth' => 'required|digits:2',
        'intExpYear' => 'required|digits:4',
    );

    public static $cardFields = array(
        'strCCType',
        'strCardNo',
        'strName',
        'intExpMonth',
        'intExpYear',
    );

    public static $niceNames = array(
        'strProperty'      => 'Property',
        'strCheckIn'       => 'Checkin Date',
        'intNights'        => 'Number of Nights',
        'intAdults'        => 'Number of Adults',
        'intChildren'      => 'Number of Children',
        'strPromotionCode' => 'Promotion Code',

        'strFName'    => 'First Name',
        'strLName'    => 'Last Name',
        'strAddress1' => 'Address 1',
        'strAddress2' => 'Address 2',
        'strCity'     => 'City',
        'strState'    => 'State',
        'strZIP'      => 'ZIP',
        'strProvince' => 'Province',
        'strCountry'  => 'Country',
        'strEmail'    => 'Email',
        'strHPhone'   => 'Home Phone',
        'strWPhone'   => 'Work Phone',

        'strCCType'     => 'Card Type',
        'strCardNo'     => 'Card Number',
        'strName'       => 'Name on Card',
        'intExpMonth'   => 'Expire Month',
        'intExpYear'    => 'Expire Year',
    );

    protected $guarded = array('id');
    protected $hidden = array();
    protected $with = array('charges', 'payments', 'property');
    protected $appends = array('strCheckout', 'dblTotalCost', 'dblCSAAmount');


    public function getStrCheckoutAttribute()
    {
        if (!($this->attributes['intNights'] > 0) || empty($this->attributes['strCheckIn'])) {
            return null;
        }

        $date = date_create_from_format('m/d/Y', $this->attributes['strCheckIn']);
        if (!$date) {
            return null;
        }

        $n = $this->attributes['intNights'];
        $date->add(new DateInterval("P{$n}D"));
        return $date->format('m/d/Y');
    }

    public function getDblTotalCostAttribute()
    {
        return floatval($this->attributes['dblTotalCost']);
    }

    public function getDblCSAAmountAttribute()
    {
        return floatval($this->attributes['dblCSAAmount']);
    }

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

    private function processData($args)
    {
        if (empty($args['intChildren'])) {
            $args['intChildren'] = 0;
        }

        $quote = HA::getReservationQuery($args);

        $traverser = App::make('HATraverser');
        $traverser->processData($this, $quote);
        $this->save();
        $traverser->processRelations($this, $quote);

        return $this;
    }

    public function fetchQuote()
    {
        $cleanRent = null;
        if (!empty($this->strPromotionCode)) {

            $this->forgetQuote();
            $testArgs = array_only($this->toArray(), self::$basicFields);
            unset($testArgs['strPromotionCode']);
            $this->processData($testArgs);

            $cleanRent = $this->charges()->getResults()[0];
        }

        $this->forgetQuote();
        $args = array_only($this->toArray(), self::$basicFields);
        $this->processData($args);

        if ($cleanRent) {
            $charges = $this->charges()->getResults();
            $discountedRent = $charges->shift();
            $discount = new Charge([
                'booking_id' => $this->id,
                'strDesc' => "Promo",
                'dblAmount' => -($cleanRent->dblAmount - $discountedRent->dblAmount),
                'dblTax' => -($cleanRent->dblTax - $discountedRent->dblTax),
                'enumType' => "Other",
            ]);
            $charges->prepend($cleanRent);
            $charges->push($discount);

            $this->charges()->delete();
            foreach ($charges as $charge) {
                $this->charges()->save(new Charge($charge->toArray()));
            }
        }
    }

    public function validateCard(array $card)
    {
        $validation = Validator::make($card, self::$cardRules);
        $validation->setAttributeNames(self::$niceNames);
        if ($validation->fails()) {
            throw new ValidationException($validation->messages()->toArray());
        }

        $this->attributes['cardType'] = $card['strCCType'];
        $this->attributes['lastFour'] = substr($card['strCardNo'], -4);
        $this->save();

        return true;
    }

    public function placeReservation(array $card)
    {
        $this->validateCard($card);

        $pay = App::make('PaymentAPI');
        $data = $pay->tokenize($card['strCardNo']);

        unset($card['strCardNo']);
        $card['strToken'] = $data['strToken'];

        $res = HA::createBooking($this, $card);
        $this->attributes['booking_ref'] = $res->createBookingResult->strBookingNo;
        $this->save();
    }

    public function checkForAutomaticPromotions(DateTime $bookDate)
    {
        $list = Special::live()
                ->with('properties')
                ->get();

        foreach ($list as $special) {
            $reason = $special->invalidReason($this->property->id, $bookDate, DateTime::createFromFormat('m/d/Y', $this->strCheckIn), $this->intNights);
            if (!$reason) {
                $this->strPromotionCode = $special->coupon;
                break;
            }
        }
    }

    public function checkSpecialIsInvalid(DateTime $bookDate)
    {
        if (empty($this->strPromotionCode)) {
            return false;
        }

        $special = Special::where('coupon', $this->strPromotionCode)
                ->first();

        // If the coupon isn't in our database, allow it (the API will check it instead)
        if (!$special) {
            return false;
        }

        return $special->invalidReason($this->property->id, $bookDate, DateTime::createFromFormat('m/d/Y', $this->strCheckIn), $this->intNights);
    }

    public function property()
    {
        return $this->belongsTo('Property', 'strProperty', 'strPropId')
                ->vague();
    }
}
