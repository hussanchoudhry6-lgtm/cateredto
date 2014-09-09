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

        $results = PropertyReview::{$scope}()->get();

        if (in_array($scope, ['home'])) {
            $this->truncateField($results, 'strReview', 300);
        }

        return $results;
    }
}
