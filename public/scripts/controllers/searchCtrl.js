'use strict';

angular.module('cateredTo')
.controller('SearchCtrl', [

        '$scope', 'options', 'Property', '$filter',
function($scope,   options,   Property,   $filter) {

    function init()
    {
        $scope.updateResults();
    }

    $scope.properties = [];
    $scope.options = options;

    $scope.sortable = [
        {field: 'lowestRate', label: 'Price'},
        {field: 'strName', label: 'Name'},
        {field: 'dblBeds', label: '# Bedrooms'},
        {field: 'dblBaths', label: '# Bathrooms'},
        {field: 'intOccu', label: '# Occupants'}
    ];

    $scope.search = {
        amenities: {},
        sort: $scope.sortable[0],
        sortDirection: 'asc'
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

    $scope.prevent = function($event)
    {
        $event.preventDefault();
        $event.stopPropagation();
    }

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

        if (args.sort) {
            args.sort = args.sort.field + ' ' + args.sortDirection;
            delete args.sortDirection;
        }

        Property.query(args).$promise.then(function(data) {
            $scope.properties = data;
        });
    }

    $scope.sortBy = function(sort)
    {
        $scope.search.sort = sort;
        $scope.isopen.sort = false;
        $scope.updateResults();
    }

    $scope.flipSortDirection = function()
    {
        $scope.search.sortDirection = $scope.search.sortDirection == 'asc' ? 'desc' : 'asc';
        $scope.updateResults();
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

    init();

}]);
