<?php

class BookingController extends ResourceController
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }


    public function store()
    {
        try {
            $booking = parent::createEntity(Input::all(), array('strProperty', 'strCheckIn', 'intNights'));
        }
        catch (ValidationException $ex) {
            return $this->invalid($ex);
        }

        return Response::json($booking);
    }

    public function update($id)
    {
        $input = array_except(Input::all(), Booking::$quoteFields);
        try {
            $booking = $this->updateEntity($id, $input);
            $booking->forgetQuote();
        }
        catch (ValidationException $ex) {
            return $this->invalid($ex);
        }

        try {
            $quote = HA::getReservationQuery(Input::all());
            $this->saveQuote($booking, $quote);
        }
        catch (SoapFault $ex) {
            return $this->alert($ex->getMessage());
        }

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
