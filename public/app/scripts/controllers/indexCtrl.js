'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', '$state', 'ErrorHandler',
function($rootScope,   $state,   ErrorHandler)
{
    $rootScope.isHome = false;
    $rootScope.pageClass = '';
    $rootScope.isLoading = false;


    $rootScope.$on('$stateChangeSuccess',
    function(event, toState, toParams, fromState, fromParams){
        $rootScope.isHome = toState.name == 'home';
        $rootScope.pageClass = toState.data.pageClass ? toState.data.pageClass : '';
    });


    $rootScope.loading = function(bool)
    {
        if (bool != undefined) {
            $rootScope.isLoading = bool;
        }
        return $rootScope.isLoading;
    }
}]);
