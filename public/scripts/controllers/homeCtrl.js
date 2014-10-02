'use strict';

angular.module('cateredTo')
.controller('HomeCtrl', [

        '$scope', 'properties', 'posts', 'reviews',
function($scope,   properties,   posts,   reviews)
{
    $scope.search.results.list = properties;
    $scope.posts = posts;
    $scope.reviews = reviews;

    $scope.head.set({
        description: 'Holiday rental villas on the Caribbean island of St. John'
    });
}]);
