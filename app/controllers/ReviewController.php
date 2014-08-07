<?php

use Designwerk\Common\ResourceController;

class ReviewController extends ResourceController
{
    public function __construct(PropertyReview $model)
    {
        parent::__construct($model);
    }

    public function index()
    {
        $scope = Input::get('scope', 'query');

        return PropertyReview::{$scope}()->get();
    }
}
