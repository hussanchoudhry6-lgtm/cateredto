<?php

class TestController extends BaseController
{
    public function test($method)
    {
        $response = HA::$method();
        return var_dump($response);
    }
}
