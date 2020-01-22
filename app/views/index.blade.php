<!doctype html>
<!--[if (!IE) | (gte IE 9)]><!--><html xmlns:ng="http://angularjs.org" id="ng-app" ng-app="cateredTo" ng-controller="IndexCtrl"><!--<![endif]-->
<!--[if lte IE 8]><html xmlns:ng="http://angularjs.org" id="ng-app" class="ie" ng-app="cateredTo" ng-controller="IndexCtrl"><![endif]-->
    <head>
        <meta name="fragment" content="!">
        <title ng-bind="head.title">[[ Config::get('seo.title') ]]</title>
        <meta charset="UTF-8">
        <meta name="description" ng-attr-content="{{ head.description }}" content="[[ Config::get('seo.description') ]]">
        <meta name="keywords" ng-attr-content="{{ head.keywords }}" content="[[ Config::get('seo.keywords') ]]">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <link rel="icon" type="image/x-icon" href="favicon.ico">
        <!-- Visual Captcha CSS -->
        <link media="all" rel="stylesheet" type="text/css" href="/components/visualcaptcha.angular/visualcaptcha.css">
        <!-- Main CSS -->
        <!--[if (!IE) | (gte IE 9)]><!--><link media="all" rel="stylesheet" type="text/css" href="/styles/main.css?[[ $version ]]"><!--<![endif]-->
        <!--[if lte IE 8]><link media="all" rel="stylesheet" type="text/css" href="/styles/main.ie.css"><![endif]-->
        <!-- Webtype -->
        <link media="all" rel="stylesheet" type="text/css" href="//cloud.webtype.com/css/6692c1c3-416c-4d84-99c5-b5c192e34e6d.css"  />
        <!-- Cloud typography -->
        <link media="all" rel="stylesheet" type="text/css" href="//cloud.typography.com/6993712/610724/css/fonts.css" />

        <link rel="stylesheet" href="/scripts/vendor/angular-cookie-law.min.css">

        <!-- facebook og tags -->
        <meta property="og:site_name" content="Catered To Vacation Homes" />
        <meta property="og:title" ng-attr-content="{{ head.title }}" content="[[ Config::get('seo.title') ]]" />
        <meta property="og:url" ng-attr-content="{{ head.ogUrl }}" content="[[ Config::get('seo.ogUrl') ]]" />
        <meta property="og:type" content="website" />
        <meta property="og:image" ng-attr-content="{{ head.ogImage }}" content="[[ Config::get('seo.ogImage') ]]" />
        <meta property="og:description" ng-attr-content="{{ head.description }}" content="[[ Config::get('seo.description') ]]" />

        <!--[if lte IE 8]>
            <script type="text/javascript" src="/components/html5shiv/dist/html5shiv.min.js"></script>
            <script type="text/javascript" src="/components/respondJs/dest/respond.matchmedia.addListener.min.js"></script>
            <script type="text/javascript" src="/components/respondJs/dest/respond.min.js"></script>
            <link media="all" rel="stylesheet" type="text/css" href="/compat/grid.css" />
            <link media="all" rel="stylesheet" type="text/css" href="/compat/ie.css" />
            <script type="text/javascript" src="/compat.min.js?[[ $version ]]"></script>
            <script type="text/javascript">
                document.createElement('header');
                document.createElement('section');
                document.createElement('footer');
                document.createElement('nav');
                document.createElement('tiny');
                document.createElement('time');
            </script>
        <![endif]-->

        <!-- Cache common templates -->
        <script type="text/ng-template" id="views/header.html">
            [[ file_get_contents(public_path('views/header.html')) ]]
        </script>
        <script type="text/ng-template" id="views/footer.html">
            [[ file_get_contents(public_path('views/footer.html')) ]]
        </script>

    </head>
    <body ng-class="{loading: loading()}">
        <cookie-law-banner position="bottom" message="Privacy Notice: Our site uses cookies for analytics and to improve our content and services. By continuing to use our site, you agree to our use of cookies. For more information, including how to change your settings, see our privacy policy."></cookie-law-banner>

        <!-- header content footer -->
        <section id="content" class="container transition" ng-class="{home: isHome}">

            <div class="print-hide row" ng-include="'views/header.html'"></div>

            <div id="loading" ng-show="loading()">
                <div class="small" ng-show="!sendBooking">
                    <img class="push-bottom-half" src="/images/loading_shell.gif" />
                    <p>Loading...</p>
                </div>
                <div class="large" ng-show="sendBooking">
                    <img class="push-bottom-half" src="/images/loading_shell.gif" />
                    <p >Please wait, we are processing your booking</p>
                </div>
            </div>

            <!-- main content -->
            <div id="body-content-container" class="row">
                <div id="gradient"></div>
                <div id="body-background"></div>
                <div id="footer-background" class="hidden-sm hidden-xs"></div>
                <div class="contain-padding view-container">
                    <div ui-view></div>
                </div>
                <div ng-include="'views/footer.html'"></div>
            </div>

        </section>

        <p id="footer-credit" >
            &copy; 2014 Catered To Vacation Homes<br/>Design &amp; Development by <a href="http://www.designwerk.co.uk" alt="Design and Development by Designwerk" target="_blank">Designwerk</a><br/>Marketing &amp; Consulting by <a href="http://www.momentuminteractive.com/" alt="Marketing and Consulting by Momentum Interactive" target="_blank">Momentum Interactive</a>
        </p>

        <!-- Google Analytics -->
        <script type="text/javascript">
            [[ $analytics ]]
        </script>
        <!-- End Google Analytics -->

        <script>
            (function(d, s, id) {
              var js, fjs = d.getElementsByTagName(s)[0];
              if (d.getElementById(id)) {return;}
              js = d.createElement(s); js.id = id;
              js.src = "//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-541964386990f157";
              fjs.parentNode.insertBefore(js, fjs);
            }(document, 'script', 'addthis-jssdk'));

            var addthis_share = {
                templates: {
                    twitter: '{{title}} {{url}} via @cateredtostjohn #stjohn #usvi',
                }
            }
        </script>

        <script type="text/javascript">
        /* <![CDATA[ */
        var google_conversion_id = 1070116882;
        var google_custom_params = window.google_tag_params;
        var google_remarketing_only = true;
        /* ]]> */
        </script>
        <script type="text/javascript" src="//www.googleadservices.com/pagead/conversion.js">
        </script>
        <!-- Global site tag (gtag.js) - Google Ads: 803169929 --> <script async src="https://www.googletagmanager.com/gtag/js?id=AW-803169929"></script> <script> window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', 'AW-803169929'); </script> 
        <noscript>
        <div style="display:inline;">
        <img height="1" width="1" style="border-style:none;" alt="" src="//googleads.g.doubleclick.net/pagead/viewthroughconversion/1070116882/?value=0&amp;guid=ON&amp;script=0"/>
        </div>
        </noscript>

        <!-- EVERYTHING -->
        <script type="text/javascript" src="/vendor.min.js?[[ $version ]]"></script>
        <script type="text/javascript" src="/CateredTo.min.js?[[ $version ]]"></script>

        <script src="/scripts/vendor/angular-cookie-law.min.js"></script>

        <script type="text/javascript">
            angular.module('cateredTo').factory('StartupInfo', function() { return [[ json_encode($startupInfo) ]]; });
        </script>

    </body>
</html>
