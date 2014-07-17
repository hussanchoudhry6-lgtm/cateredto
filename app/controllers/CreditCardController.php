<?php

use Designwerk\Common\ResourceController;
use Designwerk\Common\ValidationException;

class CreditCardController extends ResourceController
{
    public function __construct(CreditCard $model)
    {
        parent::__construct($model);
    }

    public function store()
    {
        $bookingId = Session::get('booking_id');
        if (!$bookingId || !$booking = Booking::find($bookingId)) {
            throw new AlertException('You must choose one of your existing bookings.');
        }

        $input = Input::all();
        $rules = array(
            'card' => array(
                'required',
                'regex:/^\d+$/',
            ),
        );
        $validator = Validator::make($input, $rules);
        if ($validator->fails()) {
            throw new ValidationException($validator->messages()->toArray());
        }

        $pay = App::make('PaymentAPI');
        $data = $pay->tokenize($input['card']);

        $data = array_merge($input, $data);

        $card = $this->createEntity($data, array('strToken', 'strCCType', 'maskedValue', 'intExpMonth', 'intExpYear', 'strName', 'strEmail'));
        HA::createBooking($card, $booking);

        return Response::json($card);
    }
}
