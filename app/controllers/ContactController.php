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
        $error = $this->validateCaptcha();
        if ($error) {
            throw new ValidationException([
                'captcha' => [$error],
            ]);
        }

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
            $subject = 'Contact form [' . date("m/d/Y") . ']';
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
            $subject = 'Inquiry form [' . date("m/d/Y") . ']';
            $email->to(Config::get('mail.contact'))->subject($subject)->from($input['email'], $input['name']);
        });

        return Response::make('Email sent');
    }

    /**
     * Check if the Captcha result is good
     * @return Mixed
     */
    public function validateCaptcha()
    {
        $session = new SessionCaptcha();
        $captcha = new Captcha($session);

        $frontendData = $captcha->getFrontendData();

        if ( ! $frontendData ) {
            return Lang::get('error.captcha.none');
        } else {
            // If an image field name was submitted, try to validate it
            if ( $imageAnswer = Input::get($frontendData[ 'imageFieldName' ]) ) {
                if ( $captcha->validateImage( $imageAnswer ) ) {
                    // Return false if the result is correct
                    return false;
                } else {
                    return Lang::get('error.captcha.image');
                }
            } else if ( $audioAnswer = Input::get($frontendData[ 'audioFieldName' ]) ) {
                if ( $captcha->validateAudio( $audioAnswer ) ) {
                    // Return false if the result is correct
                    return false;
                } else {
                    return Lang::get('error.captcha.audio');
                }
            } else {
               return Lang::get('error.captcha.incomplete');
            }
        }
    }
}
