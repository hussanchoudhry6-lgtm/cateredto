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
