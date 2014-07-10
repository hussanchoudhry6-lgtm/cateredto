'use strict';

angular.module('cateredTo', ['ui.router', 'restfulResource', 'ui.bootstrap', 'dw-ng-commons'])
.config([

         '$stateProvider', '$urlRouterProvider',
function ($stateProvider,   $urlRouterProvider) {

    $urlRouterProvider.otherwise('/');

    $stateProvider
    .state('home', {
        url: '/',
        templateUrl: 'views/home/home.html',
        data: {
            pageClass: 'home-page'
        }
    });

    $stateProvider
    .state('blog', {
        url: '/blog',
        templateUrl: 'views/blog/blog-listing.html',
        data: {
            pageClass: 'blog-page'
        }
    });

    $stateProvider
    .state('villas', {
        url: '/villas',
        templateUrl: 'views/search/villas.html',
        controller: 'SearchCtrl',
        data: {
            pageClass: 'villa-listings-page'
        },
        resolve: {
            properties: function(Property) {
                return Property.query().$promise.then(function(data) {
                    return data;
                });
            },
            amenities: function(Amenity) {
                return Amenity.query().$promise.then(function(data) {
                    return data;
                });
            }
        }
    })
    .state('specials', {
        url: '/specials',
        templateUrl: 'views/search/specials.html',
        controller: 'SpecialsCtrl',
        resolve: {
            specials: function(Special) {
                return Special.query().$promise.then(function(data) {
                    return data;
                });
            },
        }
    });


    $stateProvider
    .state('villa', {
        abstract: true,
        url: '/{strId}',
        templateUrl: 'views/villa/villa.html',
        controller: 'VillaCtrl',
        data: {
            pageClass: 'villa-details-page'
        },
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
        templateUrl: 'views/villa/map.html'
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
        data: {
            pageClass: ''
        },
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
