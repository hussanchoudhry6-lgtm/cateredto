'use strict';

angular.module('cateredTo', ['ui.router', 'restfulResource', 'ui.bootstrap', 'dw-ng-commons'])
.config([
             '$stateProvider', '$urlRouterProvider',
    function ($stateProvider,   $urlRouterProvider) {

        $stateProvider
        .state('home', {
            url: '',
            templateUrl: 'views/home/home.html'
        });

        $stateProvider
        .state('villas', {
            url: '/villas',
            templateUrl: 'views/search/villas.html',
            controller: 'SearchCtrl',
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
        })
        .state('villa.details', {
            url: '/details',
            templateUrl: 'views/villa/details.html',
            controller: 'DetailsCtrl'
        });

    }
]);
