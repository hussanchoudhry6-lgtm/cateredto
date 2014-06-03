<?php

use Illuminate\Database\Eloquent\Collection;

class PropertyController extends BaseController
{
    public function index()
    {
        $response = HA::getPropertyIndexes();

        $objects = new Collection();
        foreach ($response->clsPropIndex as $item) {
            $objects[] = new Property((array) $item);
        }

        return Response::json($objects);
    }


    public function show($strId)
    {
        $response = HA::getPropertyDesc(array(
            'strPropId' => $strId,
            'blnSendNonAvail' => true,
        ));

        return Response::json($response->clsProperty);
    }


    public function availability($strId)
    {
        $response = HA::getPropertyAvailabilityInfo(array(
            'strPropID' => $strId,
        ));

        return Response::json($response);
    }
}
