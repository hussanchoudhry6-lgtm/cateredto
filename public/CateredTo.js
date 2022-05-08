'use strict';

angular.module('dw-ng-commons', ['ui.bootstrap']);

'use strict';

angular.module('dw-ng-commons')
.factory('Alert', [

        '$modal',
function($modal)
{
    return function(message, callback, title)
    {
        $modal.open({
            windowClass: 'dwalert alert',
            templateUrl: 'dwalert/alert.html',
            resolve: {
                title: function() { return title; },
                message: function() { return message; },
                callback: function() { return callback; }
            },
            controller: ['$scope', '$modalInstance', 'title', 'message', 'callback', function($scope, $modalInstance, title, message, callback)
            {
                $scope.title = title ? title : 'Alert';
                $scope.message = message;
                $scope.callback = callback;

                $scope.ok = function() {
                    if ($scope.callback) {
                        $scope.callback();
                    }
                    $modalInstance.close();
                }
            }]
        });
    };
}])

.run([
        '$templateCache',
function($templateCache)
{
    $templateCache.put('dwalert/alert.html',
  '<div class="modal-header">'
    + '<button type="button" ng-click="ok()" class="close">×</button>'
    + '<h3>{{title}}</h3>'
+ '</div>'
+ '<div class="modal-body">'
    + '<div class="confirm-message">{{message}}</div>'
+ '</div>'
+ '<div class="modal-footer">'
    + '<button type="button" class="btn btn-primary ok" ng-click="ok()">OK</button>'
+ '</div>'
    );
}]);

'use strict';

angular.module('dw-ng-commons')
.factory('Confirm', [

        '$modal',
function($modal)
{
    return function(message, callback)
    {
        $modal.open({
            windowClass: 'dwalert confirm',
            templateUrl: 'views/confirm.html',
            resolve: {
                title: function() { return title; },
                message: function() { return message; },
                callback: function() { return callback; }
            },
            controller: ['$scope', '$modalInstance', 'title', 'message', 'callback', function($scope, $modalInstance, title, message, callback)
            {
                $scope.title = title ? title : 'Alert';
                $scope.message = message;
                $scope.callback = callback;

                $scope.yes = function() {
                    if ($scope.callback) {
                        $scope.callback();
                    }
                    $modalInstance.close();
                }

                $scope.no = function() {
                    $modalInstance.close();
                }
            }]
        });
    };
}])

.run([
        '$templateCache',
function($templateCache)
{
    $templateCache.put('dwalert/confirm.html',
  '<div class="modal-header">'
    + '<button type="button" ng-click="no()" class="close">×</button>'
    + '<h3>{{title}}</h3>'
+ '</div>'
+ '<div class="modal-body">'
    + '<div class="confirm-message">{{message}}</div>'
+ '</div>'
+ '<div class="modal-footer">'
    + '<button type="button" class="btn btn-primary yes" ng-click="yes()">Yes</button>'
    + '<button type="button" class="btn btn-default no" ng-click="no()">No</button>'
+ '</div>'
    );
}]);

'use strict';

angular.module('dw-ng-commons')
.factory('ErrorHandler', [

function()
{
    var validation = {};

    return {
        classify: function(name)
        {
            return {
                'has-error': validation[name] !== undefined
            }
        },
        messages: function(name)
        {
            return validation[name];
        },
        setValidationMessages: function(messages)
        {
            validation = messages;
        },
        clear: function()
        {
            validation = {};
        }
    };
}]);

'use strict';

angular.module('dw-ng-commons')
.factory('Loading', [

function()
{
    var loading = false;

    return function Loading(bool)
    {
        if (bool != undefined) {
            loading = bool;
        }
        return loading;
    }
}]);

'use strict';

angular.module('dw-ng-commons')
.factory('DwHttpInterceptor', [

        '$q', 'Loading', '$rootScope', '$timeout',
function($q,   Loading,   $rootScope,   $timeout)
{
    var pending = 0;
    var delay = 500;

    return {
        classify: function(name)
        {
            return {
                'has-error': validation[name] !== undefined
            }
        },
        messages: function(name)
        {
            return validation[name];
        },

        // On request success
        request: function(config)
        {
            pending++;
            $timeout(function()
            {
                if (pending > 0) {
                    Loading(true);
                }
            }, delay);

            // Return the config or wrap it in a promise if blank.
            return config || $q.when(config);
        },

        // On request failure
        requestError: function(rejection)
        {
            // console.log(rejection); // Contains the data about the error on the request.

            // Return the promise rejection.
            return $q.reject(rejection);
        },

        // On response success
        response: function(response)
        {
            if (--pending == 0) {
                Loading(false);
            }

            // Return the response or promise.
            return response || $q.when(response);
        },

        // On response failure
        responseError: function(rejection)
        {
            if (--pending == 0) {
                Loading(false);
            }

            var data = rejection.data;
            if (data.alert) {
                $rootScope.$emit('alert', data.alert);
            }
            else if (data.validation) {
                $rootScope.$emit('validation', data.validation);
            }
            else if (rejection.status == 404) {
                $rootScope.$emit('404', rejection.config.url);
            }
            else {
                $rootScope.$emit('alert', 'Something went wrong.');
            }

            return $q.reject(rejection);
        },

        setLoadingDelay: function(ms)
        {
            delay = parseInt(ms);
        }
    };
}]);

'use strict';

angular.module('dw-ng-commons')
.directive('formGroup', [

function()
{
    return {
        restrict: 'A',
        transclude: true,
        scope: {
            name: '@formGroup'
        },
        template: '<div class="form-group" ng-class="classes()">'
                    + '<div ng-transclude></div>'
                    + '<span class="help-block" ng-repeat="msg in messages()">{{msg}}</span>'
                + '</div>',
        controller: ['$scope', 'ErrorHandler', function($scope, ErrorHandler)
        {
            $scope.classes = function()
            {
                var names = $scope.name.split(',');
                var classes = {};
                for (var i in names) {
                    var res = ErrorHandler.classify(names[i]);
                    for (var x in res) {
                        if (res[x]) {
                            classes[x] = true;
                        }
                    }
                }

                return Object.keys(classes);
            }

            $scope.messages = function()
            {
                var names = $scope.name.split(',');
                var messages = [];
                for (var i in names) {
                    var msgs = ErrorHandler.messages(names[i]);
                    if (msgs) {
                        messages = messages.concat(msgs);
                    }
                }

                return messages;
            }
        }]
    }
}]);

'use strict';

angular.uppercase=function(text){
 return text;
 }
 angular.lowercase=function(text){
 return text;
 }

angular.module('cateredTo', ['ui.router', 'restfulResource', 'ui.bootstrap', 'dw-ng-commons',
        'seo', 'angulartics', 'angulartics.google.analytics', 'mailchimp', 'visualCaptcha',
        'angular-cookie-law', 'ngSanitize'])

.config([

         '$stateProvider', '$urlRouterProvider', '$httpProvider', '$locationProvider',
function ($stateProvider,   $urlRouterProvider,   $httpProvider,   $locationProvider)  {

    $httpProvider.interceptors.push('DwHttpInterceptor');

    $locationProvider
        .html5Mode(false)
        .hashPrefix('!');

    $urlRouterProvider.otherwise('/');

    $stateProvider
    .state('404', {
        url: '/404',
        templateUrl: 'views/404.html'
    });

    $stateProvider
    .state('home', {
        url: '/',
        templateUrl: 'views/home/home.html',
        controller: 'HomeCtrl',
        resolve: {
            data: ['Property', function(Property) {
                console.log("Property init");

                var myHeaders = new Headers();
                myHeaders.append("Content-Type", "application/json");

                var graphql = JSON.stringify({
                    query: "query Home() {\n    home() {\n        properties {\n            id,\n            strName,\n            slug,\n            dblBeds,\n            dblBaths,\n            intOccu,\n            first_pic {\n                property_id,\n                thumbURL,\n                largeURL\n            }\n        },\n        blogPosts {\n            id,\n            title,\n            summary,\n            slug,\n            links {\n                thumb,\n                image\n            }\n        },\n        reviews {\n            id,\n            strReview,\n            strTitle,\n            dblRating,\n            strDisplayName\n        },\n    }\n}",
                    variables: {}
                  })
                var requestOptions = {
                    method: 'POST',
                    headers: myHeaders,
                    body: graphql,
                    redirect: 'follow'
                };

                // return fetch("http://127.0.0.1:9001", requestOptions)
                // .then(function(result) {
                //     return result.json();
                // })
                // .catch(function(error) {
                //     console.log('error', error)
                // });

                return fetch("http://109.169.46.78:9003", requestOptions)
                .then(function(result) {
                    return result.json();
                })
                .catch(function(error) {
                    console.log('error', error)
                });
            }]
        }
    });

    $stateProvider
    .state('blog', {
        url: '/blog',
        abstract: true,
        templateUrl: 'views/blog/menu.html',
        controller: 'BlogCtrl',
        resolve: {
            categories: ['$http', function($http) {
                return $http.get('/api/categories').then(function(response) {
                    return response.data;
                });
            }]
        }
    })
    .state('blog.main', {
        url: '',
        templateUrl: 'views/blog/landing.html',
        controller: 'BlogDetailCtrl',
        resolve: {
            post: ['Post', '$stateParams', function(Post, $stateParams) {
                return Post.firstSticky().$promise.then(function(data) {
                    return data;
                });
            }],
            recent: ['Post', '$stateParams', function(Post, $stateParams) {
                var args = {scope: 'blog', category: $stateParams.category, search: $stateParams.search, page: $stateParams.page};
                return Post.query(args).$promise.then(function(data) {
                    return data;
                });
            }]
        }
    })
    .state('blog.list', {
        url: '/search?page&category&search',
        templateUrl: 'views/blog/listing.html',
        controller: 'BlogListCtrl',
        resolve: {
            posts: ['Post', '$stateParams', function(Post, $stateParams) {
                var args = {scope: 'blog', category: $stateParams.category, search: $stateParams.search, page: $stateParams.page};
                return Post.query(args).$promise.then(function(data) {
                    return data;
                });
            }],
            count: ['$http', '$stateParams', function($http, $stateParams) {
                var args = {count: true, page: $stateParams.page, category: $stateParams.category, search: $stateParams.search};
                return $http({url: '/api/posts', params: args}).then(function(response) {
                    return response.data;
                });
            }]
        }
    })
    .state('blog.detail', {
        url: '/{slug:.+}',
        templateUrl: 'views/blog/detail.html',
        controller: 'BlogDetailCtrl',
        resolve: {
            post: ['Post', '$stateParams', function(Post, $stateParams) {
                return Post.get({id: $stateParams.slug}).$promise.then(function(data) {
                    return data;
                });
            }],
            recent: function () {
                return false;
            }
        }
    });

    $stateProvider
    .state('contact', {
        url: '/contact',
        templateUrl: 'views/contacts/contact.html',
        controller: 'ContactCtrl'
    });

    $stateProvider
    .state('page', {
        url: '/about/{id}',
        templateUrl: 'views/about/pages.html',
        controller: 'PageCtrl',
        resolve: {
            page: ['Page', '$stateParams', function(Page, $stateParams) {
                return Page.get({id: $stateParams.id}).$promise.then(function(data) {
                    return data;
                });
            }],
            properties: ['Property', function(Property) {
                return Property.query().$promise.then(function(data) {
                    return data;
                });
            }]
        }
    });

    $stateProvider
    .state('villas', {
        url: '/villas',
        templateUrl: 'views/search/search.html',
        controller: 'SearchCtrl',
        resolve: {
            options: ['$http', function($http) {
                var amenities = '{"amenities":["Air Conditioning","Pool","Hot Tub","Children Welcome"]}';
                return JSON.parse(amenities);
            }],
            properties: ['Search', function(Search) {
                return Search.fetchResults().$promise.then(function(data) {
                    return data;
                });
            }]
        }
    }).state('villas.map', {
        url: '/map',
        templateUrl: 'views/search/map.html',
        controller: 'MapCtrl'
    });

    $stateProvider
    .state('specials', {
        url: '/specials',
        abstract: true,
        template: '<div ui-view></div>',
        controller: 'SpecialsCtrl',
        resolve: {
            specials: ['Special', function(Special) {
                return Special.query().$promise.then(function(data) {
                    return data;
                });
            }],
            properties: ['Property', function(Property) {
                return Property.query().$promise.then(function(data) {
                    return data;
                });
            }]
        }
    })
    .state('specials.listing', {
        url: '',
        templateUrl: 'views/search/specials-listing.html'
    })
    .state('specials.detail', {
        url: '/{slug:.+}',
        templateUrl: 'views/search/specials-detail.html',
        controller: 'SpecialsDetailCtrl',
        resolve: {
            slug: ['Special', '$stateParams', function(Special, $stateParams) {
                return $stateParams.slug;
            }]
        }
    });

    $stateProvider
    .state('favorites',{
        url: '/favorites',
        templateUrl: 'views/favorites/favorites.html',
        controller: 'FavoriteCtrl',
        resolve: {
            favorites: ['Search', function(Search) {
                return Search.fetchFavorites().$promise.then(function(data) {
                    return data;
                });
            }]
        }
    });

    $stateProvider
    .state('villa', {
        abstract: true,
        url: '/{slug}',
        templateUrl: 'views/villa/villa.html',
        controller: 'VillaCtrl',
        resolve: {
            villa: ['Property', '$stateParams', function(Property, $stateParams) {
                return Property.get({id: $stateParams.slug}).$promise.then(function(data) {
                    return data;
                });
            }]
        }
    })
    .state('villa.description', {
        url: '',
        templateUrl: 'views/villa/description.html'
    })
    .state('villa.map', {
        url: '/map',
        templateUrl: 'views/villa/map.html',
        controller: 'MapCtrl'
    })
    .state('villa.floorplans', {
        url: '/floorplans',
        templateUrl: 'views/villa/floorplans.html'
    })
    .state('villa.amenities', {
        url: '/amenities',
        templateUrl: 'views/villa/amenities.html'
    })
    .state('villa.reviews', {
        url: '/reviews',
        templateUrl: 'views/villa/reviews.html'
    })
    .state('villa.rates', {
        url: '/rates',
        templateUrl: 'views/villa/rates.html'
    })
    .state('villa.availability', {
        url: '/availability',
        templateUrl: 'views/villa/availability.html'
    });


    $stateProvider
    .state('booking', {
        abstract: true,
        url: '/booking',
        templateUrl: 'views/booking/booking.html',
        controller: 'BookingCtrl',
        resolve: {
            booking: ['Booking', function(Booking) {
                return Booking.get().$promise.then(function(data) {
                    return data;
                });
            }],
            terms: ['$http', function($http) {
                return $http.get('/api/content/Terms and Conditions').then(function(response) {
                    return response.data;
                });
            }]
        }
    })
    .state('booking.details', {
        url: '/details',
        templateUrl: 'views/booking/details.html'
    })
    .state('booking.summary', {
        url: '/summary',
        templateUrl: 'views/booking/summary.html'
    })
    .state('booking.confirmation', {
        url: '/confirmation',
        templateUrl: 'views/booking/confirmation.html',
    });

}]);

