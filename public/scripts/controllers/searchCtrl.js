'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', [

        '$scope', 'properties', 'amenities', 'Property', '$filter',
function($scope,   properties,   amenities,   Property,   $filter) {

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
    };

    $scope.open = function($event, name)
    {
        $event.preventDefault();
        $event.stopPropagation();

        for (var other in $scope.isopen) {
            $scope.isopen[other] = false;
        }

        $scope.isopen[name] = true;
    };

    $scope.dateOptions = {
        'show-weeks': false
    };

    $scope.tomorrow = tomorrow();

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

        if (args.checkin) {
            args.checkin = $filter('date')(args.checkin, "yyyy-MM-dd");
        }

        if (args.checkout) {
            args.checkout = $filter('date')(args.checkout, "yyyy-MM-dd");
        }

        Property.query(args).$promise.then(function(data) {
            $scope.properties = data;
        });
    }

    $scope.$watch('search.checkin', function(newValue, oldValue)
    {
        if (newValue !== oldValue && !$scope.search.checkout) {
            $scope.search.checkout = newValue;
        }
    });

    function tomorrow()
    {
        var d = new Date();
        d.setDate(d.getDate() + 1);
        d.setHours(12, 0, 0);
        return d;
    }

}]);
