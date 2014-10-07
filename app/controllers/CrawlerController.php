<?php

class CrawlerController extends Controller
{
    public function index($path)
    {
        $patterns = [
            '/^\/specials\/([^\/]+)$/'    => 'Special',
            '/^\/blog\/([^\/]+)$/'        => 'Post',
            '/^\/about\/([^\/]+)$/'       => 'Page',
            '/^\/([^\/]+)$/'              => 'Property',


            // '/^\/specials'              => 'Special',
            // '/^\/blog'                  => 'Special',
        ];

        $class = null;
        $matches = null;
        foreach ($patterns as $patt => $modelName) {
            if (preg_match($patt, $path, $matches)) {
                $class = $modelName;
                break;
            }
        }

        if (!$class) {
            return $this->fallback();
        }

        // return "Path: $path, Class: $class, Matches: " . print_r($matches, true);
        $model = $class::where('slug', $matches[1])->first();
        if (!$model) {
            return $this->fallback();
        }

        Blade::setContentTags('[[', ']]', false);
        Blade::setContentTags('[[[', ']]]', true);
        // return "Meta: " . print_r($model->meta, true);
        return View::make('crawler')
                ->with('model', $model);
    }

    protected function fallback()
    {
        $ctrl = App::make('IndexController');
        return $ctrl->index();
    }
}
