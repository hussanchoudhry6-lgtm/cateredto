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

        $model = $class::where('slug', $matches[1])->first();
        if (!$model) {
            return $this->fallback();
        }

        $meta = $model->meta;
        if (!$meta) {
            return $this->fallback();
        }

        $meta['title'] .= ' | ' . Config::get('seo.title');

        return $this->show($model->meta);
    }

    protected function fallback()
    {
        $meta = [
            'title'         => Config::get('seo.title'),
            'description'   => Config::get('seo.description'),
            'keywords'      => Config::get('seo.keywords'),
            'ogUrl'         => Config::get('seo.ogUrl'),
            'ogImages'      => Config::get('seo.ogImages'),
        ];

        return $this->show($meta);
    }

    protected function show($meta)
    {
        $meta['description'] = metaTruncate($meta['description'], 160);
        $meta['keywords'] = metaTruncate($meta['keywords'], 160);

        Blade::setContentTags('[[', ']]', false);
        Blade::setContentTags('[[[', ']]]', true);
        return View::make('crawler')
                ->with('meta', $meta);
    }
}
