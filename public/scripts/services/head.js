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

            if (this.description.length > 160) {
                var desc = this.description.substr(0, 160);
                this.description = desc.substr(0, desc.lastIndexOf(' '));
            }
        },
        _default: {
            title: 'Catered To Vaction Homes',
            description: '',
            keywords: 'St. John, Caribbean, Virgin Islands, British Virgin Islands, Holiday, Rent, Rental, Villa, Villas, Vacation, Vaction Rental, Villa Rental, Holiday Rental, Island, Sun, Sea, Beach, Sand, Turquoise, Water',
            ogUrl: window.location.href,
            ogImage: window.location.protocol + '//' + window.location.host + '/images/cateredto_logo.png'
        }
    };

    obj.set({});

    return obj;

}]);
