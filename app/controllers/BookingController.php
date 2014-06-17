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
        $booking = parent::createEntity(Input::all(), array(
            'strProperty',
            'strCheckIn',
            'intNights'
        ));

        return Response::json($booking);
    }

    public function update($id)
    {
        $input = array_except(Input::all(), Booking::$quoteFields);

        $booking = $this->updateEntity($id, $input);
        $booking->forgetQuote();

        $quote = HA::getReservationQuery(Input::all());
        $this->saveQuote($booking, $quote);

        return $this->show($booking->id);
    }

    protected function saveQuote(Booking $booking, stdClass $quote)
    {
        $traverser = App::make('HATraverser');
        $traverser->processData($booking, $quote);
        $booking->save();
        $traverser->processRelations($booking, $quote);
    }
}