'use strict';

angular.module('cateredTo')
.controller('BlogCtrl', [

        '$scope', 'categories', '$state',
function($scope,   categories,   $state)
{
    $scope.categories = categories;
    $scope.blog = {
        count: 0,
        posts: [],
        pages: [],
        search: null,
        category: null,
        page: 1,
    };

    $scope.head.set({
        title: 'Blog'
    });

    $scope.searchBlog = function()
    {
        $state.go('blog.list', {
            search: $scope.blog.search,
            category: $scope.blog.category,
            page: $scope.blog.page
        });
    };

    $scope.setCategory = function(slug)
    {
        if ($scope.blog.category == slug) {
            $scope.blog.category = null;
        } else {
            $scope.blog.category = slug;
        }
        $scope.searchBlog();
    };

    $scope.setPage = function(page)
    {
        $scope.blog.page = page;
        $scope.searchBlog();
    };

}]);

'use strict';

angular.module('cateredTo')
.controller('BlogDetailCtrl', [

        '$scope', 'post', 'recent', '$sce', '$http',
function($scope,   post,   recent,   $sce,   $http)
{
    $scope.post = post;
    $scope.recent = recent;
    $scope.post.trustedHtml = $sce.trustAsHtml(post.content);
    $scope.imageGallery = {
        list: post.image_gallery,
        source: post.image_gallery ? post.image_gallery[0] : null
    };

    $scope.head.set({
        title: post.title,
        description: post.meta_description,
        keywords: post.meta_keywords,
        ogImage: post.links.image
    });

    $scope.next = false;
    $scope.previous = false;

    if(post.navigation.next){
        $scope.next = '/#blog/' + post.navigation.next;
    }

    if(post.navigation.previous){
        $scope.previous = '/#blog/' + post.navigation.previous;
    }

}]);

'use strict';

angular.module('cateredTo')
.controller('BlogListCtrl', [

        '$scope', 'posts', '$sce', 'count',
function($scope,   posts,   $sce,   count)
{
    $scope.blog.posts = posts;
    $scope.count = parseInt(count);

    $scope.head.set({
        title: 'Blog'
    });

    // Find out number of pages
    var perPage = 3;
    var pages = [1];
    var i = 2;
    while (count > (i - 1) * perPage) {
        pages.push(i);
        i++;
    }

    $scope.blog.pages = pages;

}]);

'use strict';

angular.module('cateredTo')
.controller('BookingCtrl', [

        '$scope', 'booking', 'UsStates', 'Countries', '$state', '$sce', 'terms', '$rootScope', 'Loading',
function($scope,   booking,   UsStates,   Countries,   $state,   $sce,   terms,   $rootScope,   loading)
{
    function init()
    {
        $scope.step = currentStep();
    }


    $scope.booking = booking;
    $scope.card = {};
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;
    $scope.terms = $sce.trustAsHtml(terms);
    $scope.step = null;
    $rootScope.sendBooking = false;


    $scope.head.set({
        title: 'Booking'
    });

    var steps = {
        'booking.details': {
            name: 'details',
            nextButton: 'Next',
            backButton: 'Edit Booking',
            next: function()
            {
                $scope.booking = angular.extend($scope.booking, $scope.card);
                $scope.booking.$update(function()
                {
                    $scope.eCommerce.step2($scope.booking);
                    $state.go('booking.summary');
                });
            },
            back: function()
            {
                $state.go('villa.description', {slug: booking.property.slug});
            }
        },
        'booking.summary': {
            name: 'summary',
            nextButton: 'Finalize',
            backButton: 'Edit Details',
            next: function()
            {
                $rootScope.sendBooking = true;
                $scope.booking = angular.extend($scope.booking, $scope.card);

                loading(true);
                $scope.booking.$finalize(function()
                {
                    $rootScope.sendBooking = false;
                    $scope.eCommerce.finalize($scope.booking);
                    $state.go('booking.confirmation');
                });
            },
            back: function()
            {
                $state.go('booking.details', {slug: booking.property.slug});
            }
        },
        'booking.confirmation': {
            name: 'confirmation',
            printButton: true,
            initialize: function()
            {
                if (!window.ga) {
                    return;
                }

                var ga = window.ga;
                ga(function()
                {
                    ga('require', 'ecommerce');

                    var trans = {
                        'id': $scope.booking.id,
                        'affiliation': '',
                        'revenue': parseFloat($scope.booking.dblTotalGoods),
                        'shipping': 0,
                        'tax': parseFloat($scope.booking.dblTotalTax),
                        'currency': 'USD'
                    };

                    var item = {
                        'id': $scope.booking.id,
                        'name': $scope.booking.property.strName,
                        'sku': $scope.booking.property.strPropId,
                        'category': 'Villa Reservation',
                        'price': parseFloat($scope.booking.dblTotalGoods),
                        'quantity': '1',
                        'currency': 'USD'
                    };

                    // if (window.console) {
                    //     window.console.log($scope.booking);
                    //     window.console.log(trans);
                    //     window.console.log(item);
                    // }

                    ga('ecommerce:addTransaction', trans);
                    ga('ecommerce:addItem', item);
                    ga('ecommerce:send');
                });
            }
        },
    };

    $scope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams)
    {
        $scope.step = currentStep();
        if ($scope.step.initialize) {
            $scope.step.initialize();
        }
    });

    $scope.requote = function()
    {
        $scope.booking.$requote();
    };

    $scope.stepName = function()
    {
        return $state.current.name;
    };

    function currentStep()
    {
        return steps[$state.current.name];
    }

    init();

}]);

'use strict';

angular.module('cateredTo')
.controller('CaptchaCtrl', [

         '$scope',
function( $scope )
{
    $scope.captchaOptions = {
        imgPath: '/images/captcha',
        captcha: { numberOfImages: 5 },
        // use init callback to get captcha object
        init: function ( captcha ) {
            $scope.captcha = captcha;
        }
    };
}]);

'use strict';

angular.module('cateredTo')
.controller('ContactCtrl', [

        '$scope', '$http', '$location', 'Alert',
function($scope,   $http,   $location,   alertModal)
{
    $scope.sent = false;
    $scope.form = {
        name: null,
        phone: null,
        email: null,
        comment: null,
        captcha: null
    };

    $scope.head.set({
        title: 'Contact Us',
        description: 'Inquire about our holiday villas on St. John, USVI.'
    });

    $scope.sendEmail = function ()
    {
        // if !isVisualCaptchaFilled
        //    show error
        //    return

        var captcha = $scope.captcha.getCaptchaData();
        if ( !captcha.valid ) {
            alertModal('Please perform the captcha below.');
            return;
        }

        $scope.form[captcha.name] = captcha.value;

        $http.post('/api/contact', $scope.form)
        .success(function()
        {
            $scope.sent = true;
        });
    };

    $scope.captchaOptions = {
        imgPath: '/images/captcha/',
        captcha: {
            numberOfImages: 5,
            url: $location.protocol() + '://' + $location.host() + ':' + $location.port(),
            routes: {
                start:'/captcha/start',
                image:'/captcha/image',
                audio:'/captcha/audio'
            }
        },
        // use init callback to get captcha object
        init: function ( captcha ) {
            $scope.captcha = captcha;
        }
    };
}]);

'use strict';

angular.module('cateredTo')
.controller('FavoriteCtrl', [

        '$scope', 'favorites', '$modal', '$http', '$q',
function($scope,   favorites,   $modal,   $http,   $q)
{
    $scope.favorites = favorites;
    $scope.search.results.list = favorites;
    $scope.selected = {};

    $scope.head.set({
        title: 'Favorites',
        description: 'My favorite holiday villas on St. John, USVI.'
    });

    $scope.isSelected = function(fav)
    {
        return $scope.selected[fav.id] !== undefined;
    };

    $scope.toggleSelected = function(fav)
    {
        if ($scope.selected[fav.id]) {
            delete $scope.selected[fav.id];
        } else {
            $scope.selected[fav.id] = true;
        }
    };

    $scope.shareFavorites = function()
    {
        var modalInstance = $modal.open({
            templateUrl: 'views/favorites/share.html',
            controller: 'FavoriteModalCtrl',
            windowClass: 'cto-modal',
            resolve: {
                shareUrl: ['$http', function($http)
                {
                    return $http({
                        url: '/api/favorites-url',
                        method: 'post',
                        params: {selection: Object.keys($scope.selected).join(',')}
                    })
                    .then(function(response)
                    {
                        return response.data;
                    });
                }]
            }
        });
    };
}]);


angular.module('cateredTo')
.controller('FavoriteModalCtrl', [

        '$scope', '$modalInstance', '$http', 'shareUrl', '$timeout', '$analytics',
function($scope,   $modalInstance,   $http,   shareUrl,   $timeout,   $analytics)
{
    $scope.email = {
        to: null,
        from: null,
        subject: 'USVI Catered To Favorites',
        message: null,
        url: shareUrl
    };

    $scope.send = function()
    {
        $http.post("/api/favorites-send", $scope.email)
        .success(function()
        {
            $modalInstance.dismiss('done');
            $analytics.eventTrack('Completion', {
                category: 'Form',
                label: 'Properties-Shared'
            });
        });
    };

    $scope.cancel = function () {
        $modalInstance.dismiss('cancel');
    };

    $scope.makeShareToolbox = function()
    {
        // addthis.toolbox('#favorite_share_toolbox', null, {
        //     url: shareUrl
        // });
    };
}]);

'use strict';

angular.module('cateredTo')
.controller('HomeCtrl', [

        '$scope', 'data',
function($scope,   data)
{
    console.log('data: ', data);
    $scope.search.results.list = data.data.home.properties;
    $scope.posts = data.data.home.blogPosts;
    $scope.reviews = data.data.home.reviews;

    $scope.head.set({
        description: 'The on-island experts for St. John, USVI villas and vacation rentals since 1989. Whatever your holiday desires, we cater to you!'
    });
}]);

'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', 'Loading', 'Alert', 'ErrorHandler', '$modal', 'Search', 'Page',
        '$window', '$timeout', 'Head', 'Details', 'MailingList', 'StartupInfo',
        '$location', '$state', 'DwHttpInterceptor', 'eCommerce',

