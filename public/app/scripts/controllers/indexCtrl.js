'use strict';

angular.module('cateredTo')
.controller('IndexCtrl', [

        '$scope', '$state',
function($scope,   $state)
{
    $scope.isHome = function()
    {
        return $state.is('home');
    }
}]);
