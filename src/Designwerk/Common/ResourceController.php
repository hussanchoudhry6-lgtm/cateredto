<?php

namespace Designwerk\Common;

use \Eloquent;
use \Response;
use \Input;
use \Validator;

abstract class ResourceController extends ClockworkController
{
    /**
     *
     * @var Eloquent
     */
    protected $model;

    /**
     *
     * @var string
     */
    protected $class;


    /**
     * Inheriting controllers must call this method in their constructor.
     * Type hint in the subclass constructor to get the desired model injected.
     */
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

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store()
    {
        $model = $this->createEntity(Input::all());

        return $this->created($model);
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
        $model = $this->updateEntity($id, $input);

        return $this->ok($model);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        return $this->model->findOrFail($id)->delete() ? $this->ok() : $this->failed();
    }

    /**
     * Get a new query on the model and apply all the standard search options
     * Allows filtering on any model properties
     *
     * @param array Associative array of search options
     * @TODO Allow sorting, paging, and field selecting, and relationship selecting?
     */
    protected function search(array $options)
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

    /**
     * Get a new query on the model
     */
    protected function query()
    {
        $class = $this->class;

        return $class::query();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  $input
     * @param  $only    Only use these keys from input and only validate those keys
     * @return Eloquent The new model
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
     * Update the specified resource in storage.
     *
     * @param  int      $id
     * @return Eloquent the model after update
     *
     * @throws ValidationException If the input fails the models validation rules
     */
    protected function updateEntity($id, array $input)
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
     * Successful response
     *
     * @param mixed $data
     */
    protected function ok($data = null)
    {
        return Response::json($data, 200);
    }

    /**
     * Successful response on creation
     *
     * @param Eloquent $data
     */
    protected function created(Eloquent $data)
    {
        return Response::json($data, 201);
    }

    /**
     * Get the validator for this model
     *
     * @param array $input The input to validate
     * @param array $only Only use these keys from input and only validate those keys
     */
    protected function validator(array $input, array $only=null)
    {
        $class = $this->class;
        $rules = $class::$rules;
        if ($only) {
            $rules = array_only($rules, $only);
        }

        return Validator::make($input, $rules);
    }
}
