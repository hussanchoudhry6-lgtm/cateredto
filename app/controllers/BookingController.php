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
            $res = HA::getReservationQuery(Input::all());
        } catch (SoapFault $ex) {
            return $this->failed($ex->getMessage());
        }
        return Response::json($res);
    }
}
