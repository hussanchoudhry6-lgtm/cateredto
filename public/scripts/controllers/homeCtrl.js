'use strict';

angular.module('cateredTo')
.controller('HomeCtrl', [

        '$scope', 'properties',
function($scope,   properties)
{
    $scope.properties = properties;
    $scope.selected = {
        offset: 0
    };


    $scope.feedStyle = function(index)
    {
        return {
            left: (index * 25 - $scope.selected.offset * 25) + '%'
        }
    }

    $scope.next = function()
    {
        $scope.selected.offset += 4;
        if ($scope.selected.offset >= $scope.villa.pictures.length) {
            $scope.selected.offset = $scope.villa.pictures.length - 1;
        }
    }

    $scope.previous = function()
    {
        $scope.selected.offset -= 4;
        if ($scope.selected.offset < 0) {
            $scope.selected.offset = 0;
        }
    }
}]);
