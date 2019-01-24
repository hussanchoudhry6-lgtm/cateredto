'use strict';

angular.module('cateredTo')
.factory('Search', [

        'Property', '$filter', '$state',
function(Property,   $filter,   $state)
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

        },
        _argsDefault: {
            sortDirection: 'asc'
        },
        sortable: [
            {field: 'dblBeds',    label: 'Bedrooms'},
            {field: 'dblBaths',   label: 'Bathrooms'},
            {field: 'strName',    label: 'Villa'},
            {field: 'intOccu',    label: 'Occupants'},
            {field: 'lowestRate', label: 'Price'}
        ],
        results: {
            list: [],
            backState: 'villas',
            backStateParams: {},
            prev: function(villa, dontRetry)
            {
                // If the list was never populated, try populating it once
                if (this.list.length === 0 && !dontRetry) {
                    search.updateResults(function()
                    {
                        search.results.prev(villa, true);
                    });
                    return;
                }

                var idx = this.getIndex(villa);

                idx--;
                if (idx < 0) {
                    idx = this.list.length - 1;
                }

                $state.go($state.current.name, {slug: this.list[idx].slug});
            },
            next: function(villa, dontRetry)
            {
                // If the list was never populated, try populating it once
                if (this.list.length === 0 && !dontRetry) {
                    search.updateResults(function()
                    {
                        search.results.next(villa, true);
                    });
                    return;
                }

                var idx = this.getIndex(villa);

                idx++;
                if (idx >= this.list.length) {
                    idx = 0;
                }

                $state.go($state.current.name, {slug: this.list[idx].slug});
            },
            getIndex: function(villa)
            {
                for (var idx = 0; idx < this.list.length; idx++) {
                    if (this.list[idx].strPropId == villa.strPropId) {
                        return idx;
                    }
                }

                throw 'Villa not found in results list';
            },
            backToList: function()
            {
                $state.go(this.backState, this.backStateParams);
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
        updateResults: function(callback)
        {
            this.fetchResults().$promise.then(function(data) {
                search.results.list = data;

                if (typeof callback == 'function') {
                    callback();
                }
            });
        },
        fetchResults: function()
        {
            var args = angular.copy(this.args);

            console.log('args: ', args);

            var amenities = [];
            for (var am in args.amenities) {
                if (parseInt(args.amenities[am]) === 1) {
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

            return Property.query(args);
        },
        fetchFavorites: function()
        {
            var args = {
                favorites: true,
            };

            if (this.args.sort) {
                args.sort = this.args.sort.field + ' ' + this.args.sortDirection;
            }

            return Property.query(args);
        },
        updateFavorites: function()
        {
            this.fetchFavorites().$promise.then(function(data) {
                search.results.list = data;
            });
        },
        sortBy: function(sort)
        {
            this.args.sort = sort;
            this.isopen.sort = false;
        },
        flipSortDirection: function()
        {
            this.args.sortDirection = this.args.sortDirection == 'asc' ? 'desc' : 'asc';
        },
        searchOrGo: function()
        {
            if (this.specific) {
                $state.go('villa.description', {slug: this.specific.slug});
            }
            else {
                $state.go('villas');
            }
        },
        checkoutPopulate: function()
        {
            if (!this.args.checkout) {
                this.args.checkout = this.args.checkin;
            }
        },
        clear: function()
        {
            this.args = angular.copy(this._argsDefault);
            this.args.sort = search.sortable[0];
        }
    };

    search.clear();

    return search;
}]);
