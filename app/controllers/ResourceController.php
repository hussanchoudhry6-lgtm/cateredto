<?php

abstract class ResourceController extends BaseController {

    /**
     *
     * @var Eloquent
     */
    protected $model;
    protected $class;


    public function __construct(Eloquent $model)
    {
        parent::__construct();
        $this->model = $model;
        $this->class = get_class($model);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $query = $this->search(Input::all());
        return Response::json($query->get());
    }

    protected function search($options)
    {
        $query = $this->query();

        $inputs = Input::all();
        foreach ($inputs as $input => $value) {
            if ($value === null) {
                $query->whereNull($input);
            } else {
                $query->where($input, $value);
            }
        }

        return $query;
    }

    protected function query()
    {
        $class = $this->class;
        return $class::query();
    }

    public function store()
    {
        try {
            $model = $this->createEntity(Input::all());
        }
        catch (ValidationException $ex) {
            return $this->invalid($ex);
        }
        return $this->created($model);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    protected function createEntity(array $input, array $only=null)
    {
        if ($only) {
            $input = array_only($input, $only);
        }

        $validation = $this->validator($input, $only);
        if ($validation->passes()) {
            $model = $this->model->create($input);
            return $model;
        }

        throw new ValidationException($validation->messages()->toArray());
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
        $input = array_except(Input::all(), '_method');
        try {
            $model = $this->updateEntity($id, $input);
        }
        catch (ValidationException $ex) {
            return $this->invalid($ex);
        }

        return $this->ok($model);
    }

    protected function updateEntity($id, $input)
    {
        $validation = $this->validator($input);
        if ($validation->passes()) {
            $model = $this->model->find($id);
            $model->update($input);

            return $model;
        }

        throw new ValidationException($validation->messages()->toArray());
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

    protected function invalid(ValidationException $ex)
    {
        return $this->failed($ex->getMessageList());
    }

    protected function failed($data = null)
    {
        return Response::json($data, 422);
    }

    protected function validator($input, array $only=null)
    {
        $class = $this->class;
        $rules = $class::$rules;
        if ($only) {
            $rules = array_only($rules, $only);
        }
        return Validator::make($input, $rules);
    }
}
