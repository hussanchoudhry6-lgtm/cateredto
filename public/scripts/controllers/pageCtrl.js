'use strict';

angular.module('cateredTo')
.controller('PageCtrl', [

        '$scope', '$sce', 'properties', 'page', 'images', '$rootScope',
function($scope,   $sce,   properties,   page,   images,   $rootScope)
{
    $scope.page = page;
    $scope.page.trustedHtml = $sce.trustAsHtml(page.content);
    $scope.properties = properties;
    $scope.images = images;

    $scope.head.set({
        title: page.name + ' | Catered To',
        description: page.content
    });

    $scope.selected = {
        offset: 0
    };

    $scope.feedStyle = function(index)
    {
        return {
            left: (index * 25 - $scope.selected.offset * 25) + '%'
        };
    };

    $scope.next = function()
    {
        $scope.selected.offset += 4;
        if ($scope.selected.offset >= $scope.properties.length) {
            $scope.selected.offset = $scope.properties.length - 1;
        }
    };

    $scope.previous = function()
    {
        $scope.selected.offset -= 4;
        if ($scope.selected.offset < 0) {
            $scope.selected.offset = 0;
        }
    };
}]);
