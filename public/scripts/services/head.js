'use strict';

angular.module('cateredTo')
.factory('Head', [

        '$location',
function($location)
{
    var obj = {
        set: function(obj)
        {
            var head = angular.copy(this._default);
            angular.extend(head, obj);
            angular.extend(this, head);

            if (this.title != this._default.title) {
                this.title = this.title + ' | ' + this._default.title_tail;
            }

            if (this.description.length > 160) {
                var desc = this.description.substr(0, 160);
                this.description = desc.substr(0, desc.lastIndexOf(' '));
            }
        },
        _default: {
            title: 'Catered To Vacation Homes | St. John, USVI Villa Rentals',
            title_tail: 'Catered To Vacation Homes',
            description: '',
            keywords: 'St. John USVI, St. John, USVI, Caribbean, Virgin Islands, United States Virgin Islands, Holiday, Rent, Rental, Villa, Villas, Vacation, Vaction Rental, Villa Rental, Holiday Rental, Island, Sun, Sea, Beach, Sand',
            ogUrl: window.location.href,
            ogImage: window.location.protocol + '//' + window.location.host + '/images/cateredto_logo.png'
        }
    };

    obj.set({});

    return obj;

}]);
