<?php

use Designwerk\Common\ResourceController;

class BookingController extends ResourceController
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }


    public function store()
    {
        $booking = parent::createEntity(Input::all(), Booking::$basicFields);

        $booking->fetchQuote();
        Session::set('booking_id', $booking->id);

        return $this->show($booking->id);
    }

    public function show($id)
    {
        if ($id != Session::get('booking_id')) {
            return Response::make("Unknown booking [$id].", 403);
        }

        return parent::show($id);
    }

    public function requotePromotionCode($id)
    {
        if ($id != Session::get('booking_id')) {
            return Response::make("Unknown booking [$id].", 403);
        }

        $booking = Booking::findOrFail($id);

        $coupon = Input::get('strPromotionCode');
        $booking->strPromotionCode = $coupon;
        $booking->fetchQuote();

        return $this->show($booking->id);
    }

    public function update($id)
    {
        if ($id != Session::get('booking_id')) {
            return Response::make("Unknown booking [$id].", 403);
        }

        $except = array_merge(Booking::$quoteFields);
        $input = array_except(Input::all(), $except);

		$booking = Booking::findOrFail($id);
		$booking = $this->updateEntity($id, $input);

		return $this->show($id);
    }
}
