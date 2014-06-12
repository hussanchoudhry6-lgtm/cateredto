<?php

abstract class ResourceController extends BaseController {

    /**
     *
     * @var Eloquent
     */
    protected $model;


    public function __construct(Eloquent $model)
    {
        parent::__construct();
        $this->model = $model;
    }

    protected function getEntity()
    {
        return get_class($this->model);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        return Response::json($this->indexResult());
    }

    protected function indexResult()
    {
        $entity = $this->getEntity();
        $query = $entity::select();

        $inputs = Input::all();
        foreach ($inputs as $input => $value) {
            if ($value === null) {
                $query->whereNull($input);
            } else {
                $query->where($input, $value);
            }
        }

        return $query->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store()
    {
        $entity = $this->getEntity();
        $input = Input::all();

        $validation = Validator::make($input, $entity::$rules);
        if ($validation->passes()) {
            $model = $this->model->create($input);
            return $this->created($model);
        }

        return $this->failed($validation->messages()->toArray());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $model = $this->model->findOrFail($id);

        return Response::json($model);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update($id)
    {
        $entity = $this->getEntity();
        $input = array_except(Input::all(), '_method');
        $validation = Validator::make($input, $entity::$rules);

        if ($validation->passes()) {
            $model = $this->model->find($id);
            $model->update($input);

            return $this->ok($model);
        }

        return $this->failed($validation->messages()->toArray());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        return $this->model->find($id)->delete() ? $this->ok() : $this->failed();
    }

    protected function ok($data = null)
    {
        return Response::json($data, 200);
    }

    protected function created($data = null)
    {
        return Response::json($data, 201);
    }

    protected function failed($data = null)
    {
        return Response::json($data, 422);
    }
}
