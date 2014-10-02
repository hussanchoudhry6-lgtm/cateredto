'use strict';

angular.module('cateredTo')
.controller('BlogCtrl', [

        '$scope', 'categories', '$state',
function($scope,   categories,   $state)
{
    $scope.categories = categories;
    $scope.blog = {
        count: 0,
        posts: [],
        pages: [],
        search: null,
        category: null,
        page: 1,
    };

    $scope.head.set({
        title: 'Blog | Catered To'
    });

    $scope.searchBlog = function()
    {
        $state.go('blog.list', {
            search: $scope.blog.search,
            category: $scope.blog.category,
            page: $scope.blog.page
        });
    };

    $scope.setCategory = function(slug)
    {
        if ($scope.blog.category == slug) {
            $scope.blog.category = null;
        } else {
            $scope.blog.category = slug;
        }
        $scope.searchBlog();
    };

    $scope.setPage = function(page)
    {
        $scope.blog.page = page;
        $scope.searchBlog();
    };

}]);
