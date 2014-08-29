'use strict';

angular.module('cateredTo')
.controller('FavoriteCtrl', [

        '$scope', 'favorites', '$modal', '$http',
function($scope,   favorites,   $modal,   $http)
{
    $scope.favorites = favorites;
    $scope.selected = {};

    $scope.head.set({
        title: 'Catered To - Favorites'
    });


    $scope.isSelected = function(villa)
    {
        return $scope.selected[villa.strPropId] != undefined;
    }

    $scope.toggleSelected = function(villa)
    {
        if ($scope.selected[villa.strPropId]) {
            delete $scope.selected[villa.strPropId];
        } else {
            $scope.selected[villa.strPropId] = true;
        }
    }

    $scope.shareUrl = ''; //'http://' + location.host + '/#/favorites/' + $scope.favorites[0].pivot.id;

    $scope.shareFavorites = function()
    {
        var modalInstance = $modal.open({
            templateUrl: 'views/favorites/share.html',
            controller: 'FavoriteModalCtrl',
            resolve: {
                shareUrl: function () {
                    return $scope.shareUrl;
                },
                http: function(){
                    return $http;
                },
                favorite: function(){
                    return  $scope.favorites[0].pivot.id;
                }
            }
        });
    }
}]);


angular.module('cateredTo')
.controller('FavoriteModalCtrl', [

        '$scope', '$modalInstance', 'shareUrl', 'http', 'favorite',
function($scope,   $modalInstance,   shareUrl,   http,   favorite)
{
    $scope.shareUrl = shareUrl;

    $scope.send = function(){

        $scope.http = http;
        $scope.favorite = favorite;

        var from = this.from;
        var subject = this.subject;
        var message = this.message;
        var emails = [];

        angular.forEach(this.emails, function(value){
            emails.push(value.text);
        });

        var data = {emails: emails,favorite_id: $scope.favorite, subject: subject, message: message, from: from};

        $scope.http.post("/share", data).success(function(){
            $scope.sent = true;
        });
    };

    $scope.cancel = function () {
        $modalInstance.dismiss('cancel');
    };
}]);
