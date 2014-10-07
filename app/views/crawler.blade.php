<!doctype html>
<html xmlns:ng="http://angularjs.org">
    <head>
        <meta name="fragment" content="!">
        <title>[[ $meta['title'] ]] | [[ Config::get('seo.default.title') ]]</title>
        <meta charset="UTF-8">
        <meta name="description" content="[[ $meta['description'] ]]">
        <meta name="keywords" content="[[ $meta['keywords'] ]] ]]">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <link rel="icon" type="image/x-icon" href="favicon.ico">

        <!-- facebook og tags -->
        <meta property="og:site_name" content="Catered To Vacation Homes" />
        <meta property="og:title" content="[[ $meta['title'] ]] | [[ Config::get('seo.default.title') ]]" />
        <meta property="og:url" content="[[ $meta['ogUrl'] ]]" />
        <meta property="og:type" content="website" />
        <meta property="og:description" content="[[ $meta['description'] ]]" />

        @foreach ($meta['ogImages'] as $img)
        <meta property="og:image" content="[[ $img['url'] ]]" />
        @if (isset($img['type']))
        <meta property="og:image:type" content="[[ $img['type'] ]]" />
        @endif
        @if (isset($img['width']))
        <meta property="og:image:width" content="[[ $img['width'] ]]" />
        @endif
        @if (isset($img['height']))
        <meta property="og:image:height" content="[[ $img['height'] ]]" />
        @endif
        @endforeach

    </head>
    <body>



    </body>
</html>
