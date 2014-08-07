<?php

use Designwerk\Common\ResourceController;

class BlogController extends ResourceController
{
    public function __construct(Post $model)
    {
        parent::__construct($model);
    }

    public function index()
    {
        $scope = Input::get('scope', 'query');

        return Post::{$scope}()->get();
    }
}
