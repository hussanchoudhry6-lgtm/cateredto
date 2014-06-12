<?php

use Illuminate\Database\Eloquent\Collection;

class PropertyController extends BaseController
{
    /**
     * Display a simple listing of the resources
     *
     * @return Response
     */
    public function index()
    {
        $models = Property::query()
                ->addSelect('strPropId', 'strName')
                // ->with('firstPic')
                ->orderBy('strName')
                ->get();

        return Response::json($models);
    }

    public function show($id)
    {
        $model = Property::where('strPropId', $id)
                ->with('picList', 'stayUSAAttributes', 'nonAvailDates')
                ->firstOrFail();

        return Response::json($model);
    }


}
