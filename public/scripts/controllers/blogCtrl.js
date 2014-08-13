'use strict';

angular.module('cateredTo')
.controller('BlogCtrl', [

        '$scope', 'categories', '$state',
function($scope,   categories,   $state)
{
    $scope.categories = categories;
    $scope.blog = {};

    $scope.searchBlog = function()
    {
        if (/[^\s]/.test($scope.blog.search)) {
            $state.go('blog.search', {search: $scope.blog.search});
        } else {
            $state.go('blog.list');
        }
    }

}]);
