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
                }
            }
        });


        $stateProvider
        .state('villa', {
            abstract: true,
            url: '/villa/{strId}',
            templateUrl: 'views/villa/villa.html',
            controller: 'VillaCtrl',
            data: {
                pageClass: ''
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
        .state('villa.dates', {
            url: '/dates',
            templateUrl: 'views/villa/dates.html',
            controller: 'DatesCtrl'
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
            templateUrl: 'views/villa/booking/details.html',
            controller: 'DetailsCtrl'
        })
        .state('booking.charges', {
            url: '/charges',
            templateUrl: 'views/villa/booking/charges.html'
        })
        .state('booking.payment', {
            url: '/payment',
            templateUrl: 'views/villa/booking/payment.html',
        });

    }
]);
