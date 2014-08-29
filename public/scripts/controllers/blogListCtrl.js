'use strict';

angular.module('cateredTo')
.controller('BlogListCtrl', [

        '$scope', 'posts', '$sce', 'count',
function($scope,   posts,   $sce,   count)
{
    $scope.blog.posts = posts;
    $scope.count = parseInt(count);

    $scope.head.set({
        title: 'Catered To - Blog'
    });


    // Trust the HTML
    for (var i in posts) {
        posts[i].trustedHtml = $sce.trustAsHtml(posts[i].content);
    }

    // Find out number of pages
    var perPage = 3;
    var pages = [1];
    i = 2;
    while (count > (i - 1) * perPage) {
        pages.push(i);
        i++;
    }

    $scope.blog.pages = pages;

}]);
