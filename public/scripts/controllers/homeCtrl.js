'use strict';

angular.module('cateredTo')
.controller('HomeCtrl', [

        '$scope', 'properties',
function($scope,   properties)
{
    $scope.properties = properties;
}]);
