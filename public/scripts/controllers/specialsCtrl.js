'use strict';

angular.module('cateredTo')
.controller('SpecialsCtrl', [

        '$scope', 'specials', 'properties',
function($scope,   specials,   properties)
{
    var indexedProperties = indexList(properties);

    $scope.specials = specials;
    $scope.allProperties = properties;
    $scope.selected = {
        special: null
    };

    $scope.head.set({
        title: 'Specials | Catered To'
    });


    $scope.lookupProperty = function(id)
    {
        if (indexedProperties[id]) {
            return indexedProperties[id];
        }

        return null;
    };

    function indexList(list)
    {
        var indexed = [];
        for (var i = 0; i < list.length; i++) {
            indexed[list[i].id] = list[i];
        }

        return indexed;
    }

}]);
