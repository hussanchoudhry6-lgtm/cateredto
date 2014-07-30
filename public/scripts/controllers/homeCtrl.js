'use strict';

angular.module('cateredTo')
.controller('HomeCtrl', [

        '$scope', 'properties', 'posts',
function($scope,   properties,   posts)
{
    $scope.properties = properties;
    $scope.posts = posts;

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
        if ($scope.selected.offset >= $scope.properties.length) {
            $scope.selected.offset = $scope.properties.length - 1;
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
