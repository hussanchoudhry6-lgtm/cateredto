'use strict';

angular.module('cateredTo')
.controller('BlogCtrl', [

        '$scope', 'posts',
function($scope,   posts)
{
    $scope.posts = posts;

}]);
