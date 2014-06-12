'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$rootScope', '$state',
function($rootScope,   $state)
{
    $rootScope.isHome = false;
    $rootScope.pageClass = '';

    $rootScope.$on('$stateChangeStart',
    function(event, toState, toParams, fromState, fromParams){
        $rootScope.isHome = toState.name == 'home';
        $rootScope.pageClass = toState.data.pageClass ? toState.data.pageClass : '';
    });
}]);
