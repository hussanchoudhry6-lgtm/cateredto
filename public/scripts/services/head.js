'use strict';

angular.module('cateredTo')
.factory('Head', [

function()
{
    var obj = {
        set: function(obj)
        {
            var head = angular.copy(this._default);
            angular.extend(head, obj);
            angular.extend(this, head);
        },
        _default: {
            title: 'Catered To Vaction Homes',
            description: 'Holiday rental villas on the Caribbean island of St. John',
            keywords: 'St. John, Caribbean, Virgin Islands, British Virgin Islands, Holiday, Rent, Rental, Villa, Villas, Vacation, Vaction Rental, Villa Rental, Holiday Rental, Island, Sun, Sea, Beach, Sand, Turquoise, Water',
            ogUrl: window.location.href,
            ogImage: window.location.protocol + '//' + window.location.host + '/images/cateredto_logo.png'
        }
    };

    obj.set({});

    return obj;

}]);
