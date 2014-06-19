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

        $card = $this->createEntity($data, array('strToken', 'strCCType', 'maskedValue'));

        return Response::json($card);
    }
}
