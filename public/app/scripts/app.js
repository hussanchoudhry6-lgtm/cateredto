'use strict';

angular.module('cateredTo', ['ui.router', 'restfulResource'])
.config([
             '$stateProvider', '$urlRouterProvider',
    function ($stateProvider,   $urlRouterProvider) {

        $stateProvider
        .state('home', {
            url: '/home',
            templateUrl: 'views/home.html',
            controller: 'HomeCtrl',
            resolve: {
                properties: function(Property) {
                    return Property.query();
                }
            }
        });

        $stateProvider
        .state('booking', {
            url: '/booking/{strId}',
            templateUrl: 'views/booking/booking.html',
            controller: 'BookingCtrl'
        })
        .state('dates', {
            url: '/dates',
            templateUrl: 'views/booking/dates.html',
            controller: 'DatesCtrl'
        })
        .state('booking.details', {
            url: '/details',
            templateUrl: 'views/booking/details.html'
        })
        .state('booking.payment', {
            url: '/payment',
            templateUrl: 'views/booking/payment.html'
        });

    }
]);
