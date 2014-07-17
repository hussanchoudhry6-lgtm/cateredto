'use strict';

angular.module('cateredTo')
    .controller('FavoriteCtrl', [

                '$scope', 'favorites',
                'Alert',
        function($scope,   favorites, Alert) {

        $scope.favorites = favorites;

        $scope.shareFavorites = function() {
            Alert('Your share link is - http://catered-to/#/favorites/' + $scope.favorites[0].favorite_id);
        }

}]);
