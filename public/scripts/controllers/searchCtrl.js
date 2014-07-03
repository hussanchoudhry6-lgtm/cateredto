'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', function($scope, properties, amenities) {

    $scope.properties = properties;
    $scope.amenities = amenities;

    $scope.search = {
        amenities: {}
    };

});
