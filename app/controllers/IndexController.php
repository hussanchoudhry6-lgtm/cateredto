<?php

class IndexController extends Controller
{
    public function index()
    {
        $startup = StartupInfo::vague()->first();
        $startup->weather = Weather::vague()->first();
        $startup->home_feed_offset = rand(0, Property::count() - 5);

        $analytics = '';
        $id = Config::get('app.google_analytics.id');
        if (!empty($id)) {
            $analytics = <<<EOF
            (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
            (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
            m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
            })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

            ga('create', '$id', 'auto');
EOF;
        }

        $filepath = public_path('version.txt');
        if (file_exists($filepath)) {
            $hash = file_get_contents($filepath);
        } else {
            $hash = uniqid();
        }

        Blade::setContentTags('[[', ']]', false);
        Blade::setContentTags('[[[', ']]]', true);
        return View::make('index')
                ->with('startupInfo', $startup)
                ->with('analytics', $analytics)
                ->with('version', $hash);
    }
}
