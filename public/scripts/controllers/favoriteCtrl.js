'use strict';

angular.module('cateredTo')
    .controller('FavoriteCtrl', [

                '$scope', 'favorites',
        function($scope,   favorites) {

        $scope.favorites = favorites;

        $scope.shareFavorites = function() {
            alert('hello');
        }

}]);
