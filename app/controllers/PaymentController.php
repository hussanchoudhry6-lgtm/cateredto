<?php

use Designwerk\Common\ResourceController;

class PaymentController extends ResourceController
{
    public function __construct(Booking $model)
    {
        parent::__construct($model);
    }

    public function store()
    {
        $card = Input::get('card');

        $pay = App::make('PaymentAPI');
        return $pay->tokenize($card);
    }
}
