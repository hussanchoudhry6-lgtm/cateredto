'use strict';

angular.module('cateredTo')
.controller('HomeCtrl', [

        '$scope', 'properties', 'posts', 'reviews',
function($scope,   properties,   posts,   reviews)
{
    $scope.search.results.list = properties;
    $scope.posts = posts;
    $scope.reviews = reviews;

    $scope.head.set({});

    $scope.selected = {
        offset: 0
    };

    $scope.carousel = {
        interval: 5000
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
