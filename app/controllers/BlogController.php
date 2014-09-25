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

        if (Input::has('count')) {
            return $query->count();
        }

        $page = Input::get('page', 1);
        $perPage = Input::get('perPage', 3);

        $results = $query->limit($perPage)
                ->offset(($page - 1) * $perPage)
                ->get();

        if (in_array($scope, ['home']) || in_array($scope, ['blog']) ) {
            $this->truncateField($results, 'summary', 100);
        }

        return $results;
    }

    public function firstStickyPost()
    {
        $post = Post::blog()
                ->where('is_sticky', '=', 1)
                ->first();

        if (empty($post)) {
            $post = Post::blog()->first();
        }

        return $post;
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

        $gallery = $post->makeImageGallery();
        $post->content = $gallery['content'];
        $post->image_gallery = $gallery['sources'];

        return $post;
    }
}
