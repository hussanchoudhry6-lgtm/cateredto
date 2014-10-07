<?php

class SitemapController extends Controller
{
    public function index()
    {
        return View::make('sitemap')
                ->with('properties', Property::all())
                ->with('specials', Special::all())
                ->with('posts', Post::all())
                ->with('pages', Page::all());
    }
}
