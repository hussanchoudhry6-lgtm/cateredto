<?php

use Designwerk\Common\ResourceController;
use Designwerk\Common\ValidationException;
use Designwerk\Common\AlertException;
use Illuminate\Support\MessageBag;

class BookingController extends ResourceController
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }

    public function index()
    {
        if (!Session::get('booking_id')) {
            return Response::make("No booking ID.", 403);
        }

        $id = Session::get('booking_id');
        
        return $this->show($id);
    }

    public function store()
    {
        try {
           $booking = parent::createEntity(Input::all(), Booking::$basicFields);
        }
        catch (ValidationException $ex) {
            $arr = $ex->getMessageList();
            $arr = reset($arr);
            $msg = reset($arr);
            throw new AlertException($msg);
        }

        if (empty($booking->strPromotionCode)) {
            $booking->checkForAutomaticPromotions(new Datetime());
        }
        else {
            $this->validateSpecial($booking);
        }

        $booking->fetchQuote();
        Session::set('booking_id', $booking->id);

        return $this->show($booking->id);
    }

    public function show($id)
    {
        if ($id != Session::get('booking_id')) {
            return Response::make("Invalid booking ID.", 403);
        }

        return parent::show($id);
    }

    public function requotePromotionCode($id)
    {
        $booking = $this->getBookingForUpdate($id);

        $booking->strPromotionCode = Input::get('strPromotionCode');
        $this->validateSpecial($booking);
        $booking->fetchQuote();

        return $this->show($booking->id);
    }

    public function update($id)
    {
        $booking = $this->getBookingForUpdate($id);

        $input = array_only(Input::all(), Booking::$detailsFields);
        $booking = $this->updateEntity($id, $input, Booking::$detailsFields);
		// $booking = $this->updateEntity($id, $input, [
  //           'only' => Booking::$detailsFields,
  //           'validate' => function($v)
  //           {
  //               $v->sometimes(array('strState', 'strProvince'), 'required', function($input)
  //               {
  //                   return empty($input['strState']) && empty($input['strProvince']);
  //               });
  //           }
  //       ]);

        $card = array_only(Input::all(), Booking::$cardFields);
        $booking->validateCard($card);

        return $this->show($id);
    }

    public function finalize($id)
    {
        $booking = $this->getBookingForUpdate($id);

        $input = array_only(Input::all(), Booking::$detailsFields);
        $booking = $this->updateEntity($id, $input, Booking::$detailsFields);
        // $booking = $this->updateEntity($id, $input, [
        //     'only' => Booking::$detailsFields,
        //     'validate' => function($v)
        //     {
        //         $v->sometimes(array('strState', 'strProvince'), 'required', function($input)
        //         {
        //             return empty($input['strState']) && empty($input['strProvince']);
        //         });
        //     }
        // ]);

        $card = array_only(Input::all(), Booking::$cardFields);
        $booking->placeReservation($card);

        return $this->show($id);
    }

    /**
     *
     * @param integer $id
     * @return Booking
     * @throws AlertException
     */
    protected function getBookingForUpdate($id)
    {
        if ($id != Session::get('booking_id')) {
            throw new AlertException('Invalid booking ID. Your session may have expired, please try again.');
        }

        $booking = Booking::findOrFail($id);
        if ($booking->booking_ref) {
            throw new AlertException('This booking has been finalized.');
        }

        return $booking;
    }

    protected function validateSpecial($booking)
    {
        $reason = $booking->checkSpecialIsInvalid(new DateTime());
        if ($reason) {
            throw new AlertException('Invalid promotion: ' . $reason);
        }
    }

    // protected function validator(array $input, array $only=null)
    // {
    //     $class = $this->class;
    //     $rules = $class::$rules;
    //     if ($only) {
    //         $rules = array_only($rules, $only);
    //     }

    //     $v = Validator::make($input, $rules);
    //     if (isset($class::$niceNames)) {
    //         $v->setAttributeNames($class::$niceNames);
    //     }

    //     $v->sometimes(array('strState', 'strProvince'), 'required', function($input)
    //     {
    //         return empty($input['strState']) || empty($input['strProvince']);
    //     });

    //     return $v;
    // }

//     protected function validator(array $input, array $only=null)
//     {
//         $v = parent::validator($input, $only);

// $v->sometimes(array('strState', 'strProvince'), 'required', function($input)
//                 {
//                     return true; empty($input['strState']) || empty($input['strProvince']);
//                 });

//         return $v;
//     }

}
