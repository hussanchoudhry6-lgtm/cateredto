<?php

class ChangeLogUpdater
{
    public function refreshAllProperties()
    {
        $response = HA::getAllProperties();
        foreach ($response->clsProperty as $prop) {
            $this->updateProperty($prop);
        }
    }

    public function refreshProperty($strPropId)
    {
        $response = HA::getPropertyDesc(array(
            'strPropId' => $strPropId,
            'blnSendNonAvail' => true,
        ));

        $this->updateProperty($response->clsProperty);
    }

    public function refreshAllReviews()
    {
        $list = Property::all();
        foreach ($list as $prop) {
            $this->updateReviews($prop);
        }
    }

    public function refreshReviews($strPropId)
    {
        $prop = Property::where('strPropId', $strPropId)->first();
        if (!$prop) {
            return;
        }

        $this->updateReviews($prop);
    }

    protected function updateProperty(stdClass $data)
    {
        // $this->log('Property: ' . $data->strPropId);
        $prop = Property::where('strPropId', $data->strPropId)->first();
        if (!$prop) {
            return;
        }

        $traverser = App::make('HATraverser');
        // $traverser->setLog(function($msg) {
        //     $this->log($msg);
        // });

        $traverser->processData($prop, $data);
        $prop->save();

        $traverser->updateRelations($prop, $data);
    }

    protected function updateReviews(Property $prop)
    {
        $reviews = HA::getReviews(array(
            'strPropID' => $prop->strPropId,
        ));

        $relation = new stdClass();
        $relation->arrReviews = $reviews;

        $traverser = App::make('HATraverser');
        // $traverser->setLog(function($msg) {
        //     echo $msg . PHP_EOL;
        // });

        $traverser->updateRelations($prop, $relation);
    }
}
