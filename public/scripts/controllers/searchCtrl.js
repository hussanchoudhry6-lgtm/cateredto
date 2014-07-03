'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', function($scope, properties, amenities, Property) {

    $scope.properties = properties;
    $scope.amenities = amenities;

    $scope.search = {
        amenities: {}
    };

    $scope.results = {
        idx: 0,
        prev: function() {
            this.idx--;
            if (this.idx < 0) {
                this.idx = $scope.properties.length - 1;
            }
            return $scope.properties[idx].strPropId;
        },
        next: function() {
            this.idx++;
            if (this.idx >= $scope.properties.length) {
                this.idx = 0;
            }
            return $scope.properties[idx].strPropId;
        }
    }

    $scope.updateResults = function()
    {
        var args = angular.copy($scope.search);

        var amenities = [];
        for (var am in args.amenities) {
            if (args.amenities[am] == true) {
                amenities.push(am);
            }
        }

        delete args.amenities;
        if (amenities.length) {
            args.amenities = amenities.join(',');
        }

        Property.query(args).$promise.then(function(data) {
            $scope.properties = data;
        });
    }

});
