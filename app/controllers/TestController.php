<?php

class TestController extends BaseController
{
    public function test($method)
    {
        $response = HA::$method(Input::all());
        return var_dump($response);
    }

    public function env()
    {
        return 'Environment: ' . App::environment();
    }

    public function schema()
    {
        $traverser = App::make('HATraverser');
        return Response::json($traverser->schema());
    }


    public function seed()
    {
        $traverser = App::make('HATraverser');
        return Response::json($traverser->seed());
    }

}
