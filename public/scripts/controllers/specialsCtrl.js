'use strict';

angular.module('cateredTo')
.controller('SpecialsCtrl', [

        '$scope', 'specials', 'properties',
function($scope,   specials,   properties)
{
    $scope.specials = specials;
    $scope.search.results.list = properties;
    $scope.selected = {
        special: null
    }

    $scope.head.set({
        title: 'Catered To - Specials'
    });

}]);
