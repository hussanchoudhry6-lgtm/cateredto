'use strict';

angular.module('cateredTo')
.controller('BlogDetailCtrl', [

        '$scope', 'post', '$sce',
function($scope,   post,   $sce)
{
    $scope.post = post;
    $scope.post.trustedHtml = $sce.trustAsHtml(post.content);

}]);
