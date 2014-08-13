'use strict';

angular.module('cateredTo')
.controller('BlogListCtrl', [

        '$scope', 'posts', '$sce',
function($scope,   posts,   $sce)
{
    $scope.posts = posts;

    for (var i in posts) {
        posts[i].trustedHtml = $sce.trustAsHtml(posts[i].content);
    }

}]);
