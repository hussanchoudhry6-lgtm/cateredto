'use strict';

angular.module('cateredTo')
.controller('MapCtrl', [

        '$scope',
function($scope)
{
    $scope.selection = null;
    $scope.map = {
        center: {
            latitude: 18.339367,
            longitude: -64.740817
        },
        zoom: 13,
        bounds: {
            northeast: {
                latitude: 18.384435, longitude: -64.647755
            },
            southwest: {
                latitude: 18.289927, longitude: -64.814266
            }
        },
        options: {
            scrollwheel: false,
            minZoom: 11
        }
    };

    $scope.getCoords = function(villa)
    {
        return {
            longitude: villa.dblLongitude,
            latitude: villa.dblLatitude
        }
    }

    $scope.onMarkerClick = function($markerModel)
    {
        $markerModel.onClicked();
        $scope.$apply();
    }

    $scope.onCloseClick = function($markerModel)
    {
        $markerModel.closeClick();
        $scope.$apply();
    }
}]);
