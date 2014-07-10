'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', 'Loading',
function($rootScope,   Loading)
{
    $rootScope.isHome = false;
    $rootScope.pageClass = '';
    $rootScope.loading = Loading;
    $rootScope.details = {
        intAdults: 2,
        intChildren: 0
    };

    $rootScope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams){
        $rootScope.isHome = toState.name == 'home';
        $rootScope.pageClass = toState.data && toState.data.pageClass ? toState.data.pageClass : '';
    });
}]);
