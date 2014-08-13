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
        $category = Input::get('category');
        $search = Input::get('search');

        $query = Post::{$scope}();
        if ($category) {
            $query->whereHas('categories', function($query) use ($category)
            {
                $query->where('slug', $category);
            });
        }
        if ($search) {
            $query->whereNested(function($query) use ($search)
            {
                $query->where('title', 'like', "%$search%");
                $query->orWhere('summary', 'like', "%$search%");
                $query->orWhere('content', 'like', "%$search%");
            });
        }

        return $query->get();
    }

    public function categories()
    {
        return Category::select('name', 'slug')->get();
    }

    public function show($id)
    {
        $post = Post::detailed()
                ->where('slug', $id)
                ->firstOrFail();

        return $post;
    }
}
