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

        $quote = HA::getReservationQuery(Input::all());
        $this->saveQuote($booking, $quote);

        return $this->show($booking->id);
    }

    public function update($id)
    {
        $except = array_merge(Booking::$quoteFields);
        $input = array_except(Input::all(), $except);

		// check if user exists
		$user = User::where('strEmail',Input::get('strEmail'))->first();

		if($user){
			Auth::login($user);
		}

		// create new user and session
		if(!$user){
			$user = new User(Input::all());
			$user->save();
			Auth::login($user);
		}

		// retrieve and update booking
		$booking = Booking::find($id);

		if($booking){
			$user_booking = new UsersBookings();
			$user_booking->user_id = Auth::user()->id;
			$user_booking->booking_id = $booking->id;
			$user_booking->save();

			$booking = $this->updateEntity($id, $input);
			Session::set('booking_id', $id);

			return $this->show($id);
		}
    }

    protected function saveQuote(Booking $booking, stdClass $quote)
    {
        $traverser = App::make('HATraverser');
        $traverser->processData($booking, $quote);
        $booking->save();
        $traverser->processRelations($booking, $quote);
    }
}
