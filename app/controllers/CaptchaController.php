<?php

/**
 *
 * Example of a Captcha Controller
 * Created by Jordane JOUFFROY
 * contact@jordane.net
 *
 * Created with VisualCaptcha
 * A library from EmotionLoop
 * http://visualcaptcha.net
 *
 */

class CaptchaController extends BaseController {

    /**
     * Generate a Captcha
     * @return Response
     */
    public function start($howmany)
    {
        $session = new SessionCaptcha();
        $captcha = new Captcha($session);
        $captcha->generate($howmany);
        return Response::json($captcha->getFrontEndData());
    }

    /**
     * Get an audio file
     * @param  string $type Song type (mp3/ogg)
     * @return File
     */
    public function audio($type = 'mp3')
    {
        $session = new SessionCaptcha();
        $captcha = new Captcha($session);
        $res = $captcha->streamAudio(array(), $type);
        if ($res !== false) {
            return $res;
        }

        return Response::make('Invalid audio slot', 404);
    }

    /**
     * Get an image file
     * @param  string $index  Image index
     * @return File
     */
    public function image($index)
    {
        $session = new SessionCaptcha();
        $captcha = new Captcha($session);
        $res = $captcha->streamImage(array(), $index, 0);
        if ($res !== false) {
            return $res;
        }

        return Response::make('Invalid image slot', 404);
    }
}