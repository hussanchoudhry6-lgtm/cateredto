'use strict';

angular.module('cateredTo')
.factory('Search', [

        'Property', '$filter',
function(Property,   $filter)
{
    function tomorrow()
    {
        var d = new Date();
        d.setDate(d.getDate() + 1);
        d.setHours(12, 0, 0);
        return d;
    }

    var search = {
        dateOptions: {
            'show-weeks': false
        },
        tomorrow: tomorrow(),
        isopen: {

        },
        args: {
            intAdults: 2,
            intChildren: 0,
            amenities: {},
            sort: null,
            sortDirection: 'asc'
        },
        sortable: [
            {field: 'lowestRate', label: 'Price'},
            {field: 'strName', label: 'Name'},
            {field: 'dblBeds', label: '# Bedrooms'},
            {field: 'dblBaths', label: '# Bathrooms'},
            {field: 'intOccu', label: '# Occupants'}
        ],
        sortDirection: 'asc',
        results: {
            idx: 0,
            list: [],
            prev: function() {
                this.idx--;
                if (this.idx < 0) {
                    this.idx = this.list.length - 1;
                }
                return this.list[idx].strPropId;
            },
            next: function() {
                this.idx++;
                if (this.idx >= this.list.length) {
                    this.idx = 0;
                }
                return this.list[idx].strPropId;
            }
        },
        open: function($event, name)
        {
            $event.preventDefault();
            $event.stopPropagation();

            for (var other in this.isopen) {
                this.isopen[other] = false;
            }

            this.isopen[name] = true;
        },
        updateResults: function()
        {
            var args = angular.copy(this.args);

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
                search.results.list = data;
            });
        },
        sortBy: function(sort)
        {
            this.args.sort = sort;
            this.isopen.sort = false;
            this.updateResults();
        },
        flipSortDirection: function()
        {
            this.args.sortDirection = this.args.sortDirection == 'asc' ? 'desc' : 'asc';
            this.updateResults();
        }
    }

    search.args.sort = search.sortable[0];

    return search;
}]);
