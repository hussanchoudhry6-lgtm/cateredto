'use strict';

angular.module('cateredTo')
.controller('HomeCtrl', [

        '$scope', 'data',
function($scope,   data)
{
    console.log('data: ', data);
    $scope.search.results.list = data.data.home.properties;
    $scope.posts = data.data.home.blogPosts;
    $scope.reviews = data.data.home.reviews;

    $scope.head.set({
        description: 'The on-island experts for St. John, USVI villas and vacation rentals since 1989. Whatever your holiday desires, we cater to you!'
    });
}]);
