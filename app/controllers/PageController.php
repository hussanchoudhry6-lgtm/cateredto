<?php

use Designwerk\Common\ResourceController;

class PageController extends ResourceController
{


    public function __construct(Page $model)
    {
        parent::__construct($model);
    }
}
