<?php

use Designwerk\Common\ClockworkController;
use Designwerk\Common\ValidationException;

class ContactController extends ClockworkController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function sendContactEmail()
    {
        $input = Input::all();
        $rules = [
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
            'comment' => 'required',
        ];

        $v = Validator::make($input, $rules);
        $v->setAttributeNames([
            'name' => 'Name',
            'phone' => 'Phone',
            'email' => 'Email',
            'comment' => 'Comment',
        ]);

        if ($v->fails()) {
            throw new ValidationException($v->messages()->toArray());
        }

        Mail::send(['text' => 'email.contact'], $input, function($email) use ($input)
        {
            $subject = 'Contact form [' + date("m/d/Y") + ']';
            $email->to(Config::get('mail.contact'))->subject($subject)->from($input['email'], $input['name']);
        });

        return Response::make('Email sent');
    }

    public function sendInquiryEmail()
    {
        $input = Input::all();
        $rules = [
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required|email',
        ];

        $v = Validator::make($input, $rules);
        $v->setAttributeNames([
            'name' => 'Name',
            'phone' => 'Phone',
            'email' => 'Email',
        ]);

        if ($v->fails()) {
            throw new ValidationException($v->messages()->toArray());
        }

        Mail::send(['text' => 'email.inquiry'], $input, function($email) use ($input)
        {
            $subject = 'Inquiry form [' + date("m/d/Y") + ']';
            $email->to(Config::get('mail.contact'))->subject($subject)->from($input['email'], $input['name']);
        });

        return Response::make('Email sent');
    }
}
