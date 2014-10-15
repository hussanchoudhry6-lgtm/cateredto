'use strict';

angular.module('cateredTo')
.controller('FavoriteCtrl', [

        '$scope', 'favorites', '$modal', '$http', '$q',
function($scope,   favorites,   $modal,   $http,   $q)
{
    $scope.favorites = favorites;
    $scope.search.results.list = favorites;
    $scope.selected = {};

    $scope.head.set({
        title: 'Favorites',
        description: 'My favorite holiday villas on St. John, USVI.'
    });

    $scope.isSelected = function(fav)
    {
        return $scope.selected[fav.id] !== undefined;
    };

    $scope.toggleSelected = function(fav)
    {
        if ($scope.selected[fav.id]) {
            delete $scope.selected[fav.id];
        } else {
            $scope.selected[fav.id] = true;
        }
    };

    $scope.shareFavorites = function()
    {
        var modalInstance = $modal.open({
            templateUrl: 'views/favorites/share.html',
            controller: 'FavoriteModalCtrl',
            windowClass: 'cto-modal',
            resolve: {
                shareUrl: ['$http', function($http)
                {
                    return $http({
                        url: '/api/favorites-url',
                        method: 'post',
                        params: {selection: Object.keys($scope.selected).join(',')}
                    })
                    .then(function(response)
                    {
                        return response.data;
                    });
                }]
            }
        });
    };
}]);


angular.module('cateredTo')
.controller('FavoriteModalCtrl', [

        '$scope', '$modalInstance', '$http', 'shareUrl', '$timeout', '$analytics',
function($scope,   $modalInstance,   $http,   shareUrl,   $timeout,   $analytics)
{
    $scope.email = {
        to: null,
        from: null,
        subject: 'USVI Catered To Favorites',
        message: null,
        url: shareUrl
    };

    $scope.send = function()
    {
        $http.post("/api/favorites-send", $scope.email)
        .success(function()
        {
            $modalInstance.dismiss('done');
            $analytics.eventTrack('Completion', {
                category: 'Form',
                label: 'Properties-Shared',
                value: 1
            });
        });
    };

    $scope.cancel = function () {
        $modalInstance.dismiss('cancel');
    };

    $scope.makeShareToolbox = function()
    {
        addthis.toolbox('#favorite_share_toolbox', null, {
            url: shareUrl
        });
    };
}]);
