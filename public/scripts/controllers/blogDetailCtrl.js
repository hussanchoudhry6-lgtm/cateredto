'use strict';

angular.module('cateredTo')
.controller('BlogDetailCtrl', [

        '$scope', 'post', 'recent', '$sce', '$http',
function($scope,   post,   recent,   $sce,   $http)
{
    $scope.post = post;
    $scope.recent = recent;
    $scope.post.trustedHtml = $sce.trustAsHtml(post.content);
    $scope.imageGallery = {
        list: post.image_gallery,
        source: post.image_gallery ? post.image_gallery[0] : null
    };

    $scope.head.set({
        title: post.title,
        description: post.meta_description,
        keywords: post.meta_keywords,
        ogImage: post.links.image
    });

    $scope.next = false;
    $scope.previous = false;

    if(post.navigation.next){
        $scope.next = '/#blog/' + post.navigation.next;
    }

    if(post.navigation.previous){
        $scope.previous = '/#blog/' + post.navigation.previous;
    }

}]);
