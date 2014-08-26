'use strict';

angular.module('cateredTo')
.controller('BlogDetailCtrl', [

        '$scope', 'post', '$sce', '$rootScope', '$http',
function($scope,   post,   $sce, $rootScope, $http)
{
    $scope.post = post;
    $scope.post.trustedHtml = $sce.trustAsHtml(post.content);

    $rootScope.headerTitle = post.title;
    $rootScope.metaDescription = post.meta_description;
    $rootScope.metaKeywords = post.meta_keywords;

    $rootScope.ogImage = post.links.image;
    $rootScope.ogUrl = location.href;


    $http.get("/posts").success(function(data){

        var total = data.length;
        var current_index  = parseInt(post.id - 1);
        var next = current_index + 1;
        var previous = current_index - 1;

        $scope.next = false;
        $scope.previous = false;

        if(next < total){
            $scope.next = 'http://' + location.host + '#/blog/' + data[current_index + 1].slug;
        }

        if(previous >= 0){
            $scope.previous = 'http://' + location.host + '#/blog/' + data[current_index - 1].slug;
        }
    });

}]);
