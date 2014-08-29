'use strict';

angular.module('cateredTo')
.controller('BlogDetailCtrl', [

        '$scope', 'post', '$sce', '$http',
function($scope,   post,   $sce,   $http)
{
    $scope.post = post;
    $scope.post.trustedHtml = $sce.trustAsHtml(post.content);

    $scope.head.set({
        title: 'Catered To - ' + post.title,
        description: post.meta_description,
        keywords: post.meta_keywords,
        ogImage: post.links.image
    });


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
