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
        description: 'The on-island experts for St. John, USVI villas and vacation rentals since 1989. Whatever your holiday desires, we cater to you!'
    });
}]);
