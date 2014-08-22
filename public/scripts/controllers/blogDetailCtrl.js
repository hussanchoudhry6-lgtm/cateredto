'use strict';

angular.module('cateredTo')
.controller('BlogDetailCtrl', [

        '$scope', 'post', '$sce', '$rootScope',
function($scope,   post,   $sce, $rootScope)
{
    $scope.post = post;
    $scope.post.trustedHtml = $sce.trustAsHtml(post.content);

    $rootScope.headerTitle = post.title;
    $rootScope.metaDescription = post.meta_description;
    $rootScope.metaKeywords = post.meta_keywords;

    $rootScope.ogImage = post.links.image;
    $rootScope.ogUrl = location.href;

}]);
