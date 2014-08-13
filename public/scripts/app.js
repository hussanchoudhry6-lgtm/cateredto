'use strict';

angular.module('cateredTo', ['ui.router', 'restfulResource', 'ui.bootstrap', 'dw-ng-commons', 'ngTagsInput', 'google-maps'])
.config([

         '$stateProvider', '$urlRouterProvider', '$httpProvider',
function ($stateProvider,   $urlRouterProvider,   $httpProvider) {

    $httpProvider.interceptors.push('DwHttpInterceptor');

    $urlRouterProvider.otherwise('/');

    $stateProvider
    .state('home', {
        url: '/',
        templateUrl: 'views/home/home.html',
        controller: 'HomeCtrl',
        resolve: {
            properties: function(Property) {
                return Property.query().$promise.then(function(data) {
                    return data;
                });
            },
            posts: function(Post) {
                return Post.query({scope: 'home'}).$promise.then(function(data) {
                    return data;
                });
            },
            reviews: function(Review) {
                return Review.query({scope: 'home'}).$promise.then(function(data) {
                    return data;
                });
            }
        }
    });

    $stateProvider
    .state('blog', {
        url: '/blog',
        abstract: true,
        templateUrl: 'views/blog/menu.html',
        controller: 'BlogCtrl',
        resolve: {
            categories: function($http) {
                return $http.get('/categories').then(function(response) {
                    return response.data;
                });
            }
        }
    })
    .state('blog.list', {
        url: '',
        templateUrl: 'views/blog/listing.html',
        controller: 'BlogListCtrl',
        resolve: {
            posts: function(Post) {
                return Post.query({scope: 'blog'}).$promise.then(function(data) {
                    return data;
                });
            }
        }
    })
    .state('blog.search', {
        url: '/search/{search}',
        templateUrl: 'views/blog/listing.html',
        controller: 'BlogListCtrl',
        resolve: {
            posts: function(Post, $stateParams) {
                return Post.query({scope: 'blog', search: $stateParams.search}).$promise.then(function(data) {
                    return data;
                });
            }
        }
    })
    .state('blog.category', {
        url: '/category/{slug}',
        templateUrl: 'views/blog/listing.html',
        controller: 'BlogListCtrl',
        resolve: {
            posts: function(Post, $stateParams) {
                return Post.query({scope: 'blog', category: $stateParams.slug}).$promise.then(function(data) {
                    return data;
                });
            }
        }
    })
    .state('blog.detail', {
        url: '/post/{slug}',
        templateUrl: 'views/blog/detail.html',
        controller: 'BlogDetailCtrl',
        resolve: {
            post: function(Post, $stateParams) {
                return Post.get({id: $stateParams.slug}).$promise.then(function(data) {
                    return data;
                });
            },
        }
    });

    $stateProvider
    .state('page', {
        url: '/about/{id}',
        templateUrl: 'views/about/pages.html',
        controller: 'PageCtrl',
        resolve: {
            page: function(Page, $stateParams) {
                return Page.get({id: $stateParams.id}).$promise.then(function(data) {
                    return data;
                });
            },
            properties: function(Property) {
                return Property.query().$promise.then(function(data) {
                    return data;
                });
            }
        }
    });

    $stateProvider
    .state('villas', {
        url: '/villas',
        templateUrl: 'views/search/search.html',
        controller: 'SearchCtrl',
        resolve: {
            options: function($http) {
                return $http.get('/search/options').then(function(response) {
                    return response.data;
                });
            }
        }
    }).state('villas.map', {
        url: '/map',
        templateUrl: 'views/search/map.html',
        controller: 'MapCtrl'
    });

    $stateProvider
    .state('specials', {
        url: '/specials',
        templateUrl: 'views/search/specials.html',
        controller: 'SpecialsCtrl',
        resolve: {
            specials: function(Special) {
                return Special.query().$promise.then(function(data) {
                    return data;
                });
            }
        }
    });

    $stateProvider
    .state('favorites',{
        url: '/favorites',
        templateUrl: 'views/favorites/index.html',
        controller: 'FavoriteCtrl',
        resolve: {
            favorites: function(Favorite) {
                return Favorite.query().$promise.then(function(data) {
                    return data;
                });
            }
        }
    })
    .state('favorites-show',{
        url: '/favorites/{id}',
        templateUrl: 'views/favorites/index.html',
        controller: 'FavoriteCtrl',
        resolve: {
            favorites: function(Favorite, $stateParams) {
                return Favorite.query({id: $stateParams.id}).$promise.then(function(data) {
                    return data;
                });
            }
        }
    });

    $stateProvider
    .state('villa', {
        abstract: true,
        url: '/{strId}',
        templateUrl: 'views/villa/villa.html',
        controller: 'VillaCtrl',
        resolve: {
            villa: function(Property, $stateParams) {
                return Property.get({id: $stateParams.strId}).$promise.then(function(data) {
                    return data;
                });
            }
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
        url: '/booking/{id}',
        template: '<div ui-view />',
        controller: 'BookingCtrl',
        resolve: {
            booking: function(Booking, $stateParams) {
                return Booking.get({id: $stateParams.id}).$promise.then(function(data) {
                    return data;
                });
            }
        }
    })
    .state('booking.details', {
        url: '/details',
        templateUrl: 'views/booking/details.html',
        controller: 'DetailsCtrl'
    })
    .state('booking.charges', {
        url: '/charges',
        templateUrl: 'views/booking/charges.html'
    })
    .state('booking.payment', {
        url: '/payment',
        templateUrl: 'views/booking/payment.html',
    });

}]);
