<?php

View::composer('sitemap', function($view)
{
    $view->with('properties', Property::all())
            ->with('specials', Special::all())
            ->with('posts', Post::all())
            ->with('pages', Page::all());
});