function($scope,       Loading,   alertModal,   ErrorHandler,   $modal,   Search,   Page,
         $window,   $timeout,   Head,   Details,   MailingList,   StartupInfo,
         $location,   $state,   DwHttpInterceptor,   eCommerce)
{
    function doRedirect()
    {
        if(window.location.href === 'https://cateredto.com/#!/le-virage') {
            window.location.replace("https://cateredto.com/#!/southern-breeze");
        }
    }

    function init()
    {
        doRedirect();
        calcIsMobile();
        DwHttpInterceptor.setLoadingDelay(3000);
    }

    $scope.head = Head;
    $scope.search = Search;
    $scope.loading = Loading;
    $scope.details = Details;
    $scope.mailingList = MailingList;
    $scope.startupInfo = StartupInfo;
    $scope.eCommerce = eCommerce;

    $scope.isHome = true;
    $scope.nav = {
        collapsed: true
    };
    $scope.backToResults = 'villas';

    var backToResultsStates = [
        'home',
        'villas',
        'villas.map',
        'favorites',
        'specials.detail'
    ];


    // Page.query().$promise.then(function(data)
    // {
    //     $scope.pages = data;
    // });

    $scope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams)
    {
        $scope.isHome = toState.name == 'home';
        $scope.nav.collapsed = true;

        // Decide whether to show the mailing list popup
        MailingList.decideToPopup();

        // Clear any validation errors from previous form submits
        ErrorHandler.clear();

        // If we transition from a search state to villa detail, copy some search critera over to details
        if (fromState.name == 'villas' || fromState.name == 'villas.map') {
            $scope.details.checkin = $scope.search.args.checkin;
            $scope.details.checkout = $scope.search.args.checkout;
            $scope.details.intAdults = $scope.search.args.adults;
            $scope.details.intChildren = $scope.search.args.children;
        }

        if (backToResultsStates.indexOf(toState.name) != -1) {
            $scope.search.results.backState = toState.name == 'home' ? 'villas' : toState.name;
            $scope.search.results.backStateParams = toParams;
        }
    });

    $scope.$on('$stateChangeError',
    function(event, toState, toParams, fromState, fromParams, error)
    {
        if (window.console) {
            window.console.log('State change error', toState, toParams, fromState, fromParams, error);
        }
    });

    $scope.$on('alert', function(event, msg)
    {
        alertModal(msg);
    });

    $scope.$on('validation', function(event, messages)
    {
        ErrorHandler.setValidationMessages(messages);
    });

    $scope.$on('404', function(event, url)
    {
        doRedirect();
        $state.go('404');
    });

    var lastResize = null;
    var timeout = null;
    $window.onresize = function()
    {
        calcIsMobile();

        lastResize = new Date().getTime();
        if (!timeout) {
            timeout = checkLastResize();
        }
    };

    function calcIsMobile()
    {
        $scope.isMobile = getWindowWidth() < 768;
    }

    function checkLastResize()
    {
        return $timeout(function()
        {
            var time = new Date().getTime();
            if (time - lastResize >= 100) {
                timeout = null;
                $scope.$broadcast('window.resize');
            } else {
                timeout = checkLastResize();
            }
        }, 150);
    }

    function getWindowWidth()
    {
        if (window.innerWidth) {
            return window.innerWidth;
        }
        else if (document.documentElement && document.documentElement.clientHeight) {
            return document.documentElement.clientWidth;
        }
        else if (document.body) {
            return document.body.clientWidth;
        }

        throw 'Unable to get window width.';
    }


    $scope.prevent = function($event)
    {
        $event.preventDefault();
        $event.stopPropagation();
    };

    init();

}]);

'use strict';

angular.module('cateredTo')
.controller('MapCtrl', [

        '$scope',
function($scope)
{
    $scope.selection = null;
    $scope.map = {
        center: {
            latitude: 18.339367,
            longitude: -64.740817
        },
        zoom: 13,
        bounds: {
            northeast: {
                latitude: 18.384435, longitude: -64.647755
            },
            southwest: {
                latitude: 18.289927, longitude: -64.814266
            }
        },
        options: {
            scrollwheel: false,
            minZoom: 11
            // mapTypeId: google.maps.MapTypeId.HYBRID
        }
    };

}]);

'use strict';

angular.module('cateredTo')
.controller('PageCtrl', [

        '$scope', '$sce', 'properties', 'page', '$rootScope',
function($scope,   $sce,   properties,   page,   $rootScope)
{
    $scope.page = page;
    $scope.page.trustedHtml = $sce.trustAsHtml(page.content);
    $scope.properties = properties;


    $scope.head.set({
        title: page.name,
        description: page.content
    });

    $scope.selected = {
        offset: 0
    };

    $scope.feedStyle = function(index)
    {
        return {
            left: (index * 25 - $scope.selected.offset * 25) + '%'
        };
    };

    $scope.next = function()
    {
        $scope.selected.offset += 4;
        if ($scope.selected.offset >= $scope.properties.length) {
            $scope.selected.offset = $scope.properties.length - 1;
        }
    };

    $scope.previous = function()
    {
        $scope.selected.offset -= 4;
        if ($scope.selected.offset < 0) {
            $scope.selected.offset = 0;
        }
    };
}]);

'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', [

        '$scope', '$state', 'options', 'Search', 'properties',
function($scope,   $state,   options,   Search,   properties) {

    function init()
    {
        var state = ($state.current.name !== 'villas') ;
        mapState(state, true);
    }

    Search.results.list = properties;
    $scope.options = options;

    $scope.head.set({
        title: 'Search'
    });


    $scope.toggleMap = function toggleMap()
    {
        var state = ($state.current.name == 'villas') ;
        mapState(state);
    };

    function mapState (state, init)
    {
        if (!state) {
            $scope.mapToggle = 'Show';
            if (!init) $state.go('villas');
        } else {
            $scope.mapToggle = 'Hide';
            if (!init) $state.go('villas.map');
        }
    }

    init();

}]);

'use strict';

angular.module('cateredTo')
.controller('SendInquiryCtrl', [

        '$scope', '$http', 'Details', 'villaName', '$filter', '$modalInstance', '$analytics',
function($scope,   $http,   Details,   villaName,   $filter,   $modalInstance,   $analytics)
{
    $scope.sent = false;
    $scope.form = {
        name: null,
        phone: null,
        email: null,
        villa: villaName,
        arrive: $filter('date')(Details.checkin, "MM/dd/yyyy"),
        depart: $filter('date')(Details.checkout, "MM/dd/yyyy"),
        adults: Details.intAdults,
        children: Details.intChildren,
        message: null,
    };

    $scope.sendEmail = function ()
    {
        $http.post('/api/inquiry', $scope.form)
        .success(function()
        {
            $modalInstance.close('done');
            $analytics.eventTrack('Completion', {
                category: 'Form',
                label: 'Villa Inquiry'
            });
        });
    };

}]);

'use strict';

angular.module('cateredTo')
.controller('SpecialsCtrl', [

        '$scope', 'specials', 'properties',
function($scope,   specials,   properties)
{
    var indexedProperties = indexList(properties);

    $scope.specials = specials;
    $scope.allProperties = properties;
    $scope.selected = {
        special: null
    };

    $scope.head.set({
        title: 'Specials'
    });


    $scope.lookupProperty = function(id)
    {
        if (indexedProperties[id]) {
            return indexedProperties[id];
        }

        return null;
    };

    function indexList(list)
    {
        var indexed = [];
        for (var i = 0; i < list.length; i++) {
            indexed[list[i].id] = list[i];
        }

        return indexed;
    }

}]);

'use strict';

angular.module('cateredTo')
.controller('SpecialsDetailCtrl', [

        '$scope', 'slug', '$state',
function($scope,   slug,   $state)
{
    $scope.special = findSpecial($scope.specials, slug);
    $scope.details.strPromotionCode = $scope.special.coupon;
    $scope.search.results.list = $scope.special.all_properties ?
            $scope.allProperties
            : lookupProperties($scope.special);

    $scope.head.set({
        title: $scope.special.title,
        description: $scope.special.description
    });

    function findSpecial(specials, slug)
    {
        for (var i = 0; i < specials.length; i++) {
            if (specials[i].slug == slug) {
                return specials[i];
            }
        }

        $state.go('specials');
    }

    function lookupProperties(special)
    {
        var list = [];
        for (var i = 0; i < special.property_specials.length; i++) {
            var id = special.property_specials[i].property_id;
            var prop = $scope.lookupProperty(id);
            if (prop) {
                list.push(prop);
            }
        }

        return list;
    }

}]);

'use strict';

