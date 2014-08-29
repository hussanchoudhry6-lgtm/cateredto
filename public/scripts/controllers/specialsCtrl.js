'use strict';

angular.module('cateredTo')
.controller('SpecialsCtrl', [

        '$scope', 'specials',
function($scope,   specials) {

    $scope.specials = specials;

    $scope.head.set({
        title: 'Catered To - Specials'
    });

}]);
