<!doctype html>
<html xmlns:ng="http://angularjs.org">
    <head>
        <meta name="fragment" content="!">
        <title>[[ $model->meta['title'] ]] | [[ Config::get('seo.default.title') ]]</title>
        <meta charset="UTF-8">
        <meta name="description" content="[[ $model->meta['description'] ]]">
        <meta name="keywords" content="[[ $model->meta['keywords'] ]] ]]">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <link rel="icon" type="image/x-icon" href="favicon.ico">

        <!-- facebook og tags -->
        <meta property="og:site_name" content="Catered To Vacation Homes" />
        <meta property="og:title" content="[[ $model->meta['title'] ]]" />
        <meta property="og:url" content="[[ $model->meta['ogUrl'] ]]" />
        <meta property="og:type" content="website" />
        <meta property="og:description" content="[[ $model->meta['description'] ]]" />

        @foreach ($model->meta['ogImages'] as $img)
        <meta property="og:image" content="[[ $img['url'] ]]" />
        <meta property="og:image:type" content="[[ $img['type'] ]]" />
        <meta property="og:image:width" content="[[ $img['width'] ]]" />
        <meta property="og:image:height" content="[[ $img['height'] ]]" />
        @endforeach

    </head>
    <body>
        <!-- header content footer -->
        <section id="content" class="container transition">

        </section>

        <p id="footer-credit" >
            &copy; 2014 Catered To Vacation Homes<br/>Design &amp; Development by <a href="http://www.designwerk.co.uk" alt="Design and Development by Designwerk" target="_blank">Designwerk</a><br/>Marketing &amp; Consulting by <a href="http://www.momentuminteractive.com/" alt="Marketing and Consulting by Momentum Interactive" target="_blank">Momentum Interactive</a>
        </p>

        <!-- Cookie statement -->
        <div id="cookie-policy" class="clearfix" ng-hide="cookieHide">
            <p>By continuing to use our site you accept our <a ui-sref="page({id: 'cookie-policy'})">cookie policy</a></p>
            <a ng-click="cookieStrip.hide()" class="glyphicon glyphicon-remove remove"></a>
        </div>

    </body>
</html>