angular.module('cateredTo')
.controller('VillaCtrl', [

        '$scope', '$state',  '$modal', 'villa', 'Booking', '$filter', 'Favorite',
        '$interval', 'Loading', '$location', '$window', '$analytics', '$sce',
function($scope,   $state,    $modal,   villa,   Booking,   $filter,   Favorite,
        $interval,   loading,   $location,   $window,    $analytics,   $sce)
{
    function init()
    {
        overrideRatesDates();
        recalcDetails();
        $scope.cycle.play();
        setHead();
        checkWhetherToAddBeachFrontBanner();
        villa.strDesc = villa.strDesc.replace(
            /((http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?)/g,
            '<a target="_blank" href="$1">$1</a>'
        );
        villa.strDesc = $sce.trustAsHtml(villa.strDesc);
    }

    function overrideRatesDates()
    {
        for (var i = 0; i < villa.pricing.length; i++) {
            // if(villa.pricing[i].type === "Thanksgiving") {
            //     villa.pricing[i].dates = "Nov 21st 2020 to Nov 27th 2020";
            // }
            if(villa.pricing[i].type === "Presidents Day") {
                villa.pricing[i].dates = "Feb 17th 2018 to Feb 24th 2018";
            }
            if((villa.pricing[i].year === 2020) && villa.pricing[i].type === "Summer") {
                villa.pricing[i].dates = "Apr 18th 2020 to Dec 17th 2020";
            }
            if((villa.pricing[i].year === 2020) && villa.pricing[i].type === "Winter") {
                villa.pricing[i].dates = "Jan 4th 2020 to Apr 17th 2020";
            }
            if((villa.pricing[i].year === 2021) && villa.pricing[i].type === "Summer") {
                villa.pricing[i].dates = "Apr 17th 2021 to Dec 16th 2021";
            }
            if((villa.pricing[i].year === 2021) && villa.pricing[i].type === "Winter") {
                villa.pricing[i].dates = "Jan 4th 2021 to Apr 16th 2021";
            }
        }
    }

    function checkWhetherToAddBeachFrontBanner()
    {
        $scope.showBeachFrontBanner = (villa.id === 8) ? true : false;
    }

    function setHead()
    {
        if ($state.includes('*.reviews') && $scope.villa.reviews[0]) {
            $scope.head.set({
                title: villa.strName + ' Reviews',
                description: $scope.villa.reviews[0].strReview,
                ogImage: window.location.protocol + '//' + window.location.host + $scope.villa.pictures[0].largeURL
            });
        }
        else {
            $scope.head.set({
                title: $scope.villa.strName,
                description: $scope.villa.strDesc,
                ogImage: window.location.protocol + '//' + window.location.host + $scope.villa.pictures[0].largeURL
            });
        }
    }

    $scope.$on('$stateChangeSuccess', function($event, toState)
    {
        if (/^villa\./.test(toState.name)) {
            setHead();
        }
    });

    $scope.villa = villa;

    //hack specials not to show for
    //https://cateredto.com/#!/2b-at-peter-bay
    $scope.overrideHideSpecials = ($scope.villa.slug === '2b-at-peter-bay');

    $scope.markers = [villa];

    $scope.saved = false;
    $scope.inquirySent = false;

    $scope.monthOffset = 0;
    $scope.months = createMonthsList();
    $scope.today = new Date();
    $scope.today.setHours(12, 0, 0);


    $scope.cycle = {
        idx: 0,
        selected: villa.pictures[0],
        interval: null,
        delay: 4200,
        play: function()
        {
            if (!this.interval) {
                this.interval = $interval(function()
                {
                    $scope.cycle.cycle();
                }, this.delay);
            }
        },
        stop: function()
        {
            if (this.interval) {
                $interval.cancel(this.interval);
                this.interval = null;
            }
        },
        isPlaying: function()
        {
            return !!this.interval;
        },
        cycle: function()
        {
            if (++this.idx >= villa.pictures.length) {
                this.idx = 0;
            }
            this.selected = villa.pictures[this.idx];
        },
        select: function(idx)
        {
            this.idx = idx;
            this.selected = villa.pictures[idx];
        }
    };

    $scope.$on('$destroy', function()
    {
        $scope.cycle.stop();
    });


    var maxOffset = 12;
    $scope.canNextQuarter = function()
    {
        return $scope.monthOffset < maxOffset;
    };

    $scope.canLastQuarter = function()
    {
        return $scope.monthOffset > 0;
    };

    $scope.nextQuarter = function()
    {
        if ($scope.canNextQuarter()) {
            $scope.monthOffset = $scope.monthOffset + 3;
            $scope.months.splice(0, 3);
            $scope.months.push($scope.monthOffset + 3, $scope.monthOffset + 4, $scope.monthOffset + 5);
        }
    };

    $scope.lastQuarter = function()
    {
        if ($scope.canLastQuarter()) {
            $scope.monthOffset = $scope.monthOffset - 3;
            $scope.months.splice(3, 3);
            $scope.months.splice(0, 0, $scope.monthOffset, $scope.monthOffset + 1, $scope.monthOffset + 2);
        }
    };

    $scope.openFloorplan = function (argument) {
        var modalInstance = $modal.open({
            templateUrl: 'views/villa/floorplan.html',
            scope: $scope
        });
    };

    $scope.openInquiryForm = function (argument) {
        var modalInstance = $modal.open({
            windowClass: 'cto-modal',
            templateUrl: 'views/villa/send-inquiry.html',
            controller: 'SendInquiryCtrl',
            resolve: {
                villaName: function()
                {
                    return $scope.villa.strName;
                }
            }
        });

        modalInstance.result.then(function()
        {
            $scope.inquirySent = true;
        });
    };

    $scope.saveFavorite = function() {
        var favorite = new Favorite();
        favorite.property_id = $scope.villa.id;
        favorite.$save(function()
        {
            $scope.villa.favorite = favorite;
            $analytics.eventTrack('Saved', {
                category: 'Selection',
                label: 'Properties'
            });
        });
    };

    $scope.deleteFavorite = function() {
        var favorite = new Favorite($scope.villa.favorite);
        favorite.$delete(function()
        {
            $scope.villa.favorite = null;
        });
    };

    $scope.getQuote = function()
    {
        var booking = new Booking();
        booking.strProperty = $scope.villa.strPropId;

        booking.strCheckIn  = $scope.details.strCheckIn;
        booking.intNights   = $scope.details.intNights;
        booking.intAdults   = $scope.details.intAdults;
        booking.intChildren = $scope.details.intChildren;
        booking.strPromotionCode = $scope.details.strPromotionCode;

        loading(true);
        return booking.$create(function()
        {
            $scope.booking = booking;
        });
    };

    $scope.bookNow = function()
    {
        var id = $scope.villa.strEscapiaId;
        id = id.split('-');
        id = id[1];

        var arrive = $scope.details.strCheckIn;
        var dept = formatDate(addDays(new Date(arrive), $scope.details.intNights));

        var adults = $scope.details.intAdults;

        var children = $scope.details.intChildren;

        if(children === undefined) {
            children = 0;
        }

        var promoCode = $scope.details.strPromotionCode;

        var params = 'arrive=' + arrive + '&depart=' + dept + '&adults=' + adults + '&children=' + children;
        params = replaceAll(params, '/', '%2F');
        var url = 'https://bookings-cateredto.escapia.com/Booking/RateDetails/' + id + '?' + params;

        if(promoCode !== null) {
            url = url + "&promo=" + promoCode;
        }
        $window.location.href = url;
        
        // $scope.getQuote().then(function()
        // {
        //     var live = ['cateredto.com', 'www.cateredto.com', '165.227.12.145'];
        //     if (live.indexOf($location.host()) !== -1 && $location.protocol() == 'http') {
        //         if($location.host() === '165.227.12.145') {
        //             $window.location.href = 'http://165.227.12.145/#!/booking/details';
        //         } else {
        //             $window.location.href = 'https://' + $location.host() + '/#!/booking/details';
        //         }
        //     }
        //     else {
        //         $scope.eCommerce.reserveNow($scope.booking);
        //         $state.go('booking.details', {id: $scope.booking.id});
        //     }
        // });
    };

    $scope.strToDate = function(str)
    {
        return date_create(str);
    };

    // Date stuff
    // @TODO refactor into a model
    $scope.$watch('details.checkin', watchClassify);
    $scope.$watch('details.checkout', watchClassify);

    function watchClassify(newValue, oldValue)
    {
        recalcDetails();
        if (newValue != oldValue) {
            $scope.$broadcast('monthpane.reclassify');
        }
    }

    function recalcDetails()
    {
        var d = $scope.details;
        d.strCheckIn = $filter('date')(d.checkin, "MM/dd/yyyy");
        d.intNights = daysBetween(d.checkin, d.checkout);

        removeUnavailablePromotionCode();
    }

    function removeUnavailablePromotionCode()
    {
        var d = $scope.details;
        if (!d.strPromotionCode) {
            return;
        }

        var specials = villa.specials.concat(villa.global_specials);
        for (var i = 0; i < specials.length; i++) {
            if (d.strPromotionCode == specials[i].coupon) {
                return;
            }
        }

        d.strPromotionCode = null;
    }

    $scope.$on('day.click', function(event, data)
    {
        if (data.classes.reserved || !data.date ) {
            return;
        }

        var d = $scope.details;
        var date = new Date(data.date);

        if (!d.checkin) {
            d.checkin = date;
        }
        else if (!d.checkout) {
            if (date < d.checkin) {
                d.checkout = d.checkin;
                d.checkin = date;
            }
            else {
                d.checkout = date;
            }
        }
        else {
            d.checkin = date;
            d.checkout = null;
        }
    });

    $scope.classifyDay = function(date)
    {
        var cls = bookedType(date);
        var classes = {
            disabled: isOutOfRange(date),
            selected: isWithinSelection(date)
        };
        if (cls) {
            classes[cls] = true;
        }
        return classes;
    };

    function bookedType(date)
    {
        var booked = $scope.villa.non_avail_dates;
        for (var idx = 0; idx < booked.length; idx++) {

            var booking = booked[idx];
            var inDiff = dateCmp(date, date_create(booking.dtFromDate));
            if (inDiff < 0) {
                continue;
            }

            if (inDiff === 0) {
                return 'checkin';
            }

            var outDiff = dateCmp(date, date_create(booking.dtToDate));
            if (outDiff > 0) {
                continue;
            }

            var nxtBooking = booked[idx+1];
            if (outDiff === 0 && nxtBooking) {
                var nxtInDiff = dateCmp(date, date_create(nxtBooking.dtFromDate));
                if (nxtInDiff === 0) {
                    return 'checkinout';
                }
            }

            if (outDiff === 0) {
                return 'checkout';
            }

            return 'reserved';
        }
        return false;
    }

    $scope.dateDisabled = function(date, mode)
    {
        if (mode != 'day') {
            return false;
        }

        return ['reserved', 'checkinout'].indexOf(bookedType(date)) !== -1;
    };

    function isWithinSelection(date)
    {
        var d = $scope.details;
        if (!d.checkin) {
            return false;
        } else if (!d.checkout) {
            return dateCmp(date, d.checkin) === 0;
        }
        return dateCmp(date, d.checkin) >= 0 && dateCmp(date, d.checkout) <= 0;
    }

    function isOutOfRange(date)
    {
        return date < date_create($scope.startupInfo.dMinStartDate) ||
                date > date_create($scope.startupInfo.dMaxStartDate);
    }

    function daysBetween(checkin, checkout)
    {
        if (!checkin || !checkout) {
            return 0;
        }

        var one = new Date(checkin.getFullYear(), checkin.getMonth(), checkin.getDate() );
        var two = new Date(checkout.getFullYear(), checkout.getMonth(), checkout.getDate() );

        var millisecondsPerDay = 1000 * 60 * 60 * 24;
        var millisBetween = two.getTime() - one.getTime();
        var days = millisBetween / millisecondsPerDay;

        return Math.floor(days);
    }

    function dateCmp(a, b)
    {
        var diff = a.getFullYear() - b.getFullYear();
        if (diff) {
            return diff;
        }

        diff = a.getMonth() - b.getMonth();
        if (diff) {
            return diff;
        }
        return a.getDate() - b.getDate();
    }

    function createMonthsList()
    {
        var list = [];
        for (var i = 0; i < 6; i++){
            list.push($scope.monthOffset + i);
        }

        return list;
    }

    function date_create(str)
    {
        str = str.substr(0, 10).split('-');
        var d = new Date();
        d.setFullYear(str[0], str[1] - 1, str[2]);
        d.setHours(12, 0, 0);

        return d;
    }

    function addDays(date, days) {
        var result = new Date(date);
        result.setDate(date.getDate() + days);
        return result;
    }

    function formatDate(date) {
        return (date.getMonth() + 1) + '/' + date.getDate() + '/' + date.getFullYear();
    }

    function replaceAll(str, find, replace) {
      return str.replace(new RegExp(escapeRegExp(find), 'g'), replace);
    }

    function escapeRegExp(string) {
      return string.replace(/[.*+\-?^${}()|[\]\\]/g, '\\$&'); // $& means the whole matched string
    }

    init();

}]);

'use strict';

angular.module('cateredTo')
.controller('feedCtrl', [

        '$scope', '$timeout', '$interval',
function($scope,   $timeout,   $interval)
{
    var slides = [],
        cycleBackward = false,
        interval,
        paused;

    $scope.offset = $scope.initialSlide ? $scope.initialSlide : 0;
    $scope.nSlides = 1;


    $scope.canNext = function()
    {
        return $scope.offset < slides.length - $scope.nSlides;
    };

    $scope.canPrevious = function()
    {
        return $scope.offset > 0;
    };

    $scope.next = function(num)
    {
        num = num || $scope.nSlides;
        if (!$scope.canNext()) {
            return;
        }

        $scope.offset += num;
        capOffset();
    };

    $scope.previous = function(num)
    {
        num = num || $scope.nSlides;
        if (!$scope.canPrevious()) {
            return;
        }

        $scope.offset -= num;
        if (!$scope.canPrevious()) {
            $scope.offset = 0;
        }
    };

    this.feedStyle = function(index)
    {
        return {
            left: (index * $scope.percent - $scope.offset * $scope.percent) + '%',
            width: ($scope.percent) + '%'
        };
    };

    this.addSlide = function(slide, element)
    {
        slide.$element = element;
        slides.push(slide);
    };

    this.removeSlide = function(slide)
    {
        var index = slides.indexOf(slide);
        slides.splice(index, 1);
    };

    this.slidesLength = function() { return slides.length; };

    function capOffset()
    {
        if (!$scope.canNext()) {
            $scope.offset = slides.length - $scope.nSlides;
            if ($scope.offset < 0) {
                $scope.offset = 0;
            }
        }
    }

    this.capOffset = capOffset;

    function cycle()
    {
        if (paused) {
            return;
        }

        if (cycleBackward) {
            $scope.previous(1);
            if (!$scope.canPrevious()) {
                cycleBackward = false;
            }
        }
        else {
            $scope.next(1);
            if (!$scope.canNext()) {
                cycleBackward = true;
            }
        }
    }

    $scope.play = function()
    {
        paused = false;
        if (!interval && $scope.interval) {
            interval = $interval(cycle, $scope.interval);
        }
    };

    $scope.pause = function()
    {
        paused = true;
    };

    $scope.stop = function()
    {
        if (interval) {
            $interval.cancel(interval);
            interval = null;
        }
    };

    $scope.$watch('nSlides', function()
    {
        $timeout(function()
        {
            $scope.$broadcast('window.resize');
        }, 2000);
    });
}]);

angular.module('cateredTo')
.directive('feed', function()
{
    function link(scope, element, attrs, feedCtrl)
    {
        function calcBestFit()
        {
            var width = element[0].offsetWidth;
            var slideWidth = scope.slideWidth;
            scope.nSlides = Math.floor(width / slideWidth);
            scope.percent = 100 / scope.nSlides;
        }

        scope.$on('window.resize', calcBestFit);

        element.on('mouseover', function()
        {
            scope.pause();
        });

        element.on('mouseout', function()
        {
            scope.play();
        });

        element.on('$destroy', function()
        {
            scope.stop();
        });

        calcBestFit();
        scope.play();
    }

    return {
        replace: true,
        transclude: true,
        scope: {
            interval: '=',
            slideWidth: '@',
            initialSlide: '='
        },
        link: link,
        controller: 'feedCtrl',
        template:
'<div class="feed-component">'  +
    '<div class="left-nav" ng-click="stop(); previous()" ng-class="{disabled: !canPrevious()}">' +
        '<a class="icon-previous-arrow"></a></div>' +
    '<div class="right-nav" ng-click="stop(); next()" ng-class="{disabled: !canNext()}">' +
        '<a class="icon-next-arrow"></a></div>' +

    '<div class="feed-items-container">' +
        '<div ng-transclude>' +
    '</div>' +
'</div>'
    };
});

angular.module('cateredTo')
.directive('item', function()
{
    return {
        require: '^feed',
        transclude: true,
        replace: true,
        link: function (scope, element, attrs, feedCtrl)
        {
            feedCtrl.addSlide(scope, element);

            scope.feedStyle = feedCtrl.feedStyle;

            scope.$on('$destroy', function() {
                feedCtrl.removeSlide(scope);
            });
        },
        template:
'<div class="feed-item" ng-style="feedStyle($index)">' +
    '<div ng-transclude>' +
'</div>'
    };
});



"use strict";

angular.module('cateredTo')
.directive('focusMe', [

        '$timeout', '$parse',
function($timeout,   $parse) {
    return {
        link: function(scope, element, attrs)
        {
            var model = $parse(attrs.focusMe);
            scope.$watch(model, function(value) {
                if(value === true) {
                    $timeout(function() {
                        element[0].focus();
                    });
                }
            });

            element.bind('blur', function() {
                scope.$apply(model.assign(scope, false));
            });
        }
    };
}]);

'use strict';

angular.module('cateredTo')
.directive('monthpane', function()
{
    var daysOfWeek = ['Su', 'M', 'Tu', 'We', 'Th', 'Fr', 'Sa'];

    function controller($scope)
    {
        $scope.daysOfWeek = daysOfWeek;

        $scope.$on('monthpane.reclassify', function(event) {
            for (var i = 0; i < $scope.days.length; i++) {
                var obj = $scope.days[i];

                obj.classes = obj.date ? $scope.classify()(obj.date) : {empty: true};
            }
        });
    }
    controller.$inject = ['$scope'];

    function link(scope, element, attrs) {

        scope.ahead = parseInt(scope.ahead);
        scope.startDay = 0;
        scope.days = [];
        makeDates();

        function makeDates()
        {
            var current = new Date();
            current.setHours(12, 0, 0);
            current.setDate(1);
            current.setMonth(current.getMonth() + scope.ahead);

            scope.first = new Date(current);

            var n = 0;
            var nBlanks = current.getDay() - scope.startDay;
            while (n < nBlanks) {
                scope.days[n++] = createDay(null);
            }

            while (current.getMonth() == scope.first.getMonth()) {
                scope.days[n++] = createDay(new Date(current));
                current.setDate(current.getDate() + 1);
            }

            while (n < 35) {
                scope.days[n++] = createDay(null);
            }
        }

        function createDay(date)
        {
            return {
                date: date,
                classes: date ? scope.classify()(date) : {empty: true}
            };
        }
    }

    return {
        replace: true,
        scope: {
            ahead: '@',
            classify: '&'
        },
        template: '<span class="monthpane">' +
                    '<div class="month-header">' +
                        '<span class="month-name">{{ first | date: \'MMMM\' }}</span>' +
                        '<span class="year">{{ first | date: \'yyyy\' }}</span>' +
                    '</div>' +
                    '<div class="daypane">' +
                        '<span class="day day-header" ng-repeat="dayName in daysOfWeek"><span class="txt">{{ dayName }}</span></span>' +
                        '<span day ng-repeat="day in days" data="day"></span>' +
                    '</div>' +
                '</span>',
        link: link,
        controller: controller
    };
});

angular.module('cateredTo')
.directive('day', function()
{
    function link(scope, element, attrs)
    {
        element.on('click', function() {
            scope.$apply(function() {
                scope.$emit('day.click', scope.data);
            });
        });
    }

    return {
        replace: true,
        scope: {
            data: '='
        },
        template: '<span class="day" ng-class="data.classes">' +
                    '<div class="bg"></div>' +
                    '<div class="txt">{{ data.date.getDate() }}</div>' +
                '</span>',
        link: link
    };
});


'use strict';

angular.module('cateredTo')
.directive('picture', [


function()
{
    function link(scope, element, attrs)
    {
        var clipper = element.children()[0];
        var image = angular.element(clipper).children()[0];

        image.onload = function()
        {
            var imageHeight = image.naturalHeight || image.height;
            var imageWidth = image.naturalWidth || image.width;
            var imageRatio = imageWidth / imageHeight;
            var aspectRatio = clipper.offsetWidth / clipper.offsetHeight;

            if (imageRatio > aspectRatio) {
                angular.element(element).addClass('fit-height');
            } else {
                angular.element(element).removeClass('fit-height');
            }
        };

        scope.$on('window.resize', function()
        {
            image.onload();
        });
    }

    function controller($scope)
    {
        $scope.classify = function()
        {
            return {
                'has-special': $scope.hasSpecial,
                'selected': $scope.selected
            };
        };
    }
    controller.$inject = ['$scope'];

    return {
        scope: {
            src: '=',
            hasSpecial: '=',
            selectable: '@',
            selected: '=',
        },
        replace: true,
        controller: controller,
        link: link,
        template: '<span class="thumbnail" ng-class="classify()">' +
                    '<a class="clipper">' +
                        '<img ng-src="{{src}}"  />' +
                    '</a>' +
                    '<span ng-if="selectable" class="selectable"></span>' +
                '</span>',
    };

}]);

"use strict";

angular.module('cateredTo')
.directive('placehold', [

        '$timeout',
function($timeout)
{
    return {
        restrict: 'A',
        transclude: true,
        scope: {
            placehold: '@'
        },
        template:   '<div ng-transclude></div>' +
                    '<label for="{{ name }}" >{{ placehold }}</label>',
        link: function(scope, element, attr)
        {
            var el = angular.element(element);
            el.addClass('placehold');

            var input = el.find('input');
            if (!input[0]) {
                input = el.find('select');
            }

            var placehold = function () {
                element.addClass('placeheld');
            };

            var unplacehold = function () {
                element.removeClass('placeheld');
            };

            input.bind('focus', function () {
                unplacehold();
            });

            input.bind('blur', check);

            function check() {
                if (input[0] && input[0].value === '') {
                    placehold();
                } else {
                    unplacehold();
                }
            }

            $timeout(function()
            {
                check();
            });
        }
    };
}]);

'use strict';

angular.module('cateredTo')
.filter('range',

function()
{
    return function(input, start, end) {
        start = parseInt(start);
        end = parseInt(end);
        var direction = (start <= end) ? 1 : -1;
        while (start != end) {
            input.push(start);
            start += direction;
        }
        return input;
    };
});

'use strict';

angular.module('restfulResource', ['ngResource'])
.factory('restfulResource', [

        '$resource',
function($resource) {
    return function(url, params, actions) {
        var defaultActions = {
            update: {method: 'PUT', isArray: false},
            create: {method: 'POST'}
        };

        actions = angular.extend(defaultActions, actions);

        var resource = $resource(url, params, actions);
        return resource;
    };
}]);

angular.module('cateredTo')
.factory('Property', ['restfulResource', function($resource) {
    var model = $resource(
        '/api/properties/:id',
        {id: '@strId'}
    );

    return model;
}]);

angular.module('cateredTo')
.factory('Booking', ['restfulResource', function($resource) {
    return $resource(
        '/api/bookings/:id',
        {id: '@id'},
        {
            requote: {
                method: 'PUT',
                url: '/api/bookings/:id/requote',
                isArray: false
            },
            finalize: {
                method: 'PUT',
                url: '/api/bookings/:id/finalize',
                isArray: false
            }
        }
    );
}]);

angular.module('cateredTo')
.factory('Special', ['restfulResource', function($resource) {
    return $resource(
        '/api/specials/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Favorite', ['restfulResource', function($resource) {
    return $resource(
        '/api/favorites/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Post', ['restfulResource', function($resource) {
    return $resource(
        '/api/posts/:id',
        {id: '@id'},
        {
            firstSticky: {
                method: 'GET',
                url: '/api/post-first',
                isArray: false
            },
        }
    );
}]);

angular.module('cateredTo')
.factory('Page', ['restfulResource', function($resource) {
    return $resource(
        '/api/pages/:id',
        {id: '@id'}
    );
}]);

angular.module('cateredTo')
.factory('Review', ['restfulResource', function($resource) {
    return $resource(
        '/api/reviews/:id',
        {id: '@id'}
    );
}]);

'use strict';

angular.module('cateredTo')
.factory('CookieStrip', [

        '$rootScope',
function($scope)
{
    var storageKey = 'cookieStatement';
    var lastTime;

    $scope.cookieHide = true;

    return {
        decideToPopup: function()
        {
            // If we already got the last time value from storage
            if (lastTime) {
                return;
            }

            // Fetch it from storage
            lastTime = localStorage.getItem(storageKey);

            // If they have never seen the popup or
            // If a week has passed since they last saw the popup
            // Show the popup
            var now = (new Date()).getTime();

            //                                  ms     s    m    h   d
            if (!lastTime || lastTime < now - (1000 * 60 * 60 * 24 * 7)) {
                this.show();
            }
        },
        hide: function()
        {
            var now = (new Date()).getTime();
            localStorage.setItem(storageKey, now);
            $scope.cookieHide = true;
        },
        show: function ()
        {
            $scope.cookieHide = false;
        }
    };

}]);


'use strict';

angular.module('cateredTo')
.factory('Countries', [

        '$filter',
function($filter)
{
    var countries = [
        {"a2": "AD", "name": "Andorra"},
        {"a2": "AE", "name": "United Arab Emirates"},
        {"a2": "AF", "name": "Afghanistan"},
        {"a2": "AG", "name": "Antigua and Barbuda"},
        {"a2": "AI", "name": "Anguilla"},
        {"a2": "AL", "name": "Albania"},
        {"a2": "AM", "name": "Armenia"},
        {"a2": "AO", "name": "Angola"},
        {"a2": "AQ", "name": "Antarctica"},
        {"a2": "AR", "name": "Argentina"},
        {"a2": "AS", "name": "American Samoa"},
        {"a2": "AT", "name": "Austria"},
        {"a2": "AU", "name": "Australia"},
        {"a2": "AW", "name": "Aruba"},
        {"a2": "AX", "name": "Aland Islands"},
        {"a2": "AZ", "name": "Azerbaijan"},
        {"a2": "BA", "name": "Bosnia and Herzegovina"},
        {"a2": "BB", "name": "Barbados"},
        {"a2": "BD", "name": "Bangladesh"},
        {"a2": "BE", "name": "Belgium"},
        {"a2": "BF", "name": "Burkina Faso"},
        {"a2": "BG", "name": "Bulgaria"},
        {"a2": "BH", "name": "Bahrain"},
        {"a2": "BI", "name": "Burundi"},
        {"a2": "BJ", "name": "Benin"},
        {"a2": "BL", "name": "Saint Barthélemy"},
        {"a2": "BM", "name": "Bermuda"},
        {"a2": "BN", "name": "Brunei Darussalam"},
        {"a2": "BO", "name": "Bolivia, Plurinational State of"},
        {"a2": "BQ", "name": "Bonaire, Sint Eustatius and Saba"},
        {"a2": "BR", "name": "Brazil"},
        {"a2": "BS", "name": "Bahamas"},
        {"a2": "BT", "name": "Bhutan"},
        {"a2": "BV", "name": "Bouvet Island"},
        {"a2": "BW", "name": "Botswana"},
        {"a2": "BY", "name": "Belarus"},
        {"a2": "BZ", "name": "Belize"},
        {"a2": "CA", "name": "Canada"},
        {"a2": "CC", "name": "Cocos (Keeling) Islands"},
        {"a2": "CD", "name": "Congo, the Democratic Republic of the"},
        {"a2": "CF", "name": "Central African Republic"},
        {"a2": "CG", "name": "Congo"},
        {"a2": "CH", "name": "Switzerland"},
        {"a2": "CI", "name": "Côte d'Ivoire"},
        {"a2": "CK", "name": "Cook Islands"},
        {"a2": "CL", "name": "Chile"},
        {"a2": "CM", "name": "Cameroon"},
        {"a2": "CN", "name": "China"},
        {"a2": "CO", "name": "Colombia"},
        {"a2": "CR", "name": "Costa Rica"},
        {"a2": "CU", "name": "Cuba"},
        {"a2": "CV", "name": "Cabo Verde"},
        {"a2": "CW", "name": "Curaçao"},
        {"a2": "CX", "name": "Christmas Island"},
        {"a2": "CY", "name": "Cyprus"},
        {"a2": "CZ", "name": "Czech Republic"},
        {"a2": "DE", "name": "Germany"},
        {"a2": "DJ", "name": "Djibouti"},
        {"a2": "DK", "name": "Denmark"},
        {"a2": "DM", "name": "Dominica"},
        {"a2": "DO", "name": "Dominican Republic"},
        {"a2": "DZ", "name": "Algeria"},
        {"a2": "EC", "name": "Ecuador"},
        {"a2": "EE", "name": "Estonia"},
        {"a2": "EG", "name": "Egypt"},
        {"a2": "EH", "name": "Western Sahara"},
        {"a2": "ER", "name": "Eritrea"},
        {"a2": "ES", "name": "Spain"},
        {"a2": "ET", "name": "Ethiopia"},
        {"a2": "FI", "name": "Finland"},
        {"a2": "FJ", "name": "Fiji"},
        {"a2": "FK", "name": "Falkland Islands (Malvinas)"},
        {"a2": "FM", "name": "Micronesia, Federated States of"},
        {"a2": "FO", "name": "Faroe Islands"},
        {"a2": "FR", "name": "France"},
        {"a2": "GA", "name": "Gabon"},
        {"a2": "GB", "name": "United Kingdom"},
        {"a2": "GD", "name": "Grenada"},
        {"a2": "GE", "name": "Georgia"},
        {"a2": "GF", "name": "French Guiana"},
        {"a2": "GG", "name": "Guernsey"},
        {"a2": "GH", "name": "Ghana"},
        {"a2": "GI", "name": "Gibraltar"},
        {"a2": "GL", "name": "Greenland"},
        {"a2": "GM", "name": "Gambia"},
        {"a2": "GN", "name": "Guinea"},
        {"a2": "GP", "name": "Guadeloupe"},
        {"a2": "GQ", "name": "Equatorial Guinea"},
        {"a2": "GR", "name": "Greece"},
        {"a2": "GS", "name": "South Georgia and the South Sandwich Islands"},
        {"a2": "GT", "name": "Guatemala"},
        {"a2": "GU", "name": "Guam"},
        {"a2": "GW", "name": "Guinea-Bissau"},
        {"a2": "GY", "name": "Guyana"},
        {"a2": "HK", "name": "Hong Kong"},
        {"a2": "HM", "name": "Heard Island and McDonald Islands"},
        {"a2": "HN", "name": "Honduras"},
        {"a2": "HR", "name": "Croatia"},
        {"a2": "HT", "name": "Haiti"},
        {"a2": "HU", "name": "Hungary"},
        {"a2": "ID", "name": "Indonesia"},
        {"a2": "IE", "name": "Ireland"},
        {"a2": "IL", "name": "Israel"},
        {"a2": "IM", "name": "Isle of Man"},
        {"a2": "IN", "name": "India"},
        {"a2": "IO", "name": "British Indian Ocean Territory"},
        {"a2": "IQ", "name": "Iraq"},
        {"a2": "IR", "name": "Iran, Islamic Republic of"},
        {"a2": "IS", "name": "Iceland"},
        {"a2": "IT", "name": "Italy"},
        {"a2": "JE", "name": "Jersey"},
        {"a2": "JM", "name": "Jamaica"},
        {"a2": "JO", "name": "Jordan"},
        {"a2": "JP", "name": "Japan"},
        {"a2": "KE", "name": "Kenya"},
        {"a2": "KG", "name": "Kyrgyzstan"},
        {"a2": "KH", "name": "Cambodia"},
        {"a2": "KI", "name": "Kiribati"},
        {"a2": "KM", "name": "Comoros"},
        {"a2": "KN", "name": "Saint Kitts and Nevis"},
        {"a2": "KP", "name": "Korea, Democratic People's Republic of"},
        {"a2": "KR", "name": "Korea, Republic of"},
        {"a2": "KW", "name": "Kuwait"},
        {"a2": "KY", "name": "Cayman Islands"},
        {"a2": "KZ", "name": "Kazakhstan"},
        {"a2": "LA", "name": "Lao People's Democratic Republic"},
        {"a2": "LB", "name": "Lebanon"},
        {"a2": "LC", "name": "Saint Lucia"},
        {"a2": "LI", "name": "Liechtenstein"},
        {"a2": "LK", "name": "Sri Lanka"},
        {"a2": "LR", "name": "Liberia"},
        {"a2": "LS", "name": "Lesotho"},
        {"a2": "LT", "name": "Lithuania"},
        {"a2": "LU", "name": "Luxembourg"},
        {"a2": "LV", "name": "Latvia"},
        {"a2": "LY", "name": "Libya"},
        {"a2": "MA", "name": "Morocco"},
        {"a2": "MC", "name": "Monaco"},
        {"a2": "MD", "name": "Moldova, Republic of"},
        {"a2": "ME", "name": "Montenegro"},
        {"a2": "MF", "name": "Saint Martin (French part)"},
        {"a2": "MG", "name": "Madagascar"},
        {"a2": "MH", "name": "Marshall Islands"},
        {"a2": "MK", "name": "Macedonia, the former Yugoslav Republic of"},
        {"a2": "ML", "name": "Mali"},
        {"a2": "MM", "name": "Myanmar"},
        {"a2": "MN", "name": "Mongolia"},
        {"a2": "MO", "name": "Macao"},
        {"a2": "MP", "name": "Northern Mariana Islands"},
        {"a2": "MQ", "name": "Martinique"},
        {"a2": "MR", "name": "Mauritania"},
        {"a2": "MS", "name": "Montserrat"},
        {"a2": "MT", "name": "Malta"},
        {"a2": "MU", "name": "Mauritius"},
        {"a2": "MV", "name": "Maldives"},
        {"a2": "MW", "name": "Malawi"},
        {"a2": "MX", "name": "Mexico"},
        {"a2": "MY", "name": "Malaysia"},
        {"a2": "MZ", "name": "Mozambique"},
        {"a2": "NA", "name": "Namibia"},
        {"a2": "NC", "name": "New Caledonia"},
        {"a2": "NE", "name": "Niger"},
        {"a2": "NF", "name": "Norfolk Island"},
        {"a2": "NG", "name": "Nigeria"},
        {"a2": "NI", "name": "Nicaragua"},
        {"a2": "NL", "name": "Netherlands"},
        {"a2": "NO", "name": "Norway"},
        {"a2": "NP", "name": "Nepal"},
        {"a2": "NR", "name": "Nauru"},
        {"a2": "NU", "name": "Niue"},
        {"a2": "NZ", "name": "New Zealand"},
        {"a2": "OM", "name": "Oman"},
        {"a2": "PA", "name": "Panama"},
        {"a2": "PE", "name": "Peru"},
        {"a2": "PF", "name": "French Polynesia"},
        {"a2": "PG", "name": "Papua New Guinea"},
        {"a2": "PH", "name": "Philippines"},
        {"a2": "PK", "name": "Pakistan"},
        {"a2": "PL", "name": "Poland"},
        {"a2": "PM", "name": "Saint Pierre and Miquelon"},
        {"a2": "PN", "name": "Pitcairn"},
        {"a2": "PR", "name": "Puerto Rico"},
        {"a2": "PS", "name": "Palestine, State of"},
        {"a2": "PT", "name": "Portugal"},
        {"a2": "PW", "name": "Palau"},
        {"a2": "PY", "name": "Paraguay"},
        {"a2": "QA", "name": "Qatar"},
        {"a2": "RE", "name": "Réunion"},
        {"a2": "RO", "name": "Romania"},
        {"a2": "RS", "name": "Serbia"},
        {"a2": "RU", "name": "Russian Federation"},
        {"a2": "RW", "name": "Rwanda"},
        {"a2": "SA", "name": "Saudi Arabia"},
        {"a2": "SB", "name": "Solomon Islands"},
        {"a2": "SC", "name": "Seychelles"},
        {"a2": "SD", "name": "Sudan"},
        {"a2": "SE", "name": "Sweden"},
        {"a2": "SG", "name": "Singapore"},
        {"a2": "SH", "name": "Saint Helena, Ascension and Tristan da Cunha"},
        {"a2": "SI", "name": "Slovenia"},
        {"a2": "SJ", "name": "Svalbard and Jan Mayen"},
        {"a2": "SK", "name": "Slovakia"},
        {"a2": "SL", "name": "Sierra Leone"},
        {"a2": "SM", "name": "San Marino"},
        {"a2": "SN", "name": "Senegal"},
        {"a2": "SO", "name": "Somalia"},
        {"a2": "SR", "name": "Suriname"},
        {"a2": "SS", "name": "South Sudan"},
        {"a2": "ST", "name": "Sao Tome and Principe"},
        {"a2": "SV", "name": "El Salvador"},
        {"a2": "SX", "name": "Sint Maarten (Dutch part)"},
        {"a2": "SY", "name": "Syrian Arab Republic"},
        {"a2": "SZ", "name": "Swaziland"},
        {"a2": "TC", "name": "Turks and Caicos Islands"},
        {"a2": "TD", "name": "Chad"},
        {"a2": "TF", "name": "French Southern Territories"},
        {"a2": "TG", "name": "Togo"},
        {"a2": "TH", "name": "Thailand"},
        {"a2": "TJ", "name": "Tajikistan"},
        {"a2": "TK", "name": "Tokelau"},
        {"a2": "TL", "name": "Timor-Leste"},
        {"a2": "TM", "name": "Turkmenistan"},
        {"a2": "TN", "name": "Tunisia"},
        {"a2": "TO", "name": "Tonga"},
        {"a2": "TR", "name": "Turkey"},
        {"a2": "TT", "name": "Trinidad and Tobago"},
        {"a2": "TV", "name": "Tuvalu"},
        {"a2": "TW", "name": "Taiwan, Province of China"},
        {"a2": "TZ", "name": "Tanzania, United Republic of"},
        {"a2": "UA", "name": "Ukraine"},
        {"a2": "UG", "name": "Uganda"},
        {"a2": "UM", "name": "United States Minor Outlying Islands"},
        {"a2": "US", "name": "United States"},
        {"a2": "UY", "name": "Uruguay"},
        {"a2": "UZ", "name": "Uzbekistan"},
        {"a2": "VA", "name": "Holy See (Vatican City State)"},
        {"a2": "VC", "name": "Saint Vincent and the Grenadines"},
        {"a2": "VE", "name": "Venezuela, Bolivarian Republic of"},
        {"a2": "VG", "name": "Virgin Islands, British"},
        {"a2": "VI", "name": "Virgin Islands, U.S."},
        {"a2": "VN", "name": "Viet Nam"},
        {"a2": "VU", "name": "Vanuatu"},
        {"a2": "WF", "name": "Wallis and Futuna"},
        {"a2": "WS", "name": "Samoa"},
        {"a2": "YE", "name": "Yemen"},
        {"a2": "YT", "name": "Mayotte"},
        {"a2": "ZA", "name": "South Africa"},
        {"a2": "ZM", "name": "Zambia"},
        {"a2": "ZW", "name": "Zimbabwe"}
    ];

    return $filter('orderBy')(countries, 'name', false);
}]);

'use strict';

angular.module('cateredTo')
.factory('Details', [

        'Search', 'StartupInfo',
function(Search,   StartupInfo)
{
    var obj = {
        checkin: Search.args.checkin,
        checkout: Search.args.checkout,
        intAdults: Search.args.adults,
        intChildren: Search.args.children,
        intNights: 0,
        strPromotionCode: null,
        missingRequired: function()
        {
            return !this.checkin || !this.checkout || !this.intAdults || (this.intNights < 5);
        },
        minCheckoutDate: function()
        {
            return this.checkin ? this.checkin : StartupInfo.dMinStartDate;
        },
        minSearchCheckoutDate: function()
        {
            return Search.args.checkin ? Search.args.checkin : StartupInfo.dMinStartDate;
        },
        checkoutPopulate: function()
        {
            if (!this.checkout) {
                this.checkout = this.checkin;
            }
        },
        toggleCoupon: function(coupon)
        {
            if (this.strPromotionCode == coupon) {
                this.strPromotionCode = null;
            } else {
                this.strPromotionCode = coupon;
            }
        },
        setCoupon: function(coupon)
        {
            this.strPromotionCode = coupon;
        },
        isCouponSelected: function(coupon)
        {
            return this.strPromotionCode == coupon;
        }
    };

    return obj;

}]);

'use strict';

angular.module('cateredTo')
.factory('eCommerce', [

function()
{
    return {
        promo: function(idx, special)
        {
            if (!ga) {
                return;
            }

            ga('require', 'ec');
            ga('ec:addPromo', {
                'id': special.coupon,
                'name': special.title,
                'creative': 'Specials Listing',
                'position': idx
            });

            ga('ec:setAction', 'promo_click');
            ga('send', 'event', 'Promotions', 'click', special.title);

            ga('ec:addPromo', {
                'id': special.coupon,
                'name': special.title,
                'creative': 'Specials Listing',
                'position': idx
            });
        },
        impression: function(idx, list, villa)
        {
            if (!ga) {
                return;
            }

            ga('require', 'ec');
            ga('ec:addImpression', {
                'id': villa.strPropId,
                'name': villa.strName,
                'category': 'Properties',
                'brand': 'Catered To St. John',
                'list': list,
                'position': idx,
            });

            var product = this.product(villa);
            product.position = idx;
            product.list = list;

            ga('ec:addProduct', product);
            ga('ec:setAction', 'click');
        },
        detail: function(villa, section)
        {
            if (!ga) {
                return;
            }

            ga('require', 'ec');
            var product = this.product(villa);

            product.variant = section;
            ga('ec:addProduct', product);
            ga('ec:setAction', 'detail');

            ga('send', 'event', 'UX', 'click', 'Villa Detail');
        },
        reserveNow: function(booking)
        {
            if (!ga) {
                return;
            }

            ga('require', 'ec');
            var product = this.booking(booking);

            ga('ec:addProduct', product);
            ga('ec:setAction', 'add');
            ga('send', 'event', 'UX', 'click', 'Add to cart');

            ga('ec:addProduct', product);
            ga('ec:setAction', 'checkout', {
                'step': 1
            });
        },
        step2: function(booking)
        {
            if (!ga) {
                return;
            }

            ga('require', 'ec');
            var product = this.booking(booking);

            ga('ec:addProduct', product);
            ga('ec:setAction', 'checkout', {
                'step': 2,
                'option': booking.blnAcceptCSA ? 'CSA' : 'DECLINE-CSA'
            });
        },
        finalize: function(booking)
        {
            if (!ga) {
                return;
            }

            ga('require', 'ec');
            var product = this.booking(booking);

            ga('ec:addProduct', product);
            ga('ec:setAction', 'purchase', {
                'id': booking.id,
                'revenue': parseFloat(booking.dblTotalGoods),
                'tax': parseFloat(booking.dblTotalTax),
                'coupon': booking.strPromotionCode
            });
        },


        // Helpers
        product: function(villa)
        {
            return {
                'id': villa.strPropId,
                'name': villa.strName,
                'category': 'Properties',
                'brand': 'Catered To St. John',
            };
        },
        booking: function(booking)
        {
            var product = this.product(booking.property);
            product.price = parseFloat(booking.dblTotalGoods);
            product.quantity = 1;
            product.coupon = booking.strPromotionCode;

            return product;
        }
    };
}]);

'use strict';

angular.module('cateredTo')
.factory('Head', [

        '$location',
function($location)
{
    var obj = {
        set: function(obj)
        {
            var head = angular.copy(this._default);
            angular.extend(head, obj);
            angular.extend(this, head);

            if (this.title != this._default.title) {
                this.title = this.title + ' | ' + this._default.title_tail;
            }

            if (this.description.length > 160) {
                var desc = this.description.substr(0, 160);
                this.description = desc.substr(0, desc.lastIndexOf(' '));
            }
        },
        _default: {
            title: 'Catered To Vacation Homes | St. John, USVI Villa Rentals',
            title_tail: 'Catered To Vacation Homes',
            description: '',
            keywords: 'St. John USVI, St. John, USVI, Caribbean, Virgin Islands, United States Virgin Islands, Holiday, Rent, Rental, Villa, Villas, Vacation, Vaction Rental, Villa Rental, Holiday Rental, Island, Sun, Sea, Beach, Sand',
            ogUrl: window.location.href,
            ogImage: window.location.protocol + '//' + window.location.host + '/images/fbook-icon.png'
        }
    };

    obj.set({});

    return obj;

}]);

'use strict';

angular.module('cateredTo')
.factory('MailingList', [

        '$modal', '$timeout', '$analytics',
function($modal,   $timeout,   $analytics)
{
    var storageKey = 'subscribe';
    var lastTime;

    return {
        decideToPopup: function()
        {
            // If we already got the last time value from storage
            if (lastTime) {
                return;
            }

            // Fetch it from storage
            lastTime = localStorage.getItem(storageKey);

            // Check they didnt already subscribe on previous visit
            if (lastTime == 'subscribed') {
                return;
            }

            // If they have never seen the popup or
            // If a week has passed since they last saw the popup
            // Show the popup
            var now = (new Date()).getTime();

            //                                  ms     s    m    h   d
            if (!lastTime || lastTime < now - (1000 * 60 * 60 * 24 * 7)) {
                // Delay for 30sec on first visit
                lastTime = true;
                $timeout(this.popup, 30000);
            }
        },
        popup: function()
        {
            var now = (new Date()).getTime();
            localStorage.setItem(storageKey, now);
            var modalInstance = $modal.open({
                windowClass: 'cto-modal',
                templateUrl: 'views/home/mailing-list.html',
                controller: 'MailchimpSubscriptionCtrl'
            });
        },
        markAsSubscribed: function()
        {
            localStorage.setItem(storageKey, 'subscribed');
            $analytics.eventTrack('Completion', {
                category: 'Form',
                label: 'Subscribe'
            });
        }
    };

}]);


'use strict';

angular.module('cateredTo')
.factory('Search', [

        'Property', '$filter', '$state',
function(Property,   $filter,   $state)
{
    function tomorrow()
    {
        var d = new Date();
        d.setDate(d.getDate() + 1);
        d.setHours(12, 0, 0);
        return d;
    }

    var search = {
        dateOptions: {
            'show-weeks': false
        },
        tomorrow: tomorrow(),
        isopen: {

        },
        args: {

        },
        _argsDefault: {
            sortDirection: 'asc'
        },
        sortable: [
            {field: 'dblBeds',    label: 'Bedrooms'},
            {field: 'dblBaths',   label: 'Bathrooms'},
            {field: 'strName',    label: 'Villa'},
            {field: 'intOccu',    label: 'Occupants'},
            {field: 'lowestRate', label: 'Price'}
        ],
        results: {
            list: [],
            backState: 'villas',
            backStateParams: {},
            prev: function(villa, dontRetry)
            {
                // If the list was never populated, try populating it once
                if (this.list.length === 0 && !dontRetry) {
                    search.updateResults(function()
                    {
                        search.results.prev(villa, true);
                    });
                    return;
                }

                var idx = this.getIndex(villa);

                idx--;
                if (idx < 0) {
                    idx = this.list.length - 1;
                }

                $state.go($state.current.name, {slug: this.list[idx].slug});
            },
            next: function(villa, dontRetry)
            {
                // If the list was never populated, try populating it once
                if (this.list.length === 0 && !dontRetry) {
                    search.updateResults(function()
                    {
                        search.results.next(villa, true);
                    });
                    return;
                }

                var idx = this.getIndex(villa);

                idx++;
                if (idx >= this.list.length) {
                    idx = 0;
                }

                $state.go($state.current.name, {slug: this.list[idx].slug});
            },
            getIndex: function(villa)
            {
                for (var idx = 0; idx < this.list.length; idx++) {
                    if (this.list[idx].strPropId == villa.strPropId) {
                        return idx;
                    }
                }

                throw 'Villa not found in results list';
            },
            backToList: function()
            {
                $state.go(this.backState, this.backStateParams);
            }
        },
        open: function($event, name)
        {
            $event.preventDefault();
            $event.stopPropagation();

            for (var other in this.isopen) {
                this.isopen[other] = false;
            }

            this.isopen[name] = true;
        },
        updateResults: function(callback)
        {
            this.fetchResults().$promise.then(function(data) {
                search.results.list = data;

                if (typeof callback == 'function') {
                    callback();
                }
            });
        },
        fetchResults: function()
        {
            var args = angular.copy(this.args);

            var amenities = [];
            for (var am in args.amenities) {
                if (parseInt(args.amenities[am]) === 1) {
                    amenities.push(am);
                }
            }

            delete args.amenities;
            if (amenities.length) {
                args.amenities = amenities.join(',');
            }

            if (args.checkin) {
                args.checkin = $filter('date')(args.checkin, "yyyy-MM-dd");
            }

            if (args.checkout) {
                args.checkout = $filter('date')(args.checkout, "yyyy-MM-dd");
            }

            if (args.sort) {
                args.sort = args.sort.field + ' ' + args.sortDirection;
                delete args.sortDirection;
            }

            return Property.query(args);
        },
        fetchFavorites: function()
        {
            var args = {
                favorites: true,
            };

            if (this.args.sort) {
                args.sort = this.args.sort.field + ' ' + this.args.sortDirection;
            }

            return Property.query(args);
        },
        updateFavorites: function()
        {
            this.fetchFavorites().$promise.then(function(data) {
                search.results.list = data;
            });
        },
        sortBy: function(sort)
        {
            this.args.sort = sort;
            this.isopen.sort = false;
        },
        flipSortDirection: function()
        {
            this.args.sortDirection = this.args.sortDirection == 'asc' ? 'desc' : 'asc';
        },
        searchOrGo: function()
        {
            if (this.specific) {
                $state.go('villa.description', {slug: this.specific.slug});
            }
            else {
                $state.go('villas');
            }
        },
        checkoutPopulate: function()
        {
            if (!this.args.checkout) {
                this.args.checkout = this.args.checkin;
            }
        },
        clear: function()
        {
            this.args = angular.copy(this._argsDefault);
            this.args.sort = search.sortable[0];
        }
    };

    search.clear();

    return search;
}]);

'use strict';

angular.module('cateredTo')
.factory('UsStates',

function()
{
    return [
        {a2: 'AL', name: 'ALABAMA'},
        {a2: 'AK', name: 'ALASKA'},
        {a2: 'AS', name: 'AMERICAN SAMOA'},
        {a2: 'AZ', name: 'ARIZONA'},
        {a2: 'AR', name: 'ARKANSAS'},
        {a2: 'CA', name: 'CALIFORNIA'},
        {a2: 'CO', name: 'COLORADO'},
        {a2: 'CT', name: 'CONNECTICUT'},
        {a2: 'DE', name: 'DELAWARE'},
        {a2: 'DC', name: 'DISTRICT OF COLUMBIA'},
        {a2: 'FM', name: 'FEDERATED STATES OF MICRONESIA'},
        {a2: 'FL', name: 'FLORIDA'},
        {a2: 'GA', name: 'GEORGIA'},
        {a2: 'GU', name: 'GUAM GU'},
        {a2: 'HI', name: 'HAWAII'},
        {a2: 'ID', name: 'IDAHO'},
        {a2: 'IL', name: 'ILLINOIS'},
        {a2: 'IN', name: 'INDIANA'},
        {a2: 'IA', name: 'IOWA'},
        {a2: 'KS', name: 'KANSAS'},
        {a2: 'KY', name: 'KENTUCKY'},
        {a2: 'LA', name: 'LOUISIANA'},
        {a2: 'ME', name: 'MAINE'},
        {a2: 'MH', name: 'MARSHALL ISLANDS'},
        {a2: 'MD', name: 'MARYLAND'},
        {a2: 'MA', name: 'MASSACHUSETTS'},
        {a2: 'MI', name: 'MICHIGAN'},
        {a2: 'MN', name: 'MINNESOTA'},
        {a2: 'MS', name: 'MISSISSIPPI'},
        {a2: 'MO', name: 'MISSOURI'},
        {a2: 'MT', name: 'MONTANA'},
        {a2: 'NE', name: 'NEBRASKA'},
        {a2: 'NV', name: 'NEVADA'},
        {a2: 'NH', name: 'NEW HAMPSHIRE'},
        {a2: 'NJ', name: 'NEW JERSEY'},
        {a2: 'NM', name: 'NEW MEXICO'},
        {a2: 'NY', name: 'NEW YORK'},
        {a2: 'NC', name: 'NORTH CAROLINA'},
        {a2: 'ND', name: 'NORTH DAKOTA'},
        {a2: 'MP', name: 'NORTHERN MARIANA ISLANDS'},
        {a2: 'OH', name: 'OHIO'},
        {a2: 'OK', name: 'OKLAHOMA'},
        {a2: 'OR', name: 'OREGON'},
        {a2: 'PW', name: 'PALAU'},
        {a2: 'PA', name: 'PENNSYLVANIA'},
        {a2: 'PR', name: 'PUERTO RICO'},
        {a2: 'RI', name: 'RHODE ISLAND'},
        {a2: 'SC', name: 'SOUTH CAROLINA'},
        {a2: 'SD', name: 'SOUTH DAKOTA'},
        {a2: 'TN', name: 'TENNESSEE'},
        {a2: 'TX', name: 'TEXAS'},
        {a2: 'UT', name: 'UTAH'},
        {a2: 'VT', name: 'VERMONT'},
        {a2: 'VI', name: 'VIRGIN ISLANDS'},
        {a2: 'VA', name: 'VIRGINIA'},
        {a2: 'WA', name: 'WASHINGTON'},
        {a2: 'WV', name: 'WEST VIRGINIA'},
        {a2: 'WI', name: 'WISCONSIN'},
        {a2: 'WY', name: 'WYOMING'}
    ];
});

/**
 * @palmabit/angular-cookie-law - @version v0.5.0 - @author Palmabit Srl<hello@palmabit.com>
 */
'use strict';

angular.module('angular-cookie-law', []);
angular.module('angular-cookie-law')

    .value('cookieLawName', '_cle')
    .value('cookieLawAccepted', 'accepted')
    .value('cookieLawDeclined', 'declined');
angular.module('angular-cookie-law')

    .directive('cookieLawBanner', ['$compile', 'CookieLawService', function ($compile, CookieLawService) {
      return {
        restrict: 'EA',
        replace: true,
        scope: {
          position: '@',
          message: '@',
          acceptText: '@',
          declineText: '@',
          policyText: '@',
          policyURL: '@',
          acceptButton: '@',
          declineButton: '@',
          policyButton: '@',
          policyBlank: '@',
          expireDays: '@',
          element: '@',
        },
        link: function (scope, element, attr) {
          var template, options, expireDate;

          scope.$watchGroup([
            'position',
            'message',
            'acceptText',
            'declineText',
            'policyText',
            'policyURL',
            'acceptButton',
            'declineButton',
            'policyButton',
            'policyBlank',
            'expireDays',
            'element',
          ], function() {
            if (CookieLawService.isEnabled()) {
              return;
            }

            options = {
              position: attr.position === 'bottom' ? 'bottom' : 'top', //Position of the banner. (Default: 'top')
              message: attr.message || 'We use cookies to track usage and preferences.', //Message displayed on bar
              acceptButton: attr.acceptButton === 'false' ? false : true, //Set to true to show accept/enable button
              acceptText: attr.acceptText || 'Accept', //Text on accept/enable button
              declineButton: attr.declineButton || false, //Set to true to show decline/disable button
              declineText: attr.declineText || 'Disable Cookies', //Text on decline/disable button
              policyButton: attr.policyButton || false, //Set to true to show Privacy Policy button
              policyText: attr.policyText || 'Privacy Policy', //Text on Privacy Policy button
              policyURL: attr.policyUrl || '/privacy-policy/', //URL of Privacy Policy
              policyBlank: attr.policyBlank && attr.policyBlank === 'true' ? 'target="_blank"' : '',
              expireDays: attr.expireDays || 365, //Number of days for cookieBar cookie to be stored for
              element: attr.element || 'body' //Element to append/prepend cookieBar to. Remember "." for class or "#" for id.
            };

            //Sets expiration date for cookie
            expireDate = new Date();
            expireDate.setTime(expireDate.getTime() + (options.expireDays * 24 * 60 * 60 * 1000));
            expireDate = expireDate.toGMTString();

            var acceptButton = '<a href="" class="cl-accept" ng-click="accept()">' + options.acceptText + '</a>';

            if (options.declineButton) {
              declineButton = ' <a href="" class="cl-disable" ng-click="decline()">' + options.declineText + '</a>';
            }

            if (options.policyButton) {
              policyButton =
                ' <a href="' + options.policyURL + '" class="cl-policy" ' + options.policyBlank + '>' + options.policyText + '</a>';
            }

            template =
              '<div class="cl-banner ' + options.position + '"><p>' + options.message + '<br>' + acceptButton + '</p></div>';

            element.html(template);
            $compile(element.contents())(scope);

            scope.accept = function() {
              CookieLawService.accept(expireDate);
              scope.onAccept();
              element.remove();
              scope.onDismiss();
            };

            scope.decline = function() {
              CookieLawService.decline(expireDate);
              scope.onDecline();
              element.remove();
              scope.onDismiss();
            };
          });
        },
        controller: ['$rootScope', '$scope', function ($rootScope, scope) {
          scope.onAccept = function () {
            $rootScope.$broadcast('cookieLaw.accept');
          };

          scope.onDismiss = function () {
            $rootScope.$broadcast('cookieLaw.dismiss');
          };

          scope.onDecline = function () {
            $rootScope.$broadcast('cookieLaw.decline');
          };
        }]
      }
    }]);
angular.module('angular-cookie-law')

    .directive('cookieLawWait', ['CookieLawService', function (CookieLawService) {
      return {
        priority: 1,
        terminal: true,
        restrict: 'EA',
        replace: true,
        template: '<span ng-transclude></span>',
        transclude: true,
        scope: false,
        link: function link(scope, element, attrs, controller, transclude) {
          function loadTransclude () {
            element.html('');

            transclude(scope, function (clone) {
              element.html('');
              element.append(clone);
            });
          }

          if (CookieLawService.isEnabled()) {
            loadTransclude();
          }

          scope.$on('cookieLaw.accept', function () {
            loadTransclude();
          });
        }
      };
    }]);
angular.module('angular-cookie-law')

    .factory('CookieLawService', [
      'CookieService',
      'cookieLawName',
      'cookieLawAccepted',
      'cookieLawDeclined',
      function (CookieService, cookieLawName, cookieLawAccepted, cookieLawDeclined) {
        var accept = function (expireDate) {
          CookieService.set(cookieLawName, cookieLawAccepted + ';expires=' + expireDate);
        };

        var decline = function (expireDate) {
          CookieService.set(cookieLawName, cookieLawDeclined + ';expires=' + expireDate);
        };

        var isEnabled = function () {
          return CookieService.get(cookieLawName) === cookieLawAccepted || CookieService.get(cookieLawName) === cookieLawDeclined;
        };

        var isAccepted = function () {
          return CookieService.get(cookieLawName) === cookieLawAccepted;
        };

        var isDeclined = function () {
          return CookieService.get(cookieLawName) === cookieLawDeclined;
        };

        return {
          accept: accept,
          decline: decline,
          isEnabled: isEnabled,
          isAccepted: isAccepted,
          isDeclined: isDeclined
        }
      }]);
angular.module('angular-cookie-law')

    .factory('CookieService', function () {
      var readCookie = function (key) {
        var nameEQ = key + "=";
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
          var c = ca[i];
          while (c.charAt(0) == ' ') c = c.substring(1, c.length);
          if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
      }

      var get = function (key) {
        return readCookie(key);
      };

      var set = function (key, value) {
        document.cookie = key + '=' + value;
      };

      return {
        get: get,
        set: set
      }
    });
/**
 * angular-mailchimp
 * http://github.com/keithio/angular-mailchimp
 * License: MIT
 */

'use strict';

angular.module('mailchimp', ['ng', 'ngResource', 'ngSanitize'])

  /**
   * Form controller for a new Mailchimp subscription.
   */
  .controller('MailchimpSubscriptionCtrl', ['$log', '$resource', '$scope',
              function ($log, $resource, $scope) {
    // Handle clicks on the form submission.
    $scope.addSubscription = function (mailchimp) {
      var actions,
          MailChimpSubscription,
          params,
          url;

      // Create a resource for interacting with the MailChimp API
      url = '//' + mailchimp.username + '.' + mailchimp.dc + '.list-manage.com/subscribe/post-json';
      params = {
        'EMAIL': mailchimp.email,
        'MMERGE3': mailchimp.name,
        'c': 'JSON_CALLBACK',
        'u': mailchimp.u,
        'id': mailchimp.id
      };
      actions = {
        'save': {
          method: 'jsonp'
        }
      };
      MailChimpSubscription = $resource(url, params, actions);

      // Send subscriber data to MailChimp
      MailChimpSubscription.save(
        // Successfully sent data to MailChimp.
        function (response) {
          // Define message containers.
          mailchimp.errorMessage = '';
          mailchimp.successMessage = '';

          // Store the result from MailChimp
          mailchimp.result = response.result;

          // Mailchimp returned an error.
          if (response.result === 'error') {
            if (response.msg) {
              // Remove error numbers, if any.
              var errorMessageParts = response.msg.split(' - ');
              if (errorMessageParts.length > 1)
                errorMessageParts.shift(); // Remove the error number
              mailchimp.errorMessage = errorMessageParts.join(' ');
            } else {
              mailchimp.errorMessage = 'Sorry! An unknown error occured.';
            }
          }
          // MailChimp returns a success.
          else if (response.result === 'success') {
            mailchimp.successMessage = response.msg;
          }
        },

        // Error sending data to MailChimp
        function (error) {
          mailchimp.result = 'error';
          mailchimp.errorMessage = 'Could not connect to the registration server. Please try again.';
          mailchimp.successMessage = '';
        }
      );
    };
  }]);

"use strict";

// Lazy loading of Google Map API
angular.module('cateredTo')
.service('loadGoogleMapAPI', [

        '$window', '$q',
function($window,   $q)
{
    var deferred = $q.defer();

    function loadScript() {
        var script = document.createElement('script');
        script.src = '//maps.googleapis.com/maps/api/js?key=AIzaSyAMO8VftIbAb6eI2eUhjBE5KZUzxejwmEs&sensor=false&language=en&callback=initMap';
        document.body.appendChild(script);
    }

    $window.initMap = function () {
        deferred.resolve();
    };

    loadScript();

    return deferred.promise;
}])


.directive('googleMap', [

        'loadGoogleMapAPI',
function(loadGoogleMapAPI)
{
    var markerList = {};

    function buildMarkers(map, models, makeInfoWindows)
    {
        for (var i = 0; i < models.length; i++) {
            buildMarker(map, models[i], makeInfoWindows);
        }
    }

    function buildMarker(map, model, makeInfoWindows)
    {
        var coords = model.coords;

        var marker = new google.maps.Marker({
            position: new google.maps.LatLng(coords.latitude, coords.longitude),
            map: map
        });

        markerList[model.strPropId] = marker;

        if (makeInfoWindows) {
            google.maps.event.addListener(marker, 'click', function() {
                var infoWindow = buildInfoWindow(model);
                infoWindow.open(map, marker);
            });
        }
    }

    function updateMarkers(map, models, makeInfoWindows)
    {
        var newMarkerList = {};
        var strPropId;
        for (var i = 0; i < models.length; i++) {
            strPropId = models[i].strPropId;
            if (markerList[strPropId]) {
                markerList[strPropId].setMap(map);
            }
            else {
                buildMarker(map, models[i], makeInfoWindows);
            }

            newMarkerList[models[i].strPropId] = true;
        }

        for (strPropId in markerList) {
            if (!newMarkerList[strPropId]) {
                markerList[strPropId].setMap(null);
            }
        }
    }

    function link(scope, elem, attrs)
    {
        // We need a center!
        if (!angular.isDefined(scope.center)) {
            return;
        }

        // Initialize the map
        scope.initialize = function()
        {
            scope.location = new google.maps.LatLng(scope.center.latitude, scope.center.longitude);

            scope.mapOptions = {
                zoom: scope.zoom ? scope.zoom : 12,
                center: scope.location,
                mapTypeId: google.maps.MapTypeId.HYBRID
            };

            scope.map = new google.maps.Map(document.getElementById(scope.mapId), scope.mapOptions);

            if (angular.isDefined(scope.markers)) {
                buildMarkers(scope.map, scope.markers, scope.makeInfoWindows);

                scope.$watchCollection('markers', function(models)
                {
                    updateMarkers(scope.map, models, scope.makeInfoWindows);
                });
            }
        };

        // Loads google map script
        loadGoogleMapAPI.then(function()
        {
            scope.initialize();
        });
    }

    function buildInfoWindow(model)
    {
        return new google.maps.InfoWindow({
            content: buildInfoWindowHtml(model)
        });
    }

    function buildInfoWindowHtml(model)
    {
        return '<div class="thumbnail-villa">' +
            '<a href="#!/' + model.slug + '"><img class="thumbnail" src="' + model.first_pic.thumbURL + '" has-special="' + model.specials_count + '"></a>' +
            '<h3>' +
                '<a title="' + model.strName + '" href="#!/' + model.slug + '">' + model.strName + '</a>' +
            '</h3>' +
            '<p>' + model.dblBeds + ' bed | ' + model.dblBaths + ' bath | sleeps ' + model.intOccu + '</p>' +
        '</div>';
    }

    return {
        restrict: 'EA',
        scope: {
            mapId: '@id',
            center: '=',
            zoom: '=',
            markers: '=',
            makeInfoWindows: '@'
        },
        link: link
    };
}]);
