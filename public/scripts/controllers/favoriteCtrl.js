'use strict';

angular.module('cateredTo')
    .controller('FavoriteCtrl', [

                '$scope', 'favorites', '$modal', '$http',
        function($scope,   favorites, $modal, $http) {

        $scope.favorites = favorites;

        $scope.shareUrl = 'http://' + location.host + '/#/favorites/' + $scope.favorites[0].pivot.id;

        $scope.shareFavorites = function() {
            var modalInstance = $modal.open({
                templateUrl: 'views/modals/share.html',
                controller: ModalInstanceCtrl,
                resolve: {
                    shareUrl: function () {
                        return $scope.shareUrl;
                    },
                    http: function(){
                        return $http;
                    }
                }
            });
        }
}]);


var ModalInstanceCtrl = function ($scope, $modalInstance, shareUrl, http) {

    $scope.shareUrl = shareUrl;
    $scope.http = http;

    $scope.ok = function () {
        //$modalInstance.close();

        console.log($scope);

//        http.post('/share', data).success(function(){
//
//        });
    };

    $scope.cancel = function () {
        $modalInstance.dismiss('cancel');
    };


};