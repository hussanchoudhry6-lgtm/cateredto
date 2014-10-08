<?php

class CrawlerController extends Controller
{
    public function index($path)
    {
        $meta = $this->checkForSection($path);
        if ($meta) {
            return $this->show($meta);
        }

        $patterns = [
            '/^\/specials\/([^\/]+)$/'    => 'Special',
            '/^\/blog\/([^\/]+)$/'        => 'Post',
            '/^\/about\/([^\/]+)$/'       => 'Page',
            '/^\/([^\/]+)$/'              => 'Property',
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

        $meta['title'] .= ' | ' . Config::get('seo.title_tail');

        return $this->show($model->meta);
    }

    protected function checkForSection($path)
    {
        $patterns = [
            '/^\/specials$/' => array(
                'title' => 'Specials',
                'description' => 'Special offers on our vacation rental villas on St. John, USVI.',
                'keywords' => 'special, special offer, deal, bargain ' . Config::get('seo.keywords'),
                'ogUrl' => url('/#!/specials'),
                'ogImages' => Config::get('seo.ogImages'),
            ),
            '/^\/blog$/' => array(
                'title' => 'Blog',
                'description' => 'The latest blog articles regarding St. John, USVI.',
                'keywords' => 'blog, article, story, news ' . Config::get('seo.keywords'),
                'ogUrl' => url('/#!/blog'),
                'ogImages' => Config::get('seo.ogImages'),
            ),
            '/^\/villas$/' => array(
                'title' => 'Search',
                'description' => 'Find your perfect holiday villa on the island of St. John, USVI.',
                'keywords' => 'search, find, choice, browse ' . Config::get('seo.keywords'),
                'ogUrl' => url('/#!/villas'),
                'ogImages' => Config::get('seo.ogImages'),
            ),
            '/^\/villas\/map$/' => array(
                'title' => 'Map Search',
                'description' => 'Find your perfect holiday villa by location on the island of St. John, USVI.',
                'keywords' => 'search, find, choice, browse, map ' . Config::get('seo.keywords'),
                'ogUrl' => url('/#!/villas/map'),
                'ogImages' => Config::get('seo.ogImages'),
            ),
            '/^\/contact$/' => array(
                'title' => 'Contact Us',
                'description' => 'Inquire about our holiday villas on the island of St. John, USVI.',
                'keywords' => 'contact, email, question, inquire, inquiry ' . Config::get('seo.keywords'),
                'ogUrl' => url('/#!/contact'),
                'ogImages' => Config::get('seo.ogImages'),
            ),
        ];

        foreach ($patterns as $patt => $meta) {
            if (preg_match($patt, $path)) {
                $meta['title'] .= ' | ' . Config::get('seo.title_tail');
                return $meta;
            }
        }

        return null;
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
