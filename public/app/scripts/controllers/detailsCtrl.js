'use strict';

angular.module('cateredTo')
.controller('DetailsCtrl', [

        '$scope', 'UsStates', 'Countries',
function($scope,   UsStates,   Countries)
{
    $scope.UsStates = UsStates;
    $scope.Countries = Countries;
}]);
